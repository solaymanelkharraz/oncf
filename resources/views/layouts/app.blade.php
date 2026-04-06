<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ONCF Premium - @yield('title')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;800;900&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-blue: #0A2540;
            --accent-orange: #FF6200;
            --accent-orange-hover: #FF7A29;
            --bg-color: #F7F9FC;
            --card-bg: rgba(255, 255, 255, 0.9);
            --shadow-soft: 0 20px 40px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 30px 60px rgba(0, 0, 0, 0.12);
        }
        
        body { 
            background-color: var(--bg-color); 
            font-family: 'Inter', sans-serif;
            color: #333;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6, .fw-bold { font-family: 'Outfit', sans-serif; }
        
        /* Glass Navbar */
        .navbar { 
            background: rgba(10, 37, 64, 0.85) !important; 
            backdrop-filter: blur(15px);
            border-bottom: 3px solid var(--accent-orange); 
            padding: 1.2rem 0; 
            transition: all 0.3s ease;
        }
        .navbar-brand { font-size: 1.5rem; letter-spacing: 1px; }
        .nav-link { 
            font-weight: 500; 
            text-transform: uppercase; 
            font-size: 0.9rem; 
            margin-left: 20px; 
            color: rgba(255,255,255,0.8) !important;
            transition: color 0.3s, transform 0.3s;
        }
        .nav-link:hover { color: #fff !important; transform: translateY(-2px); }
        .badge.bg-danger { background: var(--accent-orange) !important; box-shadow: 0 0 10px rgba(255, 98, 0, 0.6); }

        /* Modern Hero */
        .hero-section { 
            background: linear-gradient(135deg, rgba(10, 37, 64, 0.95), rgba(10, 37, 64, 0.7)), 
                        url('https://images.unsplash.com/photo-1541427468627-a89a96e5ca1d?q=80&w=2070&auto=format&fit=crop') center/cover;
            color: white; 
            padding: 100px 0 120px 0; 
            text-align: center; 
            margin-bottom: -70px;
            position: relative;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0; height: 100px;
            background: linear-gradient(to top, var(--bg-color), transparent);
        }

        /* Premium Buttons */
        .btn-oncf { 
            background: linear-gradient(45deg, var(--accent-orange), #FF8C00); 
            color: white; 
            font-family: 'Outfit', sans-serif;
            font-weight: 600; 
            border-radius: 50px; 
            padding: 12px 35px; 
            border: none; 
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 20px rgba(255, 98, 0, 0.3);
        }
        .btn-oncf:hover { 
            background: linear-gradient(45deg, #FF8C00, var(--accent-orange)); 
            transform: translateY(-4px) scale(1.02); 
            color: white; 
            box-shadow: 0 15px 25px rgba(255, 98, 0, 0.4);
        }

        /* Elevating Cards */
        .card, .search-card, .ticket-container {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.4);
            border-radius: 20px;
            box-shadow: var(--shadow-soft);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        .trip-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        /* Modern Inputs */
        .form-select, .form-control {
            border-radius: 12px;
            padding: 14px 20px;
            border: 2px solid #E2E8F0;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
        }
        .form-select:focus, .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(10, 37, 64, 0.1);
        }

        /* Custom UI Utilites */
        .bg-oncf-blue { background-color: var(--primary-blue) !important; }
        .text-oncf-blue { color: var(--primary-blue) !important; }
        .text-orange { color: var(--accent-orange) !important; }
        .bg-orange { background-color: var(--accent-orange) !important; color: white; }
        
        main { position: relative; z-index: 10; padding-bottom: 60px; }

        /* Smooth alert entrance */
        .alert {
            animation: slideDown 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes slideDown { 0% { transform: translateY(-20px); opacity: 0; } 100% { transform: translateY(0); opacity: 1; } }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="{{ route('welcome') }}">
                <i class="fas fa-train me-2 text-warning"></i>ONCF <span style="font-weight: 300;">PREMIUM</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#oncfNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="oncfNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('voyage.form') }}"><i class="fas fa-search me-1"></i> Rechercher</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a class="nav-link position-relative btn btn-outline-light rounded-pill px-4" href="{{ route('cart.show') }}" style="color: white !important;">
                            <i class="fas fa-shopping-basket me-2"></i> Mon Panier
                            @if(session('cart') && count(session('cart')) > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white">
                                    {{ count(session('cart')) }}
                                </span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4" style="padding-top: 80px;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-4" style="background: rgba(209, 231, 221, 0.9); backdrop-filter: blur(10px);">
                <i class="fas fa-check-circle me-2 fs-5 align-middle"></i> <strong>Succès!</strong> {{ session('success') }}
                <button type="button" class="btn-close mt-1" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4" style="background: rgba(248, 215, 218, 0.9); backdrop-filter: blur(10px);">
                <i class="fas fa-exclamation-triangle me-2 fs-5 align-middle"></i> <strong>Erreur!</strong> {{ session('error') }}
                <button type="button" class="btn-close mt-1" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <main>
        @yield('content')
    </main>

    <footer class="text-center py-5 mt-5 border-top" style="background: var(--primary-blue); color: rgba(255,255,255,0.7);">
        <div class="container">
            <h4 class="text-white fw-bold mb-3"><i class="fas fa-train text-orange"></i> ONCF Booking</h4>
            <p class="mb-0">&copy; 2026 Système de gestion de réservation Premium.</p>
            <div class="mt-3">
                <a href="#" class="text-white me-3 fs-5"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-white me-3 fs-5"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>