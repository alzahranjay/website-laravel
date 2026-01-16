<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Website Profil</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f3e8ff;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: transparent;
            padding: 24px 0;
        }

        .navbar-brand {
            font-weight: 500;
            color: #4c1d95 !important;
        }

        .nav-btn {
            border-radius: 14px;
            padding: 8px 20px;
            border: 1px solid #c4b5fd;
            color: #6d28d9;
            transition: 0.3s;
        }

        .nav-btn:hover {
            background: #ddd6fe;
            transform: scale(1.05);
        }

        /* Main Container */
        .main-container {
            margin-top: 40px;
        }

        /* Hero Card */
        .hero-card {
            background: #ffffff;
            border-radius: 28px;
            padding: 50px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 40px;
            position: relative;
            overflow: hidden;

        .hero-text h1 {
    color: #3b0764;
    letter-spacing: 0.5px;
}


        }

        /* Decorative circle */
        .hero-bg {
            position: absolute;
            width: 260px;
            height: 260px;
            background: #ede9fe;
            border-radius: 50%;
            right: -90px;
            top: 40px;
            z-index: 0;
        }

        /* Profile image */
        .profile-img {
    border: 6px solid #ede9fe;
    width: 260px;
    height: 260px;      /* wajib */
    object-fit: cover; /* biar ga gepeng */
    border-radius: 50%;
    position: relative;
    z-index: 1;
}


        /* Footer */
        footer {
            margin-top: 60px;
            padding: 20px 0;
            color: #6b7280;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-card {
                flex-direction: column-reverse;
                text-align: center;
                padding: 30px;
            }

            .profile-img {
                width: 200px;
            }

            .hero-bg {
                display: none;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="navbar-brand">
            Profil Website
        </span>

        <a href="{{ route('skills.index') }}" class="nav-btn text-decoration-none">
            Data Skill
        </a>
    </div>
</nav>

<!-- Content -->
<div class="container main-container">
    @yield('content')
</div>

<!-- Footer -->
<footer class="text-center">
    © {{ date('Y') }} | Alzahra Cahya SDP – Computer Sciense Djuanda University 
</footer>

</body>
</html>
