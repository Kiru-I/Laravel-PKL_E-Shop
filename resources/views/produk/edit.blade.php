@extends('app')

@section('title', 'Edit Produk')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 50%, #1a1a1a 100%);
            --secondary-gradient: linear-gradient(45deg, #dc3545, #c82333);
            --accent-gradient: linear-gradient(45deg, #ffffff, #f8f9fa);
            --glass-bg: rgba(0, 0, 0, 0.3);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-shadow: 0 2px 10px rgba(255,255,255,0.1);
            --form-glass-bg: rgba(255, 255, 255, 0.05);
            --input-glass-bg: rgba(255, 255, 255, 0.08);
            --error-gradient: linear-gradient(45deg, #dc3545, #e74c3c);
            --success-gradient: linear-gradient(45deg, #28a745, #20c997);
        }

        body {
            background: var(--primary-gradient);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: #ffffff;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background Elements */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 20% 50%, rgba(220, 53, 69, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(220, 53, 69, 0.08) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        /* Modern Glassmorphism Navbar */
        .modern-navbar {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            padding: 0.8rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .modern-navbar:hover {
            background: rgba(0, 0, 0, 0.7);
        }

        /* Logo Styling */
        .navbar-brand {
            font-size: 1.8rem !important;
            font-weight: 800 !important;
            background: linear-gradient(45deg, #dc3545, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            filter: drop-shadow(0 4px 8px rgba(220, 53, 69, 0.4));
        }

        .navbar-brand i {
            margin-right: 0.5rem;
            background: linear-gradient(45deg, #dc3545, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Navigation Links */
        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500 !important;
            padding: 0.6rem 1.2rem !important;
            margin: 0 0.2rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            text-decoration: none !important;
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .navbar-nav .nav-link:hover::before {
            left: 100%;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(220, 53, 69, 0.2) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }

        .navbar-nav .nav-link.active {
            background: rgba(220, 53, 69, 0.3) !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .navbar-nav .nav-link i {
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }

        /* Main Content Container */
        .main-content {
            padding: 2rem 0;
            min-height: calc(100vh - 80px);
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(45deg, #dc3545, #ffffff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
            text-shadow: var(--text-shadow);
        }

        .page-subtitle {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            font-weight: 400;
        }

        /* Form Container */
        .form-container {
            background: var(--form-glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .form-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--secondary-gradient);
        }

        /* Form Labels */
        .form-label {
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }

        .form-label i {
            margin-right: 0.5rem;
            color: #dc3545;
        }

        /* Form Controls */
        .form-control {
            background: var(--input-glass-bg);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            color: #ffffff;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        /* Textarea */
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        /* Error Alert */
        .alert-danger {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.15), rgba(231, 76, 60, 0.15));
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ffffff;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.2);
        }

        .alert-danger strong {
            color: #dc3545;
        }

        .alert-danger ul {
            margin-top: 0.5rem;
        }

        .alert-danger li {
            margin-bottom: 0.3rem;
        }

        /* Buttons */
        .btn-modern-primary {
            background: var(--secondary-gradient);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }

        .btn-modern-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.6);
            color: white;
        }

        .btn-modern-primary i {
            margin-right: 0.5rem;
        }

        .btn-modern-secondary {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.4);
            padding: 0.7rem 2rem;
            border-radius: 25px;
            color: white !important;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }

        .btn-modern-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.8);
            color: white;
            transform: translateY(-2px);
        }

        .btn-modern-secondary i {
            margin-right: 0.5rem;
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 0.5rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .form-container {
            animation: float 6s ease-in-out infinite;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }

            .form-container {
                padding: 1.5rem;
                margin: 1rem;
            }

            .button-group {
                flex-direction: column;
            }

            .btn-modern-primary,
            .btn-modern-secondary {
                width: 100%;
                justify-content: center;
            }

            .main-content {
                padding: 1rem 0;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 1.8rem;
            }

            .form-container {
                padding: 1rem;
                border-radius: 15px;
            }

            .form-control {
                padding: 0.7rem 0.8rem;
            }
        }

        /* Hover Effects */
        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-group:hover .form-label {
            color: #dc3545;
            transform: translateX(5px);
        }

        /* Focus Within Effect */
        .form-group:focus-within .form-label {
            color: #dc3545;
            transform: translateX(5px);
        }

        /* Animated Underline for Inputs */
        .form-control {
            position: relative;
        }

        .form-control::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--secondary-gradient);
            transition: width 0.3s ease;
        }

        .form-control:focus::after {
            width: 100%;
        }
    </style>
    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <i class="fas fa-edit me-3"></i>
                    Edit Produk
                </h1>
                <p class="page-subtitle">Perbarui informasi produk dengan mudah</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <!-- Error Alert (would be shown if there are Laravel validation errors) -->
                    <div class="alert alert-danger" style="display: none;" id="errorAlert">
                        <strong><i class="fas fa-exclamation-triangle me-2"></i>Whoops!</strong> Ada beberapa masalah dengan input Anda.<br><br>
                        <ul class="mb-0" id="errorList">
                            <!-- Error items would be populated here by Laravel -->
                        </ul>
                    </div>

                    <!-- Form Container -->
                    <div class="form-container">
                        <form id="editProductForm" action="#" method="POST">
                            <!-- In Laravel, this would be: action="{{ route('produk.update', $produk->id) }}" -->
                            <!-- CSRF and Method tokens would be here in Laravel -->

                            <div class="form-group">
                                <label for="nama" class="form-label">
                                    <i class="fas fa-tag"></i>
                                    Nama Produk
                                </label>
                                <input type="text"
                                       name="nama"
                                       id="nama"
                                       class="form-control"
                                       value="iPhone 14 Pro Max"
                                       placeholder="Masukkan nama produk"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="harga" class="form-label">
                                    <i class="fas fa-dollar-sign"></i>
                                    Harga
                                </label>
                                <input type="number"
                                       name="harga"
                                       id="harga"
                                       class="form-control"
                                       value="15999000"
                                       placeholder="Masukkan harga produk"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="stok" class="form-label">
                                    <i class="fas fa-boxes"></i>
                                    Stok
                                </label>
                                <input type="number"
                                       name="stok"
                                       id="stok"
                                       class="form-control"
                                       value="25"
                                       placeholder="Masukkan jumlah stok"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="deskripsi" class="form-label">
                                    <i class="fas fa-align-left"></i>
                                    Deskripsi
                                </label>
                                <textarea name="deskripsi"
                                          id="deskripsi"
                                          class="form-control"
                                          rows="4"
                                          placeholder="Masukkan deskripsi produk">iPhone 14 Pro Max dengan layar Super Retina XDR 6.7 inci, chip A16 Bionic yang revolusioner, dan sistem kamera Pro yang canggih dengan kemampuan foto dan video yang luar biasa.</textarea>
                            </div>

                            <div class="button-group">
                                <button type="submit" class="btn btn-modern-primary">
                                    <i class="fas fa-save"></i>
                                    Update Produk
                                </button>
                                <a href="#" class="btn btn-modern-secondary">
                                    <!-- In Laravel: href="{{ route('produk.index') }}" -->
                                    <i class="fas fa-arrow-left"></i>
                                    Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @push('scripts')
    <script>
        // Form submission with loading state
        document.getElementById('editProductForm').addEventListener('submit', function(e) {
            e.preventDefault(); // Remove this in production

            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            // Show loading state
            submitBtn.innerHTML = '<span class="loading-spinner"></span>Menyimpan...';
            submitBtn.disabled = true;

            // Simulate API call (remove this in production)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;

                // Show success message (you can implement this)
                alert('Produk berhasil diperbarui!');
            }, 2000);
        });

        // Enhanced form interactions
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.closest('.form-group').style.transform = 'translateX(5px)';
            });

            input.addEventListener('blur', function() {
                this.closest('.form-group').style.transform = 'translateX(0)';
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.modern-navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(0, 0, 0, 0.8)';
            } else {
                navbar.style.background = 'rgba(0, 0, 0, 0.6)';
            }
        });
    </script>
    @endpush

@endsection
