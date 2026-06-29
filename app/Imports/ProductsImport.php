<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\SkipsUnknownSheets;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class ProductsImport
{
    protected $filePath;

    public function import($file)
    {
        $this->filePath = $file->getRealPath();

        $spreadsheet = IOFactory::load($this->filePath);

        foreach ($spreadsheet->getSheetNames() as $sheetIndex => $sheetName) {
            $sheet = $spreadsheet->getSheet($sheetIndex);
            $this->processSheet($sheet, $sheetName);
        }
    }

    protected function processSheet($sheet, $sheetName)
    {
        $categoryName = trim($sheetName);
        if (empty($categoryName)) {
            return;
        }

        $category = Category::firstOrCreate(
            ['name' => $categoryName],
            ['slug' => Str::slug($categoryName), 'description' => 'Imported category']
        );

        // --- Extract images from the sheet ---
        $images = [];

        // Method 1: getDrawingCollection (standard drawings)
        $drawings = $sheet->getDrawingCollection();
        Log::info("Sheet '{$sheetName}': Found " . count($drawings) . " standard drawings");

        foreach ($drawings as $drawing) {
            $cellCoordinate = $drawing->getCoordinates();
            $imageName = 'products/import_' . Str::random(10);

            try {
                if ($drawing instanceof MemoryDrawing) {
                    $imageResource = $drawing->getImageResource();
                    if ($imageResource) {
                        ob_start();
                        switch ($drawing->getMimeType()) {
                            case MemoryDrawing::MIMETYPE_PNG:
                                imagepng($imageResource);
                                $ext = 'png';
                                break;
                            case MemoryDrawing::MIMETYPE_JPEG:
                                imagejpeg($imageResource);
                                $ext = 'jpg';
                                break;
                            case MemoryDrawing::MIMETYPE_GIF:
                                imagegif($imageResource);
                                $ext = 'gif';
                                break;
                            default:
                                imagepng($imageResource);
                                $ext = 'png';
                        }
                        $imageContents = ob_get_clean();
                        $imageName .= '.' . $ext;
                        Storage::disk('public')->put($imageName, $imageContents);
                        $images[$cellCoordinate] = $imageName;
                        Log::info("  Extracted MemoryDrawing at {$cellCoordinate}");
                    }
                } elseif ($drawing instanceof Drawing) {
                    $path = $drawing->getPath();
                    if (file_exists($path)) {
                        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)) ?: 'png';
                        $imageName .= '.' . $ext;
                        Storage::disk('public')->put($imageName, file_get_contents($path));
                        $images[$cellCoordinate] = $imageName;
                        Log::info("  Extracted Drawing at {$cellCoordinate}");
                    }
                }
            } catch (\Exception $e) {
                Log::warning("  Failed to extract drawing at {$cellCoordinate}: " . $e->getMessage());
            }
        }

        // Method 2: Extract images from the xlsx zip file directly  
        // This catches images that PhpSpreadsheet doesn't map to drawings
        if (empty($images) && $this->filePath) {
            $images = $this->extractImagesFromZip($sheet, $sheetName);
        }

        Log::info("Sheet '{$sheetName}': Total images found = " . count($images));

        // --- Parse rows ---
        $rows = $sheet->toArray(null, true, true, true); // Returns associative with column letters as keys
        $activeTables = [];

        foreach ($rows as $rowNum => $row) {
            // 1. Detect Headers
            $foundHeadersInRow = false;
            foreach ($row as $colLetter => $cellValue) {
                if (is_string($cellValue)) {
                    $val = strtolower(trim($cellValue));
                    if (in_array($val, ['item', 'nama barang', 'nama', 'no'])) {
                        // Found a potential table start — look for an "item/nama" column nearby
                        // The current column might be "No", and "Item" is the next one
                        $tableMap = [];
                        
                        // Scan this row for all relevant headers
                        foreach ($row as $cl => $cv) {
                            if (!is_string($cv)) continue;
                            $cv = strtolower(trim($cv));
                            if (in_array($cv, ['item', 'nama barang', 'nama'])) {
                                $tableMap['name'] = $cl;
                            } elseif (in_array($cv, ['sku', 'kode'])) {
                                $tableMap['sku'] = $cl;
                            } elseif (in_array($cv, ['no', 'no.'])) {
                                $tableMap['no'] = $cl;
                            } elseif (in_array($cv, ['ukuran', 'dimensi', 'size'])) {
                                $tableMap['dimension'] = $cl;
                            } elseif (in_array($cv, ['keterangan', 'qty', 'kuantitas', 'jumlah', 'stok', 'stock'])) {
                                $tableMap['keterangan'] = $cl;
                            } elseif (in_array($cv, ['price', 'harga'])) {
                                $tableMap['price'] = $cl;
                            } elseif (in_array($cv, ['image', 'gambar', 'foto', 'picture'])) {
                                $tableMap['image'] = $cl;
                            }
                        }
                        
                        // If we found "no" but not "name", the next column might be name
                        if (isset($tableMap['no']) && !isset($tableMap['name'])) {
                            $tableMap['name'] = $this->nextColumn($tableMap['no']);
                        }
                        
                        if (isset($tableMap['name'])) {
                            $activeTables[] = $tableMap;
                            $foundHeadersInRow = true;
                        }
                        break; // Only one table header detection per pass
                    }
                }
            }

            if ($foundHeadersInRow) {
                continue;
            }

            // 2. Process data for each active table
            foreach ($activeTables as $table) {
                $nameCol = $table['name'];
                if (!isset($row[$nameCol]) || empty(trim((string)$row[$nameCol]))) {
                    continue;
                }

                $name = trim((string) $row[$nameCol]);

                // Don't import if it looks like a header repetition or total
                $lowerName = strtolower($name);
                if (in_array($lowerName, ['item', 'total', 'nama barang', 'nama', 'no'])) {
                    continue;
                }
                // Skip if name is just a number (likely a row number, not a product)
                if (is_numeric($name) && strlen($name) <= 3) {
                    continue;
                }

                $sku = isset($table['sku']) && isset($row[$table['sku']]) ? trim((string)$row[$table['sku']]) : null;
                $dimensionRaw = isset($table['dimension']) && isset($row[$table['dimension']]) ? $row[$table['dimension']] : null;
                $priceRaw = isset($table['price']) && isset($row[$table['price']]) ? $row[$table['price']] : null;
                $keteranganRaw = isset($table['keterangan']) && isset($row[$table['keterangan']]) ? $row[$table['keterangan']] : null;

                // Parse variants from cell text (e.g. "Large : 100\nMedium : 50")
                $dimVariants = $this->parseVariants($dimensionRaw);
                $priceVariants = $this->parseVariants($priceRaw);
                $qtyVariants = $this->parseVariants($keteranganRaw);

                // Collect all unique variant keys
                $allKeys = array_unique(array_merge(
                    array_keys($dimVariants),
                    array_keys($priceVariants),
                    array_keys($qtyVariants)
                ));

                if (empty($allKeys)) {
                    $allKeys = ['default'];
                }

                // Check if we actually have variants (e.g. 'large', 'medium' etc, not just 'default')
                $hasVariants = false;
                foreach ($allKeys as $k) {
                    if ($k !== 'default') {
                        $hasVariants = true;
                        break;
                    }
                }

                if ($hasVariants) {
                    // Remove 'default' so we only iterate over actual variants
                    $allKeys = array_filter($allKeys, fn($k) => $k !== 'default');
                }

                // Handle Image — search by coordinate
                $imagePath = null;
                
                // Try explicit image column first
                if (isset($table['image'])) {
                    $coord = $table['image'] . $rowNum;
                    if (isset($images[$coord])) {
                        $imagePath = $images[$coord];
                        unset($images[$coord]);
                    }
                }
                
                // Aggressively scan nearby cells for images
                if (!$imagePath) {
                    $nameColIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($nameCol);
                    $startCol = max(1, $nameColIndex - 3);
                    $endCol = $nameColIndex + 8;
                    $rowOffsets = [0, -1, 1];
                    
                    foreach ($rowOffsets as $rOffset) {
                        $searchRow = $rowNum + $rOffset;
                        if ($searchRow < 1) continue;
                        
                        for ($c = $startCol; $c <= $endCol; $c++) {
                            $colL = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
                            $coord = $colL . $searchRow;
                            if (isset($images[$coord])) {
                                $imagePath = $images[$coord];
                                unset($images[$coord]);
                                break 2;
                            }
                        }
                    }
                }

                // Process each variant as a separate product
                foreach ($allKeys as $vKey) {
                    $vName = $name;
                    $vSku = $sku;
                    
                    if ($hasVariants) {
                        $vName .= ' - ' . ucwords($vKey);
                        if ($vSku) {
                            $vSku .= '-' . strtoupper($vKey);
                        }
                    }

                    $vDim = $dimVariants[$vKey] ?? $dimVariants['default'] ?? null;
                    $vPriceRaw = $priceVariants[$vKey] ?? $priceVariants['default'] ?? null;
                    $vQtyRaw = $qtyVariants[$vKey] ?? $qtyVariants['default'] ?? null;

                    // Clean price
                    $vPrice = 0;
                    if ($vPriceRaw !== null && $vPriceRaw !== '') {
                        $pStr = (string)$vPriceRaw;
                        $pStr = preg_replace('/[^0-9.,]/', '', $pStr);
                        if (strpos($pStr, ',') !== false && strpos($pStr, '.') !== false) {
                            $lastSep = max(strrpos($pStr, ','), strrpos($pStr, '.'));
                            $pStr = substr($pStr, 0, $lastSep); 
                        } else {
                            $pStr = str_replace(['.', ','], '', $pStr);
                        }
                        $vPrice = (float) preg_replace('/[^0-9]/', '', $pStr);
                    }

                    // Clean Qty
                    $stock = 0;
                    $unit = 'Pcs';
                    $description = null;
                    if (!empty($vQtyRaw)) {
                        $keteranganStr = trim((string) $vQtyRaw);
                        if (preg_match('/^(\d+(?:[.,]\d+)?)\s*(.*)$/i', $keteranganStr, $matches)) {
                            $stock = (float) str_replace(',', '.', $matches[1]);
                            if (!empty(trim($matches[2]))) {
                                $unit = trim($matches[2]);
                            }
                        } else {
                            $description = $keteranganStr;
                        }
                    }

                    // Determine if complete
                    $status = 'published';
                    if (empty($vName) || $vPrice === null || $vPrice === 0 || $stock <= 0) {
                        $status = 'draft';
                    }

                    $productData = [
                        'dimension' => $vDim,
                        'price' => $vPrice,
                        'unit' => $unit,
                        'description' => $description,
                        'status' => $status,
                        'min_stock' => 5,
                        'category_id' => $category->id,
                    ];

                    $product = null;
                    if ($vSku) {
                        $product = Product::where('sku', $vSku)->first();
                    }
                    if (!$product) {
                        $product = Product::where('name', $vName)->first();
                    }

                    if ($product) {
                        $productData['stock'] = $stock;
                        $productData['name'] = $vName;
                        $product->update($productData);
                    } else {
                        $productData['name'] = $vName;
                        $productData['sku'] = $vSku ?: strtoupper(Str::random(8));
                        $productData['stock'] = $stock;
                        $product = Product::create($productData);
                    }

                    if ($imagePath) {
                        $product->update(['image' => $imagePath]);
                    }
                    Log::info("  Imported product: {$vName} (status: {$status}, stock: {$stock}, image: " . ($imagePath ?: 'none') . ")");
                }
            }
        }
    }

    /**
     * Extract images directly from the xlsx zip archive
     * This is the fallback when getDrawingCollection returns 0
     */
    protected function extractImagesFromZip($sheet, $sheetName): array
    {
        $images = [];
        
        try {
            $zip = new \ZipArchive();
            if ($zip->open($this->filePath) !== true) {
                Log::warning("Could not open xlsx as zip");
                return $images;
            }

            // Find the sheet index
            $sheetIndex = $sheet->getParent()->getIndex($sheet);
            
            // Read the drawing relationships for this sheet
            $drawingRelsFile = "xl/drawings/_rels/drawing" . ($sheetIndex + 1) . ".xml.rels";
            $drawingFile = "xl/drawings/drawing" . ($sheetIndex + 1) . ".xml";
            
            $imageFiles = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $filename = $zip->getNameIndex($i);
                if (preg_match('/^xl\/media\/(image\d+\.\w+)$/i', $filename, $m)) {
                    $imageFiles[$m[1]] = $filename;
                }
            }
            
            $drawingXml = $zip->getFromName($drawingFile);
            if ($drawingXml) {
                $xml = simplexml_load_string($drawingXml);
                $xml->registerXPathNamespace('xdr', 'http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing');
                $xml->registerXPathNamespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
                $xml->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                
                $relsMap = [];
                $relsXml = $zip->getFromName($drawingRelsFile);
                if ($relsXml) {
                    $rels = simplexml_load_string($relsXml);
                    foreach ($rels->Relationship as $rel) {
                        $rId = (string) $rel['Id'];
                        $target = (string) $rel['Target'];
                        $relsMap[$rId] = $target;
                    }
                }
                
                $anchors = $xml->xpath('//xdr:twoCellAnchor | //xdr:oneCellAnchor');
                
                foreach ($anchors as $anchor) {
                    $from = $anchor->children('http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing')->from;
                    if (!$from) continue;
                    
                    $col = (int) $from->col;
                    $row = (int) $from->row;
                    
                    $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);
                    $cellRef = $colLetter . ($row + 1);
                    
                    $pic = $anchor->children('http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing')->pic;
                    if (!$pic) continue;
                    
                    $blipFill = $pic->children('http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing')->blipFill;
                    if (!$blipFill) continue;
                    
                    $blip = $blipFill->children('http://schemas.openxmlformats.org/drawingml/2006/main')->blip;
                    if (!$blip) continue;
                    
                    $rEmbed = (string) $blip->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')->embed;
                    
                    if (isset($relsMap[$rEmbed])) {
                        $imgRelPath = $relsMap[$rEmbed];
                        $imgFileName = basename($imgRelPath);
                        $imgZipPath = 'xl/media/' . $imgFileName;
                        
                        $imageContents = $zip->getFromName($imgZipPath);
                        if ($imageContents) {
                            $ext = strtolower(pathinfo($imgFileName, PATHINFO_EXTENSION)) ?: 'png';
                            $storageName = 'products/import_' . Str::random(10) . '.' . $ext;
                            Storage::disk('public')->put($storageName, $imageContents);
                            $images[$cellRef] = $storageName;
                        }
                    }
                }
            }
            $zip->close();
        } catch (\Exception $e) {
            Log::error("  Error extracting images from zip: " . $e->getMessage());
        }
        
        return $images;
    }

    protected function parseVariants($rawString)
    {
        $rawString = trim((string)$rawString);
        if (empty($rawString)) return [];
        
        $variants = [];
        $defaultParts = [];
        $lines = explode("\n", $rawString);
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;
            
            $isVariant = false;
            if (strpos($line, ':') !== false) {
                list($key, $val) = explode(':', $line, 2);
                $key = strtolower(trim($key));
                // Variant keys are usually short (e.g. Small, Medium, Large)
                if (strlen($key) > 0 && strlen($key) <= 25) {
                    $variants[$key] = trim($val);
                    $isVariant = true;
                }
            }
            
            if (!$isVariant) {
                $defaultParts[] = $line;
            }
        }
        
        if (!empty($defaultParts)) {
            $variants['default'] = implode("\n", $defaultParts);
        }
        
        return $variants;
    }

    protected function nextColumn(string $col): string
    {
        $col++;
        return $col;
    }
}
