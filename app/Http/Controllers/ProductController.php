<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Imports\ProductsImport;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Filter by stock status
        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->lowStock();
            } elseif ($request->stock_status === 'out') {
                $query->where('stock', 0);
            } elseif ($request->stock_status === 'available') {
                $query->whereColumn('stock', '>', 'min_stock');
            }
        }

        // Sorting
        $sortBy = $request->get('sort', 'name');
        $sortDir = $request->get('dir', 'asc');

        $allowedSorts = ['name', 'stock', 'price', 'created_at', 'sku'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $viewMode = $request->get('view', 'grid');

        return view('products.index', compact('products', 'categories', 'viewMode'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validated);

        // Create initial stock movement
        if ($product->stock > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $product->stock,
                'stock_before' => 0,
                'stock_after' => $product->stock,
                'note' => 'Stok awal',
            ]);
        }

        return redirect()->route('products.show', $product)
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'stockMovements.user']);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:50|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'min_stock' => 'required|integer|min:0',
            'price' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.show', $product)
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Delete image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:1000',
        ]);

        $stockBefore = $product->stock;

        if ($validated['type'] === 'in') {
            $stockAfter = $stockBefore + $validated['quantity'];
        } elseif ($validated['type'] === 'out') {
            $stockAfter = max(0, $stockBefore - $validated['quantity']);
        } else {
            // adjustment — set to exact value
            $stockAfter = $validated['quantity'];
            $validated['quantity'] = abs($stockAfter - $stockBefore);
        }

        $product->update(['stock' => $stockAfter]);

        StockMovement::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'stock_before' => $stockBefore,
            'stock_after' => $stockAfter,
            'note' => $validated['note'],
        ]);

        return redirect()->route('products.show', $product)
            ->with('success', 'Stok berhasil diperbarui!');
    }

    public function export(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        $products = $query->orderBy('name')->get();

        // Group products by category
        $grouped = $products->groupBy(fn($p) => $p->category->name);

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0); // Remove default sheet

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A5F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];

        $cellStyle = [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ];

        foreach ($grouped as $categoryName => $catProducts) {
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle(substr($categoryName, 0, 31)); // Excel max 31 chars

            // Headers
            $headers = ['No', 'SKU', 'Nama Barang', 'Stok', 'Min. Stok', 'Harga', 'Unit', 'Dimensi', 'Lokasi', 'Status', 'Tanggal'];
            foreach ($headers as $i => $header) {
                $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
                $sheet->setCellValue($col . '1', $header);
            }
            $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);
            $sheet->getRowDimension(1)->setRowHeight(30);

            // Data
            $rowNum = 2;
            $no = 1;
            foreach ($catProducts as $product) {
                $sheet->setCellValue('A' . $rowNum, $no);
                $sheet->setCellValue('B' . $rowNum, $product->sku);
                $sheet->setCellValue('C' . $rowNum, $product->name);
                $sheet->setCellValue('D' . $rowNum, $product->stock);
                $sheet->setCellValue('E' . $rowNum, $product->min_stock);
                $sheet->setCellValue('F' . $rowNum, $product->price ?? 0);
                $sheet->setCellValue('G' . $rowNum, $product->unit ?? 'Pcs');
                $sheet->setCellValue('H' . $rowNum, $product->dimension ?? '-');
                $sheet->setCellValue('I' . $rowNum, $product->location ?? '-');
                $sheet->setCellValue('J' . $rowNum, $product->status ?? 'published');
                $sheet->setCellValue('K' . $rowNum, $product->created_at->format('d/m/Y'));

                $sheet->getStyle('A' . $rowNum . ':K' . $rowNum)->applyFromArray($cellStyle);
                $rowNum++;
                $no++;
            }

            // Auto-size columns
            foreach (range('A', 'K') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }
        }

        // If no products, create empty sheet
        if ($spreadsheet->getSheetCount() === 0) {
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Kosong');
            $sheet->setCellValue('A1', 'Tidak ada produk');
        }

        $spreadsheet->setActiveSheetIndex(0);

        $fileName = 'stok_barang_' . date('Y-m-d') . '.xlsx';
        $tempPath = storage_path('app/' . $fileName);
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempPath);

        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls|max:51200',
        ]);

        try {
            $importer = new ProductsImport();
            $importer->import($request->file('excel_file'));
            return redirect()->route('products.index')->with('success', 'Data barang berhasil diimpor!');
        } catch (\Exception $e) {
            \Log::error('Import error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return redirect()->route('products.index')->with('error', 'Gagal mengimpor data: ' . $e->getMessage());
        }
    }
}
