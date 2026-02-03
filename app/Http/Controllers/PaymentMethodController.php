<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $paymentMethods = PaymentMethod::all();
        return view('payment_methods.index', compact('paymentMethods'));
    }

    public function create()
    {
        return view('payment_methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_methods,name',
            'code' => 'nullable|string|max:50|unique:payment_methods,code',
            'is_active' => 'boolean',
        ]);

        PaymentMethod::create($request->all());

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method created successfully.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('payment_methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:payment_methods,name,' . $paymentMethod->id,
            'code' => 'nullable|string|max:50|unique:payment_methods,code,' . $paymentMethod->id,
            'is_active' => 'boolean',
        ]);

        $paymentMethod->update($request->all());

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method updated successfully.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        // Check if payment method is used in transactions
        if ($paymentMethod->transactions()->count() > 0) {
            return redirect()->route('payment-methods.index')
                ->with('error', 'Cannot delete payment method. It has associated transactions.');
        }

        $paymentMethod->delete();

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method deleted successfully.');
    }

    public function trash()
    {
        $paymentMethods = PaymentMethod::onlyTrashed()->get();
        return view('payment_methods.trash', compact('paymentMethods'));
    }

    public function restore($id)
    {
        $paymentMethod = PaymentMethod::onlyTrashed()->findOrFail($id);
        $paymentMethod->restore();

        return redirect()->route('payment-methods.trash')
            ->with('success', 'Payment method restored successfully.');
    }

    public function forceDelete($id)
    {
        $paymentMethod = PaymentMethod::onlyTrashed()->findOrFail($id);
        
        // Check if payment method is used in transactions
        if ($paymentMethod->transactions()->withTrashed()->count() > 0) {
            return redirect()->route('payment-methods.trash')
                ->with('error', 'Cannot permanently delete payment method. It has associated transactions.');
        }

        $paymentMethod->forceDelete();

        return redirect()->route('payment-methods.trash')
            ->with('success', 'Payment method permanently deleted.');
    }
}
