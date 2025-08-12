<?php
// Function untuk mengecek apakah menu aktif
function isActiveMenu($page)
{
    $current_uri = uri_string();
    $segments = explode('/', trim($current_uri, '/'));
    $current_page = !empty($segments[0]) ? $segments[0] : 'home';

    // Handle homepage
    if ($page === 'home' && ($current_page === 'home' || $current_page === '')) {
        return 'active';
    }

    // Handle other pages
    return ($page === $current_page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TIGO - HIDANGAN VISUAL UNTUK KAMU</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Climate+Crisis&family=Lexend+Deca:wght@300;400;500;600;700;900&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #003DFF;
            --primary-dark: #003DFF;
            --accent: #A4FF00;
            --text-light: #ffffff;
            --text-dark: #333333;
            --bg-light: #f8f9fa;
        }

        body {
            background-color: #003DFF;
            font-family: 'Lexend Deca', sans-serif;
            color: var(--text-light);
            overflow-x: hidden;
        }

        /* Navbar */
        /* .navbar {
            background-color: transparent;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        } */

        /* Navbar - Perbaikan untuk efek scroll */
        .navbar {
            background-color: transparent;
            backdrop-filter: blur(0px);
            border-bottom: 1px solid rgba(255, 255, 255, 0);
            transition: all 0.4s ease;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
        }

        /* Navbar saat di-scroll */
        .navbar.scrolled {
            background-color: rgba(33, 33, 33, 0.3);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
        }

        .navbar-brand,
        .nav-link {
            color: white !important;
            font-weight: 600;
            transition: color 0.3s;
        }

        /* CSS untuk menu aktif */
        .navbar-nav .nav-link.active {
            color: #A4FF00 !important;
            font-weight: bold;
            position: relative;
        }

        /* Tambahkan underline untuk menu aktif */
        .navbar-nav .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 2px;
            background-color: #A4FF00;
            border-radius: 1px;
        }

        /* Efek hover untuk menu non-aktif */
        .navbar-nav .nav-link:not(.active):hover {
            color: #A4FF00 !important;
            transition: color 0.3s ease;
        }

        /* Button Order */
        .btn-order {
            background-color: white;
            color: var(--text-dark);
            font-weight: bold;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            z-index: 999;
            position: relative;
        }

        .btn-order:hover {
            background-color: var(--accent);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            padding: 120px 0 80px;
            text-align: center;
            position: relative;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 4.5rem);
            font-weight: 900;
            font-family: 'Climate Crisis', sans-serif;
            line-height: 1.1;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .hero h1 .green {
            color: var(--accent);
        }

        .hero h1 .white {
            color: white;
        }

        .hero p {
            font-size: 1.2rem;
            font-weight: 400;
            margin-top: 20px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
        }

        .btn-started {
            margin-top: 30px;
            padding: 12px 32px;
            border: 2px solid white;
            color: white;
            background: transparent;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-started:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }

        /* Section */
        .section {
            padding: 80px 0;
        }

        .section h2 {
            font-weight: 800;
            font-size: 2.2rem;
            margin-bottom: 50px;
            color: white;
        }

        /* Timeline */
        .timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 4px;
            background: var(--accent);
            top: 0;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .timeline-item {
            position: relative;
            width: 45%;
            padding: 20px;
            margin-bottom: 40px;
        }

        .timeline-item:nth-child(odd) {
            left: 0;
        }

        .timeline-item:nth-child(even) {
            left: 55%;
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: var(--accent);
            border-radius: 50%;
            top: 20px;
            z-index: 1;
        }

        .timeline-item:nth-child(odd)::after {
            right: -10px;
        }

        .timeline-item:nth-child(even)::after {
            left: -10px;
        }

        /* Workflow */
        .workflow-step {
            padding: 20px;
            border-radius: 10px;
            background: #f1f1f1;
            transition: all 0.3s;
        }

        .workflow-step:hover {
            background: var(--primary);
            color: white;
        }

        .workflow-step:hover h6,
        .workflow-step:hover p {
            color: white;
        }

        /* Kru Section */
        #kru-scroll {
            display: flex;
            gap: 30px;
            justify-content: center;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            padding: 10px 0;
            scroll-snap-type: x mandatory;
        }

        #kru-scroll::-webkit-scrollbar {
            display: none;
        }

        .kru-card {
            scroll-snap-align: center;
            width: 180px;
            text-align: center;
            flex-shrink: 0;
            transition: all 0.4s ease;
            opacity: 0.6;
            transform: scale(0.9);
        }

        .kru-card.active-kru {
            transform: scale(1.15);
            opacity: 1;
            box-shadow: 0 0 20px rgba(164, 255, 0, 0.4);
            border: 2px solid var(--accent);
            border-radius: 12px;
        }

        .kru-card img {
            border-radius: 12px;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .kru-card:hover img {
            transform: scale(1.1);
        }

        .kru-card h6 {
            margin-top: 10px;
            color: white;
        }

        .kru-card small {
            color: #ccc;
        }

        /* Footer */
        .footer {
            background-color: var(--primary-dark);
            color: white;
            padding: 40px 0;
            text-align: center;
            margin-top: 80px;
        }

        .footer p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .timeline-item {
                width: 90%;
                left: 5%;
            }

            .timeline-item:nth-child(even) {
                left: 5%;
            }

            .navbar-nav .nav-link.active::after {
                bottom: 2px;
                width: 20px;
                left: 15px;
                transform: none;
            }
        }

        .nav-logo {
            width: 30px;
            height: auto;
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav id="navbar" class="navbar navbar-expand-lg navbar-dark shadow-sm">
        <div class="container px-3">
            <img src="<?= base_url('images/logo-tigo.webp') ?>" alt="Logo" class="nav-logo">
            <a class="navbar-brand fw-bold fs-4" href="<?= base_url('/') ?>">TIGO</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navMenu">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= isActiveMenu('home') ?>" href="<?= base_url('/') ?>">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActiveMenu('layanan') ?>" href="<?= base_url('/layanan') ?>">LAYANAN</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActiveMenu('workflow') ?>" href="<?= base_url('/workflow') ?>">WORKFLOW</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActiveMenu('about') ?>" href="<?= base_url('/about') ?>">ABOUT ME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= isActiveMenu('contact') ?>" href="<?= base_url('/contact') ?>">CONTACT</a>
                    </li>
                </ul>
            </div>
            <a href="#" class="btn btn-order">ORDER NOW</a>
        </div>
    </nav>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            const scrollPosition = window.scrollY;

            if (scrollPosition > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>