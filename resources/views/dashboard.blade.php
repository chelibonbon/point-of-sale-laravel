@extends('layouts.app')

@section('content')
<div
    class="d-flex flex-column"
    style="
        min-height: 100vh;
        background:
            linear-gradient(to bottom, #ffffff 0%, rgba(255,255,255,0) 100%),
            url('{{ asset('assets/img/backgrounds/blue-bg.jpg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    "
>
    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Welcome Card -->
        <div class="row">
            <div class="col-lg-8 mb-4 order-0">
                <div class="card" style="background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(6px); border-radius: 16px;">
                    <div class="d-flex align-items-end row">
                        <div class="col-sm-7">
                            <div class="card-body">
                                <h5 class="card-title text-primary">
                                    Congratulations {{ auth()->user()->name }}! 🎉
                                </h5>
                                <p class="mb-4">
                                    You are logged in as <span class="fw-bold">{{ ucfirst(auth()->user()->role) }}</span>.
                                    <br>Here's your business overview for today.
                                </p>
                                <div class="d-flex gap-2">
                                    @if($todayTransactions > 0)
                                    <span class="badge bg-success">{{ $todayTransactions }} transactions today</span>
                                    @endif
                                    @if($lowStockProducts > 0)
                                    <span class="badge bg-warning">{{ $lowStockProducts }} products low stock</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-5 text-center text-sm-left">

                           
                        </div>
                    </div>
                </div>
            </div>

            @if(in_array(auth()->user()->role, ['superadmin', 'admin', 'manajer']))
            <!-- Stats Cards -->
            <div class="col-lg-4 col-md-4 order-1">
                <div class="row">
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card" style="background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(6px); border-radius: 16px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-label-primary rounded p-2 me-3">
                                        <i class="ri-store-2-line text-primary"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold d-block mb-1">Products</span>
                                        <h3 class="card-title mb-2">{{ $productCount }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card" style="background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(6px); border-radius: 16px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-label-success rounded p-2 me-3">
                                        <i class="ri-user-3-line text-success"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold d-block mb-1">Users</span>
                                        <h3 class="card-title mb-2">{{ $userCount }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card" style="background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(6px); border-radius: 16px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-label-info rounded p-2 me-3">
                                        <i class="ri-shopping-cart-line text-info"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold d-block mb-1">Transactions</span>
                                        <h3 class="card-title mb-2">{{ $totalTransactions }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                        <div class="card" style="background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(6px); border-radius: 16px;">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-label-warning rounded p-2 me-3">
                                        <i class="ri-alert-line text-warning"></i>
                                    </div>
                                    <div>
                                        <span class="fw-semibold d-block mb-1">Low Stock</span>
                                        <h3 class="card-title mb-2">{{ $lowStockProducts }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Additional Dashboard Content -->
        @if(in_array(auth()->user()->role, ['superadmin', 'admin', 'manajer']))
        <div class="row mt-4">
            <!-- Recent Transactions -->
            <div class="col-lg-8 mb-4">
                <div class="card" style="background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(6px); border-radius: 16px;">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Transactions</h5>
                    </div>
                    <div class="card-body">
                        @if($recentTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Transaction Code</th>
                                        <th>Total Amount</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentTransactions as $transaction)
                                    <tr>
                                        <td>{{ $transaction->transaction_code }}</td>
                                        <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                        <td><span class="badge bg-success">Completed</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <p class="text-muted">No transactions yet.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="col-lg-4 mb-4">
                <div class="card" style="background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(6px); border-radius: 16px;">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Top Selling Products</h5>
                    </div>
                    <div class="card-body">
                        @if($topProducts->count() > 0)
                        @foreach($topProducts as $index => $product)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar bg-label-primary rounded p-2 me-3">
                                <span class="text-primary fw-bold">{{ $index + 1 }}</span>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">{{ $product->name }}</h6>
                                <small class="text-muted">{{ $product->total_sold }} sold</small>
                            </div>
                            <div class="text-end">
                                <small class="text-muted">Stock: {{ $product->stock }}</small>
                            </div>
                        </div>
                        @endforeach
                        @else
                        <p class="text-muted">No sales data yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
