{{-- resources/views/produk/index.blade.php --}}
@extends('app')

@section('title', 'Produk')

@section('content')
<link rel="stylesheet" href="{{ asset('css/produk/index.css') }}">
<div class="container products-container">
    <div class="products-header">
        <h2 class="products-title">🛍️ Daftar Produk</h2>
        <p class="products-subtitle">Temukan produk berkualitas dengan harga terbaik</p>
    </div>

    @auth
        @if(auth()->user()->role === 'admin')
            <div class="admin-controls">
                <a href="{{ route('produk.create') }}" class="btn-add-product">
                    <i class="fas fa-plus"></i>
                    Tambah Produk
                </a>
            </div>
        @endif
    @endauth

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($produk->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3 class="empty-title">Belum Ada Produk</h3>
            <p class="empty-message">
                Saat ini belum ada produk yang tersedia.
                @auth
                    @if(auth()->user()->role === 'admin')
                        Silakan tambahkan produk baru untuk memulai.
                    @else
                        Silakan kembali lagi nanti untuk melihat produk terbaru.
                    @endif
                @else
                    Silakan login untuk melihat produk yang tersedia.
                @endauth
            </p>
        </div>
    @else
        <div class="products-grid">
            @foreach ($produk as $index => $p)
                <div class="product-card" style="animation: fadeInUp 0.6s ease {{ $index * 0.1 }}s both;">
                    <div class="product-header">
                        <h5 class="product-title">{{ $p->nama }}</h5>
                        <p class="product-description">
                            {{ $p->deskripsi ?? 'Tidak ada deskripsi tersedia untuk produk ini.' }}
                        </p>
                    </div>

                    <div class="product-meta">
                        <div class="price-badge">
                            <i class="fas fa-tag me-1"></i>
                            Rp{{ number_format($p->harga, 0, ',', '.') }}
                        </div>
                        <div class="stock-badge {{ $p->stok > 0 ? 'in-stock' : 'out-of-stock' }}">
                            <i class="fas fa-{{ $p->stok > 0 ? 'check-circle' : 'times-circle' }}"></i>
                            Stok: {{ $p->stok }}
                        </div>
                    </div>

                    <div class="product-actions">
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <div class="admin-actions">
                                    <a href="{{ route('produk.edit', $p->id) }}" class="btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('produk.destroy', $p->id) }}" style="flex: 1;" onsubmit="return confirmDelete('{{ $p->nama }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @else
                                <a
                                    href="{{ $p->stok > 0 ? route('produk.buy', $p->id) : '#' }}"
                                    class="btn-buy {{ $p->stok == 0 ? 'disabled' : '' }}"
                                    {{ $p->stok == 0 ? 'aria-disabled=true tabindex=-1 style=pointer-events:none;opacity:0.6;' : '' }}>
                                    @if($p->stok > 0)
                                        <i class="fas fa-shopping-cart"></i>
                                        Beli Sekarang
                                    @else
                                        <i class="fas fa-times-circle"></i>
                                        Stok Habis
                                    @endif
                                </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-buy">
                                <i class="fas fa-sign-in-alt"></i>
                                Login untuk Membeli
                            </a>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
<script src="{{asset('js/produk/index.js')}}"></script>
@endsection
