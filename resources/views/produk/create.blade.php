@extends('app')

@section('title', 'Tambah Produk')

@section('content')
<div class="add-product-container">
    <!-- Hero Section -->
    <div class="form-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <h1 class="form-title">
                        <i class="fas fa-plus-circle me-3"></i>
                        Add New Product
                    </h1>
                    <p class="form-subtitle">Create a new product for your store</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Form -->
    <div class="container form-main">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="modern-alert error mb-4">
                        <div class="alert-header">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Validation Errors!</strong>
                        </div>
                        <ul class="error-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Product Form -->
                <div class="modern-form-card">
                    <div class="card-glow"></div>
                    <div class="form-content">
                        <div class="form-header">
                            <h3 class="form-card-title">
                                <i class="fas fa-box me-2"></i>
                                Product Information
                            </h3>
                            <p class="form-card-subtitle">Fill in the details below to create your product</p>
                        </div>

                        <form action="{{ route('produk.store') }}" method="POST" id="productForm">
                            @csrf

                            <!-- Product Name -->
                            <div class="form-group">
                                <label for="nama" class="form-label">
                                    <i class="fas fa-tag me-2"></i>
                                    Product Name
                                </label>
                                <div class="input-wrapper">
                                    <input type="text"
                                           name="nama"
                                           class="form-control modern-input"
                                           id="nama"
                                           value="{{ old('nama') }}"
                                           placeholder="Enter product name..."
                                           required>
                                    <div class="input-focus-ring"></div>
                                </div>
                                <small class="form-hint">Choose a clear and descriptive name</small>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label for="deskripsi" class="form-label">
                                    <i class="fas fa-align-left me-2"></i>
                                    Description
                                </label>
                                <div class="input-wrapper">
                                    <textarea name="deskripsi"
                                              class="form-control modern-input"
                                              id="deskripsi"
                                              rows="4"
                                              placeholder="Describe your product features and benefits...">{{ old('deskripsi') }}</textarea>
                                    <div class="input-focus-ring"></div>
                                </div>
                                <small class="form-hint">Optional: Add details about your product</small>
                            </div>

                            <!-- Price and Stock Row -->
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="harga" class="form-label">
                                            <i class="fas fa-dollar-sign me-2"></i>
                                            Price (Rp)
                                        </label>
                                        <div class="input-wrapper">
                                            <div class="input-prefix">Rp</div>
                                            <input type="number"
                                                   name="harga"
                                                   class="form-control modern-input has-prefix"
                                                   id="harga"
                                                   value="{{ old('harga') }}"
                                                   placeholder="0"
                                                   min="0"
                                                   step="1000"
                                                   required>
                                            <div class="input-focus-ring"></div>
                                        </div>
                                        <small class="form-hint">Set your product price</small>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-group">
                                        <label for="stok" class="form-label">
                                            <i class="fas fa-boxes me-2"></i>
                                            Stock Quantity
                                        </label>
                                        <div class="input-wrapper">
                                            <input type="number"
                                                   name="stok"
                                                   class="form-control modern-input"
                                                   id="stok"
                                                   value="{{ old('stok') }}"
                                                   placeholder="0"
                                                   min="0"
                                                   required>
                                            <div class="input-focus-ring"></div>
                                        </div>
                                        <small class="form-hint">Available quantity</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="form-actions">
                                <a href="{{ route('produk.index') }}" class="btn-modern-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Back to Products
                                </a>
                                <button type="submit" class="btn-modern-primary">
                                    <i class="fas fa-save me-2"></i>
                                    <span class="btn-text">Save Product</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Help Section -->
                <div class="help-section mt-4">
                    <div class="help-card">
                        <h4 class="help-title">
                            <i class="fas fa-lightbulb me-2"></i>
                            Tips for Success
                        </h4>
                        <div class="help-grid">
                            <div class="help-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Use clear, descriptive product names</span>
                            </div>
                            <div class="help-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Set competitive pricing</span>
                            </div>
                            <div class="help-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Keep accurate stock levels</span>
                            </div>
                            <div class="help-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Write compelling descriptions</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="{{ asset('css/produk/create.css') }}">
<script src="{{ asset('js/produk/create.js') }}"></script>
@endsection
