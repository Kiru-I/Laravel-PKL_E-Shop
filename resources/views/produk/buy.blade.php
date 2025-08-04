@extends('app')

@section('title', 'Beli Produk')

@section('content')
<div class="purchase-container">
    <!-- Hero Section -->
    <div class="purchase-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <h1 class="purchase-title">
                        <i class="fas fa-shopping-cart me-3"></i>
                        Complete Your Purchase
                    </h1>
                    <p class="purchase-subtitle">Secure checkout in just a few clicks</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Purchase Form -->
    <div class="container purchase-main">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                <!-- Product Card -->
                <div class="modern-card product-preview mb-4">
                    <div class="card-glow"></div>
                    <div class="card-content">
                        <div class="row align-items-center">
                            <div class="col-12 col-sm-8">
                                <h3 class="product-name">{{ $produk->nama }}</h3>
                                <p class="product-description">{{ $produk->deskripsi }}</p>
                                <div class="product-meta">
                                    <span class="price-tag">
                                        <i class="fas fa-tag me-2"></i>
                                        Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                    </span>
                                    <span class="stock-info ms-3">
                                        <i class="fas fa-boxes me-2"></i>
                                        {{ $produk->stok }} available
                                    </span>
                                </div>
                            </div>
                            <div class="col-12 col-sm-4 text-sm-end mt-3 mt-sm-0">
                                <div class="product-badge">
                                    @if($produk->stok > 10)
                                        <span class="badge-success">
                                            <i class="fas fa-check-circle me-1"></i>In Stock
                                        </span>
                                    @elseif($produk->stok > 0)
                                        <span class="badge-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>Limited
                                        </span>
                                    @else
                                        <span class="badge-danger">
                                            <i class="fas fa-times-circle me-1"></i>Out of Stock
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Purchase Form -->
                <div class="modern-card purchase-form">
                    <div class="card-glow"></div>
                    <div class="card-content">
                        <form method="POST" action="{{ route('produk.purchase', $produk->id) }}" id="purchaseForm">
                            @csrf

                            <!-- Quantity Selection -->
                            <div class="form-group mb-4">
                                <label for="quantity" class="form-label">
                                    <i class="fas fa-sort-numeric-up me-2"></i>
                                    Quantity
                                </label>
                                <div class="quantity-selector">
                                    <button type="button" class="quantity-btn minus" onclick="changeQuantity(-1)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number"
                                           name="quantity"
                                           id="quantity"
                                           class="form-control quantity-input"
                                           min="1"
                                           max="{{ $produk->stok }}"
                                           value="1"
                                           required>
                                    <button type="button" class="quantity-btn plus" onclick="changeQuantity(1)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <small class="form-text">Maximum: {{ $produk->stok }} items</small>
                            </div>

                            <!-- Price Calculation -->
                            <div class="price-calculation mb-4">
                                <div class="calculation-row">
                                    <span class="calc-label">Unit Price:</span>
                                    <span class="calc-value">Rp{{ number_format($produk->harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="calculation-row">
                                    <span class="calc-label">Quantity:</span>
                                    <span class="calc-value" id="displayQuantity">1</span>
                                </div>
                                <hr class="calc-divider">
                                <div class="calculation-row total-row">
                                    <span class="calc-label">Total:</span>
                                    <span class="calc-value total-price" id="totalPrice">
                                        Rp{{ number_format($produk->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                <button type="submit" class="btn-modern-primary purchase-btn" @if($produk->stok <= 0) disabled @endif>
                                    <i class="fas fa-credit-card me-2"></i>
                                    <span class="btn-text">Complete Purchase</span>
                                </button>
                                <a href="{{ route('produk.index') }}" class="btn-modern-secondary back-btn">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Back to Products
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Security Info -->
                <div class="security-info text-center mt-4">
                    <div class="security-badges">
                        <span class="security-badge">
                            <i class="fas fa-shield-alt me-2"></i>Secure Payment
                        </span>
                        <span class="security-badge">
                            <i class="fas fa-lock me-2"></i>SSL Protected
                        </span>
                        <span class="security-badge">
                            <i class="fas fa-undo me-2"></i>Easy Returns
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const unitPrice = {{ $produk->harga }};
    const maxStock = {{ $produk->stok }};
</script>
<link rel="stylesheet" href="{{ asset('css/produk/buy.css') }}">
<script src="{{asset('js/produk/buy.js')}}"></script>
@endsection
