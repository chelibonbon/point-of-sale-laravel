<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $cart = session('cart', []);
        $paymentMethods = PaymentMethod::where('is_active', true)->get();
        
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $subtotal = $item['price'] * $item['quantity'];
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $subtotal
                ];
                $total += $subtotal;
            }
        }

        return view('kasir.index', compact('cartItems', 'total', 'paymentMethods'));
    }

    public function addToCart(Request $request)
    {
        // Log all incoming data
        \Log::info('=== addToCart called ===');
        \Log::info('Request method: ' . $request->method());
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $request->validate([
            'product_code' => 'required|string|min:1',
            'quantity' => 'required|integer|min:1|max:100'
        ], [
            'product_code.required' => 'Product barcode is required',
            'product_code.min' => 'Product barcode cannot be empty',
            'quantity.required' => 'Quantity is required',
            'quantity.min' => 'Quantity must be at least 1',
            'quantity.max' => 'Quantity cannot exceed 100 units'
        ]);

        // Debug logging
        \Log::info('Adding to cart - Product Code: ' . $request->product_code . ', Quantity: ' . $request->quantity);

        $product = Product::where('barcode', $request->product_code)
            ->first();

        \Log::info('Product found: ' . ($product ? 'Yes - ID: ' . $product->id . ', Name: ' . $product->name : 'No'));

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found! Barcode: "' . $request->product_code . '" is not in our system.'
            ]);
        }

        if ($product->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock! Only ' . $product->stock . ' units available for "' . $product->name . '". You requested ' . $request->quantity . ' units.'
            ]);
        }

        $cart = session('cart', []);
        
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                'quantity' => $request->quantity,
                'price' => $product->price
            ];
        }

        session(['cart' => $cart]);

        $currentQuantity = $cart[$product->id]['quantity'];

        return response()->json([
            'success' => true,
            'message' => $currentQuantity > $request->quantity ? 
                'Product quantity updated! "' . $product->name . '" - Total: ' . $currentQuantity . ' units' :
                'Product "' . $product->name . '" added to cart! (' . $request->quantity . ' units)',
            'product' => [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $currentQuantity
            ]
        ]);
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:0'
        ]);

        $cart = session('cart', []);
        $productId = $request->product_id;
        $quantity = $request->quantity;

        if ($quantity == 0) {
            unset($cart[$productId]);
        } else {
            $product = Product::find($productId);
            if ($product && $product->stock >= $quantity) {
                $cart[$productId]['quantity'] = $quantity;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock!'
                ]);
            }
        }

        session(['cart' => $cart]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated!'
        ]);
    }

    public function removeFromCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'pin' => 'required|string'
        ]);

        // Check if user is leader_kasir or superadmin
        if (!in_array(auth()->user()->role, ['leader_kasir', 'superadmin'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only Leader Kasir can remove items from cart!'
            ]);
        }

        // Verify PIN
        if ($request->pin !== '123') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid PIN!'
            ]);
        }

        $cart = session('cart', []);
        unset($cart[$request->product_id]);
        session(['cart' => $cart]);

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart!'
        ]);
    }

    public function clearCart()
    {
        session(['cart' => []]);
        return response()->json([
            'success' => true,
            'message' => 'Cart cleared!'
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'payment_method_id' => 'required|integer',
            'amount_paid' => 'required|numeric|min:0'
        ]);

        $cart = session('cart', []);
        
        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty!'
            ]);
        }

        // Calculate total
        $total = 0;
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $total += $item['price'] * $item['quantity'];
            }
        }

        $amountPaid = $request->amount_paid;
        $change = $amountPaid - $total;

        if ($amountPaid < $total) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient payment!'
            ]);
        }

        DB::beginTransaction();
        try {
            // Generate unique transaction code
            $transactionCode = 'TRX' . date('Ymd') . str_pad(Transaction::count() + 1, 4, '0', STR_PAD_LEFT);
            
            // Get payment method name
            $paymentMethod = PaymentMethod::find($request->payment_method_id);
            $paymentMethodName = $paymentMethod ? $paymentMethod->name : 'cash';
            
            // Create transaction
            $transaction = Transaction::create([
                'transaction_code' => $transactionCode,
                'total_amount' => $total,
                'pay_amount' => $amountPaid,
                'change_amount' => $change,
                'payment_method' => $paymentMethodName
            ]);

            // Add transaction items and update stock
            foreach ($cart as $productId => $item) {
                $product = Product::find($productId);
                if ($product) {
                    // Create transaction item
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $productId,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'buy_price' => $product->buy_price,
                        'subtotal' => $item['price'] * $item['quantity']
                    ]);

                    // Update product stock
                    $product->decrement('stock', $item['quantity']);
                }
            }

            DB::commit();

            // Clear cart
            session(['cart' => []]);

            return response()->json([
                'success' => true,
                'message' => 'Transaction completed successfully!',
                'transaction_id' => $transaction->transaction_code,
                'total' => $total,
                'amount_paid' => $amountPaid,
                'change' => $change
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Transaction failed: ' . $e->getMessage()
            ]);
        }
    }

    public function searchProduct(Request $request)
    {
        $query = $request->get('q');
        $products = Product::where('name', 'like', "%{$query}%")
            ->orWhere('barcode', 'like', "%{$query}%")
            ->where('stock', '>', 0)
            ->limit(10)
            ->get(['id', 'name', 'barcode', 'price', 'stock']);

        return response()->json($products);
    }
    
    public function printReceipt($transactionCode)
    {
        $transaction = Transaction::with('items.product')->where('transaction_code', $transactionCode)->firstOrFail();
        
        // Set timezone for consistent display
        config(['app.timezone' => 'Asia/Jakarta']);
        
        return view('kasir.print-receipt', compact('transaction'));
    }
    
    public function verifyPin(Request $request)
    {
        $request->validate([
            'pin' => 'required|string',
            'action' => 'required|string|in:remove_item,clear_cart'
        ]);
        
        $user = auth()->user();
        $pin = $request->pin;
        
        // For demo purposes, using a simple PIN verification
        // In production, you should use a more secure method
        $validPins = [
            'leader_kasir' => '1234',  // Default PIN for leader kasir
            'admin' => '5678',        // Default PIN for admin
            'superadmin' => '9999',   // Default PIN for superadmin
        ];
        
        // Check if user has permission and PIN is valid
        if (in_array($user->role, ['leader_kasir', 'admin', 'superadmin'])) {
            $expectedPin = $validPins[$user->role] ?? '1234';
            
            if ($pin === $expectedPin) {
                return response()->json([
                    'success' => true,
                    'message' => 'PIN verified successfully'
                ]);
            }
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Invalid PIN or insufficient permissions'
        ], 403);
    }
    
    public function removeItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer'
        ]);
        
        $productId = $request->product_id;
        $cart = session('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session(['cart' => $cart]);
            
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Item not found in cart'
        ]);
    }
    
    public function getTotals()
    {
        $cart = session('cart', []);
        $total = 0;
        
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $total += $item['price'] * $item['quantity'];
            }
        }
        
        return response()->json([
            'success' => true,
            'total' => $total,
            'item_count' => count($cart)
        ]);
    }
}
