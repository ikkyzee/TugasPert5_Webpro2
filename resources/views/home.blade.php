@extends('layouts.app')

@section('title', $title)

@section('content')
    <!-- Hero Section -->
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" data-bs-interval="5000">
                <img src="{{ asset('images/hero_1.png') }}" class="d-block w-100" alt="Banner 1" style="object-fit: cover; height: 75vh;">
                <div class="hero-overlay"></div>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 top-0">
                    <h1 class="fw-bold hero-title display-3 text-white">{{ $title }}</h1>
                    <p class="fs-4 hero-subtitle text-light mb-4">{{ $tagline }}</p>
                    <a href="#katalog" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-semibold hero-btn btn-glow">
                        <i class="bi bi-cart-fill me-2"></i> Belanja Sekarang
                    </a>
                </div>
            </div>
            <div class="carousel-item" data-bs-interval="5000">
                <img src="{{ asset('images/hero_2.png') }}" class="d-block w-100" alt="Banner 2" style="object-fit: cover; height: 75vh;">
                <div class="hero-overlay"></div>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 top-0">
                    <h1 class="fw-bold hero-title display-3 text-white">Koleksi Terbaru Rilis!</h1>
                    <p class="fs-4 hero-subtitle text-light mb-4">Dapatkan penawaran menarik khusus bulan ini.</p>
                    <a href="#katalog" class="btn btn-outline-light btn-lg rounded-pill px-5 py-3 fw-semibold hero-btn btn-glow border-2">
                        Lihat Promo
                    </a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Features Section -->
    <div class="container mt-5 pt-4">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="feature-box p-4 rounded bg-white shadow-sm h-100 border-0 hover-scale">
                    <div class="feature-icon-wrapper">
                        <i class="bi bi-truck fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Pengiriman Cepat</h5>
                    <p class="text-muted mb-0">Pesanan Anda akan tiba di depan pintu dalam waktu singkat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box p-4 rounded bg-white shadow-sm h-100 border-0 hover-scale">
                    <div class="feature-icon-wrapper">
                        <i class="bi bi-shield-check fs-2"></i>
                    </div>
                    <h5 class="fw-bold">100% Original</h5>
                    <p class="text-muted mb-0">Semua produk kami dijamin keasliannya dan berkualitas tinggi.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box p-4 rounded bg-white shadow-sm h-100 border-0 hover-scale">
                    <div class="feature-icon-wrapper">
                        <i class="bi bi-arrow-return-left fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Garansi Pengembalian</h5>
                    <p class="text-muted mb-0">Tidak puas dengan produk? Kembalikan dalam 7 hari secara gratis.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Katalog Section -->
    <div class="container mt-5 pt-5 mb-5" id="katalog">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-5">Katalog Unggulan</h2>
            <div class="mx-auto bg-primary rounded" style="height: 4px; width: 60px; margin-top: 10px; margin-bottom: 20px;"></div>
            <p class="text-muted fs-5">Pilih gaya yang paling cocok dengan karakter Anda.</p>
        </div>

        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 hover-scale overflow-hidden rounded-4">
                        <div class="position-relative">
                            <img src="{{ str_starts_with($product['img'], 'http') ? $product['img'] : asset($product['img']) }}" class="card-img-top w-100" alt="{{ $product['name'] }}" style="object-fit: cover; height: 250px;">
                            <span class="badge bg-dark position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill shadow-sm">Hot Item</span>
                        </div>
                        <div class="card-body p-4 text-center">
                            <h5 class="card-title fw-bold mb-2">{{ $product['name'] }}</h5>
                            <h6 class="text-primary fw-bold fs-5 mb-3">{{ $product['price'] }}</h6>
                            <p class="card-text text-muted">{{ $product['desc'] }}</p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-4 pt-0 text-center">
                            <button class="btn btn-dark w-100 rounded-pill py-2 fw-semibold btn-glow">
                                <i class="bi bi-eye me-2"></i> Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Contact Section -->
    <div class="container my-5 pt-5" id="kontak">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
                <h2 class="fw-bold display-5 mb-4">Hubungi Kami</h2>
                <div class="bg-primary rounded mb-4 mx-auto mx-lg-0" style="height: 4px; width: 60px;"></div>
                <p class="text-muted fs-5 mb-4">Punya pertanyaan, kritik, atau saran? Jangan ragu untuk mengirim pesan kepada kami. Tim kami akan segera merespons Anda.</p>
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start mb-4">
                    <div class="feature-icon-wrapper bg-dark text-white rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="bi bi-geo-alt fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Alamat Toko</h6>
                        <p class="text-muted mb-0">Jl. NusaBaru No. 216, Baleendah Bandung</p>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start mb-4">
                    <div class="feature-icon-wrapper bg-dark text-white rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="bi bi-envelope fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Email Bantuan</h6>
                        <p class="text-muted mb-0">cs@arditstoreofficial.co.id</p>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-center justify-content-lg-start mb-4">
                    <div class="feature-icon-wrapper bg-dark text-white rounded-circle me-3" style="width: 50px; height: 50px;">
                        <i class="bi bi-telephone fs-4"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">WhatsApp / Telepon</h6>
                        <p class="text-muted mb-0">+62 812-3456-7890</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="/kontak" method="POST">
                        @csrf
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="name" name="name" placeholder="Nama Lengkap" required>
                            <label for="name">Nama Lengkap</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="name@example.com" required>
                            <label for="email">Alamat Email</label>
                        </div>
                        <div class="form-floating mb-4">
                            <textarea class="form-control rounded-3" placeholder="Tulis pesan Anda disini" id="message" name="message" style="height: 150px" required></textarea>
                            <label for="message">Pesan Anda</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold fs-5 btn-glow">
                            <i class="bi bi-send-fill me-2"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Kritik & Saran Section -->
    <div class="container mb-5 pb-5">
        <div class="text-center mb-5">
            <h3 class="fw-bold display-6">Apa Kata Mereka</h3>
            <div class="bg-primary rounded mb-4 mx-auto" style="height: 4px; width: 60px;"></div>
            <p class="text-muted fs-5">Kritik dan saran dari pengunjung setia kami.</p>
        </div>

        @if(isset($feedbacks) && $feedbacks->count() > 0)
            <div class="row g-4">
                @foreach($feedbacks as $feedback)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-scale">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4 me-3" style="width: 50px; height: 50px;">
                                    {{ strtoupper(substr($feedback->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $feedback->name }}</h6>
                                    <small class="text-muted">{{ $feedback->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            <p class="text-muted fst-italic mb-0">"{{ $feedback->message }}"</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center p-5 bg-light rounded-4 text-muted" style="border: 2px dashed #dee2e6;">
                <i class="bi bi-chat-square-quote fs-1 mb-3 d-block"></i>
                <h5 class="fw-bold">Belum ada kritik & saran</h5>
                <p>Jadilah yang pertama memberikan pesan dan masukkan untuk kami!</p>
            </div>
        @endif
    </div>
@endsection