<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Picqer\Barcode\BarcodeGeneratorPNG;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'buy_price' => 'required',
            'stock' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Clean price and buy_price by removing thousand separators
        if (isset($data['price'])) {
            $data['price'] = str_replace(['.', ','], '', $data['price']);
        }
        if (isset($data['buy_price'])) {
            $data['buy_price'] = str_replace(['.', ','], '', $data['buy_price']);
        }

        // Generate barcode if not present
        if (empty($data['barcode'])) {
            $data['barcode'] = time() . rand(100, 999);
        }

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads/products'), $imageName);
            $data['image'] = 'uploads/products/' . $imageName;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'buy_price' => 'required',
            'stock' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Clean price and buy_price by removing thousand separators
        if (isset($data['price'])) {
            $data['price'] = str_replace(['.', ','], '', $data['price']);
        }
        if (isset($data['buy_price'])) {
            $data['buy_price'] = str_replace(['.', ','], '', $data['buy_price']);
        }

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('uploads/products'), $imageName);
            $data['image'] = 'uploads/products/' . $imageName;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Role check: Only superadmin can soft delete? 
        // Requirement: "superadmin (bisa soft delete)"
        // "admin (gabisa soft delete)" -> implying admin cannot delete at all or cannot force delete?
        // Usually soft delete is the "safe" delete. 
        // Let's assume Admin CANNOT delete products at all, only Superadmin can.
        
        if (auth()->user()->role !== 'superadmin') {
            return back()->with('error', 'Only Superadmin can delete products.');
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function trash()
    {
        // Allow users with gudang_kelola access or superadmin
        if (!in_array(auth()->user()->role, ['superadmin', 'admin']) && !\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'gudang_kelola')) {
            abort(403, 'Unauthorized action.');
        }

        $products = Product::onlyTrashed()->get();
        return view('products.trash', compact('products'));
    }

    public function restore($id)
    {
        // Allow users with gudang_kelola access or superadmin
        if (!in_array(auth()->user()->role, ['superadmin', 'admin']) && !\App\Models\MenuAccess::hasAccess(auth()->user()->role, 'gudang_kelola')) {
            abort(403, 'Unauthorized action.');
        }

        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return redirect()->route('products.trash')->with('success', 'Product restored successfully.');
    }

    public function forceDelete($id)
    {
        // Only superadmin can force delete
        if (auth()->user()->role !== 'superadmin') {
            abort(403, 'Unauthorized action. Only Superadmin can permanently delete products.');
        }

        $product = Product::onlyTrashed()->findOrFail($id);
        
        // Delete image if exists
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->forceDelete();

        return redirect()->route('products.trash')->with('success', 'Product permanently deleted.');
    }

    public function printBarcode(Request $request)
    {
        $products = Product::all();
        return view('products.print_barcode', compact('products'));
    }

    public function printLabels(Request $request)
    {
        $productsToPrint = [];
        $quantities = $request->input('quantities', []);

        foreach ($quantities as $id => $qty) {
            if ($qty > 0) {
                $product = Product::find($id);
                if ($product) {
                    $productsToPrint[] = [
                        'product' => $product,
                        'qty' => $qty
                    ];
                }
            }
        }

        if (empty($productsToPrint)) {
            return redirect()->route('products.print-barcode')
                ->with('error', 'Please select at least one product to print.');
        }

        return view('products.labels', compact('productsToPrint'));
    }

    public function printSingleLabel(Product $product)
    {
        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $barcodeData = $generator->getBarcode($product->barcode, $generator::TYPE_CODE_128);
        $base64 = base64_encode($barcodeData);

        return view('products.print_single_label', compact('product', 'barcodeData', 'base64'));
    }

    // AJAX method to search product by barcode
    public function searchByBarcode(Request $request)
    {
        $barcode = $request->input('barcode');
        
        if (!$barcode) {
            return response()->json(['success' => false, 'message' => 'Barcode is required']);
        }

        $product = Product::where('barcode', $barcode)->first();

        if ($product) {
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'barcode' => $product->barcode,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'image' => $product->image ? asset($product->image) : null,
                    'category' => $product->category ? $product->category->name : null
                ]
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Product not found']);
    }

    // AJAX method to get product details
    public function getProductDetails($id)
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }

        // Generate barcode for display
        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $barcodeData = $generator->getBarcode($product->barcode, $generator::TYPE_CODE_128);
        $base64 = base64_encode($barcodeData);

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'barcode' => $product->barcode,
                'description' => $product->description,
                'price' => $product->price,
                'buy_price' => $product->buy_price,
                'stock' => $product->stock,
                'image' => $product->image ? asset($product->image) : null,
                'category' => $product->category ? $product->category->name : null,
                'barcode_image' => 'data:image/png;base64,' . $base64
            ]
        ]);
    }
}
