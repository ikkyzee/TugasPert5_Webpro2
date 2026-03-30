<footer class="bg-dark text-white pt-5 pb-3 mt-5 shadow-lg border-top border-5 border-primary">
    <div class="container">
        <div class="row gy-4 mb-4">
            <div class="col-lg-4 col-md-6">
                <h4 class="fw-bold mb-3 text-primary">{{ $title ?? 'ArditStore' }}</h4>
                <p class="text-secondary pe-md-4">
                    Toko sneakers original terpercaya yang menyediakan koleksi terbaru dan terlengkap untuk kebutuhan
                    gaya hidup aktif dan modern Anda. Melangkah penuh gaya bersama kami.
                </p>
            </div>
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-semibold mb-3">Informasi Kontak</h5>
                <ul class="list-unstyled text-secondary">
                    <li class="mb-2"><i class="bi bi-geo-alt-fill me-2 text-primary"></i> Jl. NusaBaru No. 216,
                        Baleendah Bandung</li>
                    <li class="mb-2"><i class="bi bi-telephone-fill me-2 text-primary"></i> +62 812-3456-7890</li>
                    <li class="mb-2"><i class="bi bi-envelope-fill me-2 text-primary"></i> cs@arditstoreofficial.co.id</li>
                    <li class="mb-2"><i class="bi bi-clock-fill me-2 text-primary"></i> Senin - Sabtu, 09:00 - 21:00
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 col-md-12 text-md-start text-lg-center">
                <h5 class="fw-semibold mb-3">Sosial Media</h5>
                <p class="text-secondary">Ikuti kami untuk mendapatkan update promo diskon terbaru!</p>
                <div class="d-flex gap-3 justify-content-md-start justify-content-lg-center mt-3">
                    <a href="#" class="btn btn-outline-light rounded-circle feature-icon-wrapper p-0"
                        style="width: 45px; height: 45px; background:transparent;">
                        <i class="bi bi-instagram fs-5"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light rounded-circle feature-icon-wrapper p-0"
                        style="width: 45px; height: 45px; background:transparent;">
                        <i class="bi bi-facebook fs-5"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light rounded-circle feature-icon-wrapper p-0"
                        style="width: 45px; height: 45px; background:transparent;">
                        <i class="bi bi-twitter fs-5"></i>
                    </a>
                    <a href="#" class="btn btn-outline-light rounded-circle feature-icon-wrapper p-0"
                        style="width: 45px; height: 45px; background:transparent;">
                        <i class="bi bi-youtube fs-5"></i>
                    </a>
                </div>
            </div>
        </div>

        <hr class="border-secondary opacity-50">

        <div class="row pt-2 align-items-center text-secondary">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                &copy; {{ date('Y') }} <span class="fw-bold text-white">{{ $title ?? 'ArditStore' }}</span>. Hak Cipta
                Dilindungi.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="text-decoration-none text-secondary hover-scale ms-3">Syarat & Ketentuan</a>
                <a href="#" class="text-decoration-none text-secondary hover-scale ms-3">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
</footer>