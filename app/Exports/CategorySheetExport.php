<?php

namespace App\Exports;

use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class CategorySheetExport implements WithTitle, WithEvents
{
    protected Category $category;

    public function __construct(Category $category)
    {
        $this->category = $category;
    }

    public function title(): string
    {
        // Excel sheet name max 31 characters, no special chars
        $name = $this->category->name;
        $name = preg_replace('/[\\\\\/\?\*\[\]\:]/', '', $name);
        return mb_substr($name, 0, 31);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $products = $this->category->products()->orderBy('name')->get();

                if ($products->isEmpty()) {
                    return;
                }

                // ===== LEFT TABLE (Columns A-E): No. | Image | Item | Ukuran | Keterangan =====
                $leftHeaders = ['No.', 'Image', 'Item', 'Ukuran', 'Keterangan'];
                $leftCols = ['A', 'B', 'C', 'D', 'E'];

                // ===== RIGHT TABLE (Columns G-L): No. | Image | ITEM | DIMENSI | PRICE | KETERANGAN =====
                $rightHeaders = ['No.', 'Image', 'ITEM', 'DIMENSI', 'PRICE', 'KETERANGAN'];
                $rightCols = ['G', 'H', 'I', 'J', 'K', 'L'];

                // Set column widths
                $sheet->getColumnDimension('A')->setWidth(5);   // No.
                $sheet->getColumnDimension('B')->setWidth(18);  // Image
                $sheet->getColumnDimension('C')->setWidth(25);  // Item
                $sheet->getColumnDimension('D')->setWidth(18);  // Ukuran
                $sheet->getColumnDimension('E')->setWidth(18);  // Keterangan
                $sheet->getColumnDimension('F')->setWidth(3);   // Separator
                $sheet->getColumnDimension('G')->setWidth(5);   // No.
                $sheet->getColumnDimension('H')->setWidth(18);  // Image
                $sheet->getColumnDimension('I')->setWidth(25);  // ITEM
                $sheet->getColumnDimension('J')->setWidth(18);  // DIMENSI
                $sheet->getColumnDimension('K')->setWidth(18);  // PRICE
                $sheet->getColumnDimension('L')->setWidth(18);  // KETERANGAN

                $headerRow = 1;

                // Write LEFT headers
                foreach ($leftHeaders as $i => $header) {
                    $cell = $leftCols[$i] . $headerRow;
                    $sheet->setCellValue($cell, $header);
                }

                // Write RIGHT headers
                foreach ($rightHeaders as $i => $header) {
                    $cell = $rightCols[$i] . $headerRow;
                    $sheet->setCellValue($cell, $header);
                }

                // Style LEFT header
                $leftHeaderRange = 'A1:E1';
                $this->styleHeader($sheet, $leftHeaderRange);

                // Style RIGHT header
                $rightHeaderRange = 'G1:L1';
                $this->styleHeader($sheet, $rightHeaderRange);

                // Write product data
                $dataRow = 2;
                $productIndex = 1;

                foreach ($products as $product) {
                    // Set row height for image
                    $sheet->getRowDimension($dataRow)->setRowHeight(80);

                    // === LEFT TABLE DATA ===
                    $sheet->setCellValue('A' . $dataRow, $productIndex);
                    // Image in column B
                    $this->addProductImage($sheet, $product, 'B' . $dataRow);
                    $sheet->setCellValue('C' . $dataRow, $product->name);
                    $sheet->setCellValue('D' . $dataRow, $this->formatSize($product));
                    $sheet->setCellValue('E' . $dataRow, $product->description ?? ($product->stock . ' buah'));

                    // === RIGHT TABLE DATA ===
                    $sheet->setCellValue('G' . $dataRow, $productIndex);
                    // Image in column H
                    $this->addProductImage($sheet, $product, 'H' . $dataRow);
                    $sheet->setCellValue('I' . $dataRow, strtoupper($product->name));
                    $sheet->setCellValue('J' . $dataRow, $this->formatSize($product));
                    $sheet->setCellValue('K' . $dataRow, $product->price ? number_format($product->price, 0, ',', '.') : '');
                    $sheet->setCellValue('L' . $dataRow, $product->stock . ' Pcs');

                    // Style data cells
                    $this->styleDataRow($sheet, $dataRow, $leftCols);
                    $this->styleDataRow($sheet, $dataRow, $rightCols);

                    $productIndex++;
                    $dataRow++;
                }

                // Add borders to the entire data range
                $lastDataRow = $dataRow - 1;
                if ($lastDataRow >= 2) {
                    $this->addBorders($sheet, "A1:E{$lastDataRow}");
                    $this->addBorders($sheet, "G1:L{$lastDataRow}");
                }
            },
        ];
    }

    /**
     * Style header row with green background
     */
    private function styleHeader($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2E7D32'], // Dark green
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
    }

    /**
     * Style data row cells
     */
    private function styleDataRow($sheet, int $row, array $cols): void
    {
        foreach ($cols as $col) {
            $cell = $col . $row;
            $sheet->getStyle($cell)->applyFromArray([
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
                'font' => [
                    'size' => 10,
                ],
            ]);
        }
    }

    /**
     * Add borders to range
     */
    private function addBorders($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'B0B0B0'],
                ],
            ],
        ]);
    }

    /**
     * Add product image to cell
     */
    private function addProductImage($sheet, $product, string $cell): void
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
            // If image can't be loaded, just skip it
            $sheet->setCellValue($cell, '[Gambar]');
        }
    }

    /**
     * Format product size/dimensions
     */
    private function formatSize($product): string
    {
        if ($product->location) {
            return $product->location;
        }
        return '-';
    }
}
