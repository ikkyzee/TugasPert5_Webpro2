<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Typography */
        body { 
            font-family: 'Poppins', sans-serif;
            display: flex; 
            flex-direction: column; 
            min-height: 100vh; 
            background-color: #f8f9fa;
        }
        main { flex: 1; }

        /* Custom Animations & Hover Effects */
        .hover-scale {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-scale:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .btn-glow {
            transition: all 0.3s ease;
        }
        .btn-glow:hover {
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }
        
        /* Hero Section Overlay & Text Anim */
        .hero-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.2));
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
        }
        .hero-title {
            animation: slideUp 1s ease forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        .hero-subtitle {
            animation: slideUp 1s ease 0.3s forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        .hero-btn {
            animation: fadeIn 1s ease 0.6s forwards;
            opacity: 0;
        }

        @keyframes slideUp {
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            to { opacity: 1; }
        }

        /* Features Section */
        .feature-icon-wrapper {
            width: 70px;
            height: 70px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: #e9ecef;
            color: #212529;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        .feature-box:hover .feature-icon-wrapper {
            background-color: #212529;
            color: #fff;
            transform: scale(1.1);
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>