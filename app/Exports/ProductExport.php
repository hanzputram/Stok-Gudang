<?php

namespace App\Exports;

use App\Models\Category;
use App\Models\Product;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductExport
{
    /**
     * Generate the Excel file and return the file path
     */
    public function export(): string
    {
        $spreadsheet = new Spreadsheet();

        // Remove default sheet
        $spreadsheet->removeSheetByIndex(0);

        $categories = Category::with(['products' => function ($query) {
            $query->orderBy('name');
        }])->orderBy('name')->get();

        $sheetIndex = 0;
        foreach ($categories as $category) {
            if ($category->products->count() === 0) {
                continue;
            }

            $sheet = new Worksheet($spreadsheet, $this->sanitizeSheetName($category->name));
            $spreadsheet->addSheet($sheet, $sheetIndex);
            $this->buildCategorySheet($sheet, $category, $category->products);
            $sheetIndex++;
        }

        // If no sheets were added, create an empty one
        if ($sheetIndex === 0) {
            $sheet = new Worksheet($spreadsheet, 'Data Kosong');
            $spreadsheet->addSheet($sheet, 0);
            $sheet->setCellValue('A1', 'Tidak ada produk untuk di-export');
        }

        $spreadsheet->setActiveSheetIndex(0);

        // Save to temp file
        $filename = 'stok_gudang_' . date('Y-m-d_His') . '.xlsx';
        $path = storage_path('app/temp/' . $filename);

        // Ensure directory exists
        if (!is_dir(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($path);

        // Clean up
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return $path;
    }

    /**
     * Build a single category sheet with dual-table layout
     */
    private function buildCategorySheet(Worksheet $sheet, Category $category, $products): void
    {
        // ===== COLUMN WIDTHS =====
        $sheet->getColumnDimension('A')->setWidth(5);   // No.
        $sheet->getColumnDimension('B')->setWidth(18);  // Image
        $sheet->getColumnDimension('C')->setWidth(28);  // Item
        $sheet->getColumnDimension('D')->setWidth(18);  // Ukuran
        $sheet->getColumnDimension('E')->setWidth(18);  // Keterangan
        $sheet->getColumnDimension('F')->setWidth(3);   // Separator
        $sheet->getColumnDimension('G')->setWidth(5);   // No.
        $sheet->getColumnDimension('H')->setWidth(18);  // Image
        $sheet->getColumnDimension('I')->setWidth(28);  // ITEM
        $sheet->getColumnDimension('J')->setWidth(18);  // DIMENSI
        $sheet->getColumnDimension('K')->setWidth(18);  // PRICE
        $sheet->getColumnDimension('L')->setWidth(18);  // KETERANGAN

        // ===== LEFT TABLE HEADERS (A-E) =====
        $leftHeaders = ['No.', 'Image', 'Item', 'Ukuran', 'Keterangan'];
        $leftCols = ['A', 'B', 'C', 'D', 'E'];

        foreach ($leftHeaders as $i => $header) {
            $sheet->setCellValue($leftCols[$i] . '1', $header);
        }
        $this->styleHeader($sheet, 'A1:E1');

        // ===== RIGHT TABLE HEADERS (G-L) =====
        $rightHeaders = ['No.', 'Image', 'ITEM', 'DIMENSI', 'PRICE', 'KETERANGAN'];
        $rightCols = ['G', 'H', 'I', 'J', 'K', 'L'];

        foreach ($rightHeaders as $i => $header) {
            $sheet->setCellValue($rightCols[$i] . '1', $header);
        }
        $this->styleHeader($sheet, 'G1:L1');

        // ===== WRITE PRODUCT DATA =====
        $row = 2;
        $num = 1;

        foreach ($products as $product) {
            $sheet->getRowDimension($row)->setRowHeight(80);

            // --- LEFT TABLE ---
            $sheet->setCellValue("A{$row}", $num);
            $this->addProductImage($sheet, $product, "B{$row}");
            $sheet->setCellValue("C{$row}", $product->name);
            $sheet->setCellValue("D{$row}", $product->location ?: '-');
            $sheet->setCellValue("E{$row}", $this->buildKeterangan($product));

            // --- RIGHT TABLE ---
            $sheet->setCellValue("G{$row}", $num);
            $this->addProductImage($sheet, $product, "H{$row}");
            $sheet->setCellValue("I{$row}", strtoupper($product->name));
            $sheet->setCellValue("J{$row}", $product->location ?: '-');
            $sheet->setCellValue("K{$row}", $product->price ? 'Rp ' . number_format($product->price, 0, ',', '.') : '');
            $sheet->setCellValue("L{$row}", $product->stock . ' Pcs');

            // Style data cells
            $this->styleDataRow($sheet, $row, $leftCols);
            $this->styleDataRow($sheet, $row, $rightCols);

            $num++;
            $row++;
        }

        // ===== BORDERS =====
        $lastRow = $row - 1;
        if ($lastRow >= 2) {
            $this->addBorders($sheet, "A1:E{$lastRow}");
            $this->addBorders($sheet, "G1:L{$lastRow}");
        }

        // Freeze header row
        $sheet->freezePane('A2');
    }

    /**
     * Build keterangan text
     */
    private function buildKeterangan(Product $product): string
    {
        $parts = [];
        if ($product->stock > 0) {
            $parts[] = $product->stock . ' buah';
        }
        if ($product->description) {
            $parts[] = $product->description;
        }
        return implode(' - ', $parts) ?: '-';
    }

    /**
     * Add product image to cell
     */
    private function addProductImage(Worksheet $sheet, Product $product, string $cell): void
    {
        if (!$product->image) {
            return;
        }

        $imagePath = storage_path('app/public/' . $product->image);

        if (!file_exists($imagePath)) {
            return;
        }

        try {
            $drawing = new Drawing();
            $drawing->setName($product->name);
            $drawing->setDescription($product->name);
            $drawing->setPath($imagePath);
            $drawing->setWidth(70);
            $drawing->setHeight(70);
            $drawing->setCoordinates($cell);
            $drawing->setOffsetX(5);
            $drawing->setOffsetY(5);
            $drawing->setWorksheet($sheet);
        } catch (\Exception $e) {
            // Skip if image can't be loaded
        }
    }

    /**
     * Style header row
     */
    private function styleHeader(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
                'name' => 'Calibri',
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2E7D32'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '1B5E20'],
                ],
            ],
        ]);
    }

    /**
     * Style data row
     */
    private function styleDataRow(Worksheet $sheet, int $row, array $cols): void
    {
        foreach ($cols as $col) {
            $sheet->getStyle($col . $row)->applyFromArray([
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
                'font' => [
                    'size' => 10,
                    'name' => 'Calibri',
                ],
            ]);
        }
    }

    /**
     * Add borders to range
     */
    private function addBorders(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'BDBDBD'],
                ],
            ],
        ]);
    }

    /**
     * Sanitize sheet name for Excel compatibility
     */
    private function sanitizeSheetName(string $name): string
    {
        // Remove invalid characters
        $name = preg_replace('/[\\\\\/\?\*\[\]\:]/', '', $name);
        // Max 31 characters
        return mb_substr(trim($name), 0, 31);
    }
}
