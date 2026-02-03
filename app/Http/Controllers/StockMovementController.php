<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stockMovements = StockMovement::with('product')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('stock_movements.index', compact('stockMovements'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stock_movements.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            // Create stock movement record
            StockMovement::create([
                'product_id' => $request->product_id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'note' => $request->note,
                'reference_type' => 'manual',
                'reference_id' => auth()->id(),
            ]);

            // Update product stock
            $product = Product::findOrFail($request->product_id);
            
            if ($request->type === 'in') {
                $product->stock += $request->quantity;
            } else {
                if ($product->stock < $request->quantity) {
                    throw new \Exception('Insufficient stock. Current stock: ' . $product->stock);
                }
                $product->stock -= $request->quantity;
            }
            
            $product->save();

            DB::commit();

            return redirect()->route('stock-movements.index')
                ->with('success', 'Stock movement recorded successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(StockMovement $stockMovement)
    {
        return view('stock_movements.show', compact('stockMovement'));
    }

    public function bulk()
    {
        $products = Product::all();
        return view('stock_movements.bulk', compact('products'));
    }

    public function bulkStore(Request $request)
    {
        $request->validate([
            'movements' => 'required|array',
            'movements.*.product_id' => 'required|exists:products,id',
            'movements.*.quantity' => 'required|integer|min:1',
            'movements.*.note' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->movements as $movement) {
                if ($movement['quantity'] > 0) {
                    // Create stock movement record
                    StockMovement::create([
                        'product_id' => $movement['product_id'],
                        'type' => 'in',
                        'quantity' => $movement['quantity'],
                        'note' => $movement['note'] ?? 'Bulk stock in',
                        'reference_type' => 'bulk',
                        'reference_id' => auth()->id(),
                    ]);

                    // Update product stock
                    $product = Product::findOrFail($movement['product_id']);
                    $product->stock += $movement['quantity'];
                    $product->save();
                }
            }

            DB::commit();

            return redirect()->route('stock-movements.index')
                ->with('success', 'Bulk stock in completed successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage())
                ->withInput();
        }
    }
}
