@extends('app')

@section('title', 'My Purchases')

@section('content')
<link rel="stylesheet" href="{{asset('css/purchase/purchases.css')}}">
<div class="container mt-4">
    <!-- Page Header -->
    <div class="purchases-header mb-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-8">
                <h2 class="purchases-title">
                    <i class="fas fa-shopping-bag me-3"></i>
                    My Purchases
                </h2>
                <p class="purchases-subtitle">Track your order history and downloads</p>
            </div>
            @if (!$purchases->isEmpty())
                <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="purchase-stats">
                        <div class="stat-badge">
                            <span class="stat-number">{{ $purchases->count() }}</span>
                            <span class="stat-label">Orders</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-modern">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if ($purchases->isEmpty())
        <div class="empty-purchases">
            <div class="empty-content">
                <div class="empty-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <h3 class="empty-title">No Purchases Yet</h3>
                <p class="empty-description">You haven't made any purchases yet. Start shopping to see your order history here.</p>
                <a href="{{ route('produk.index') }}" class="btn-modern-primary">
                    <i class="fas fa-shopping-cart me-2"></i>Start Shopping
                </a>
            </div>
        </div>
    @else
        <!-- Desktop Table View -->
        <div class="desktop-purchases d-none d-lg-block">
            <div class="modern-table-wrapper">
                <div class="table-responsive">
                    <table class="table modern-purchases-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag me-2"></i>#</th>
                                <th><i class="fas fa-box me-2"></i>Product Name</th>
                                <th><i class="fas fa-tag me-2"></i>Price (each)</th>
                                <th><i class="fas fa-sort-numeric-up me-2"></i>Quantity</th>
                                <th><i class="fas fa-calculator me-2"></i>Total</th>
                                <th><i class="fas fa-calendar me-2"></i>Purchased At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchases as $index => $purchase)
                                <tr class="purchase-row">
                                    <td>
                                        <span class="order-number">#{{ str_pad($index + 1, 3, '0', STR_PAD_LEFT) }}</span>
                                    </td>
                                    <td>
                                        <div class="product-info">
                                            <div class="product-avatar">
                                                {{ substr($purchase->produk->nama, 0, 1) }}
                                            </div>
                                            <span class="product-name">{{ $purchase->produk->nama }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="price-tag">Rp{{ number_format($purchase->produk->harga, 0, ',', '.') }}</span>
                                    </td>
                                    <td>
                                        <span class="quantity-badge">{{ $purchase->quantity }}</span>
                                    </td>
                                    <td>
                                        <span class="total-price">Rp{{ number_format($purchase->produk->harga * $purchase->quantity, 0, ',', '.') }}</span>
                                    </td>
                                    <td>
                                        <div class="date-time">
                                            <span class="date">{{ $purchase->created_at->format('d M Y') }}</span>
                                            <small class="time">{{ $purchase->created_at->format('H:i') }}</small>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Mobile/Tablet Card View -->
        <div class="mobile-purchases d-block d-lg-none">
            <div class="purchases-grid">
                @foreach ($purchases as $index => $purchase)
                    <div class="purchase-card">
                        <div class="card-header">
                            <div class="order-info">
                                <span class="order-id">#{{ str_pad($index + 1, 3, '0', STR_PAD_LEFT) }}</span>
                                <span class="order-date">{{ $purchase->created_at->format('d M Y - H:i') }}</span>
                            </div>
                            <span class="status-completed">
                                <i class="fas fa-check-circle me-1"></i>Completed
                            </span>
                        </div>

                        <div class="card-body">
                            <div class="product-summary">
                                <div class="product-avatar-large">
                                    {{ substr($purchase->produk->nama, 0, 1) }}
                                </div>
                                <div class="product-details">
                                    <h4 class="product-title">{{ $purchase->produk->nama }}</h4>
                                </div>
                            </div>

                            <div class="purchase-details">
                                <div class="detail-item">
                                    <span class="label">
                                        <i class="fas fa-tag me-2"></i>Unit Price
                                    </span>
                                    <span class="value">Rp{{ number_format($purchase->produk->harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="label">
                                        <i class="fas fa-sort-numeric-up me-2"></i>Quantity
                                    </span>
                                    <span class="value">{{ $purchase->quantity }}</span>
                                </div>
                                <div class="detail-item total-item">
                                    <span class="label">
                                        <i class="fas fa-calculator me-2"></i>Total
                                    </span>
                                    <span class="value total">Rp{{ number_format($purchase->produk->harga * $purchase->quantity, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Summary Section -->
        <div class="purchases-summary mt-5">
            <div class="summary-card">
                <div class="summary-header">
                    <h3><i class="fas fa-chart-bar me-3"></i>Purchase Summary</h3>
                </div>
                <div class="summary-body">
                    <div class="summary-grid">
                        <div class="summary-item">
                            <div class="summary-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="summary-content">
                                <span class="summary-number">{{ $purchases->count() }}</span>
                                <span class="summary-label">Total Orders</span>
                            </div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div class="summary-content">
                                <span class="summary-number">{{ $purchases->sum('quantity') }}</span>
                                <span class="summary-label">Items Bought</span>
                            </div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-icon">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <div class="summary-content">
                                <span class="summary-number">Rp{{ number_format($purchases->sum(function($purchase) { return $purchase->produk->harga * $purchase->quantity; }), 0, ',', '.') }}</span>
                                <span class="summary-label">Total Spent</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
