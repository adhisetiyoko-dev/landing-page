<footer style="background-color: #003EFF; color: white; padding: 80px 20px; text-align: center; position: relative; z-index: 1; overflow: hidden;">
    <style>
        /* === GAYA UTAMA === */
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .footer-logo {
            width: 60px;
            margin-bottom: 15px;
        }

        .footer-title {
            font-weight: bold;
            font-size: 28px;
            margin: 10px 0;
            font-family: 'Arial', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-text {
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.6;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* === GAYA DAUN BERGOYANG === */
        .footer-daun {
            position: absolute;
            bottom: 0;
            z-index: 1;
            pointer-events: none;
            filter: brightness(1.3) saturate(1.8);
            opacity: 0.9;
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
        }

        .footer-daun-kiri {
            left: -200px;
            bottom: -100px;
            width: 380px;
            transform: rotate(25deg);
            animation: daunGoyangKiri 5s infinite;
        }

        .footer-daun-kanan {
            right: -150px;
            top: 0px;
            width: 280px;
            transform: rotate(-15deg);
            animation: daunGoyangKanan 6s infinite;
        }

        /* ANIMASI DAUN */
        @keyframes daunGoyangKiri {

            0%,
            100% {
                transform: rotate(25deg) translate(0, 0);
            }

            25% {
                transform: rotate(28deg) translate(10px, -8px);
            }

            50% {
                transform: rotate(22deg) translate(-8px, 5px);
            }

            75% {
                transform: rotate(27deg) translate(5px, -3px);
            }
        }

        @keyframes daunGoyangKanan {

            0%,
            100% {
                transform: rotate(-15deg) translate(0, 0);
            }

            25% {
                transform: rotate(-18deg) translate(-10px, -8px);
            }

            50% {
                transform: rotate(-12deg) translate(8px, 5px);
            }

            75% {
                transform: rotate(-17deg) translate(-5px, -3px);
            }
        }

        .footer-social {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }

        .footer-social a {
            color: white;
            font-size: 24px;
            transition: all 0.3s ease;
            padding: 8px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
        }

        .footer-social a:hover {
            transform: scale(1.2) translateY(-3px);
            background: rgba(164, 255, 0, 0.2);
            box-shadow: 0 5px 15px rgba(164, 255, 0, 0.3);
        }

        .warna {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: #A4FF00;
            z-index: 2;
            box-shadow: 0 2px 10px rgba(0, 255, 136, 0.3);
        }

        /* === RESPONSIVE TABLET (768px - 1024px) === */
        @media (max-width: 1024px) {
            footer {
                padding: 60px 20px !important;
            }

            .footer-daun-kiri {
                width: 320px;
                left: -120px;
                bottom: -80px;
            }

            .footer-daun-kanan {
                width: 250px;
                right: -80px;
                top: 20px;
            }

            .footer-title {
                font-size: 26px;
            }
        }

        /* === RESPONSIVE TABLET PORTRAIT (768px) === */
        @media (max-width: 768px) {
            footer {
                padding: 50px 15px !important;
            }

            .footer-container {
                padding: 0 15px;
            }

            .footer-daun-kiri {
                width: 260px;
                left: -80px;
                bottom: -60px;
                opacity: 0.7;
            }

            .footer-daun-kanan {
                width: 220px;
                right: -60px;
                top: 30px;
                opacity: 0.7;
            }

            .footer-logo {
                width: 55px;
                margin-bottom: 12px;
            }

            .footer-title {
                font-size: 24px;
                margin: 8px 0;
            }

            .footer-text {
                font-size: 15px;
                margin-bottom: 20px;
                padding: 0 10px;
            }

            .footer-social {
                gap: 12px;
                margin-top: 15px;
            }

            .footer-social a {
                width: 42px;
                height: 42px;
                font-size: 20px;
            }
        }

        /* === RESPONSIVE MOBILE LANDSCAPE (640px) === */
        @media (max-width: 640px) {
            footer {
                padding: 45px 15px !important;
            }

            .footer-daun-kiri {
                width: 220px;
                left: -60px;
                bottom: -50px;
            }

            .footer-daun-kanan {
                width: 180px;
                right: -50px;
                top: 40px;
            }
        }

        /* === RESPONSIVE MOBILE PORTRAIT (480px) === */
        @media (max-width: 480px) {
            footer {
                padding: 40px 10px !important;
            }

            .footer-container {
                padding: 0 10px;
            }

            .footer-daun-kiri {
                width: 180px;
                left: -40px;
                bottom: -40px;
                opacity: 0.6;
            }

            .footer-daun-kanan {
                width: 150px;
                right: -35px;
                top: 50px;
                opacity: 0.6;
            }

            .footer-logo {
                width: 50px;
                margin-bottom: 10px;
            }

            .footer-title {
                font-size: 22px;
                margin: 6px 0;
                letter-spacing: 0.5px;
            }

            .footer-text {
                font-size: 14px;
                margin-bottom: 18px;
                line-height: 1.5;
                padding: 0 5px;
            }

            .footer-social {
                gap: 10px;
                margin-top: 12px;
            }

            .footer-social a {
                width: 38px;
                height: 38px;
                font-size: 18px;
            }
        }

        /* === RESPONSIVE MOBILE SMALL (360px) === */
        @media (max-width: 360px) {
            footer {
                padding: 35px 8px !important;
            }

            .footer-daun-kiri {
                width: 150px;
                left: -30px;
                bottom: -30px;
                opacity: 0.5;
            }

            .footer-daun-kanan {
                width: 120px;
                right: -25px;
                top: 60px;
                opacity: 0.5;
            }

            .footer-logo {
                width: 45px;
            }

            .footer-title {
                font-size: 20px;
                margin: 5px 0;
            }

            .footer-text {
                font-size: 13px;
                margin-bottom: 15px;
            }

            .footer-social a {
                width: 36px;
                height: 36px;
                font-size: 16px;
            }
        }

        /* === RESPONSIVE UNTUK ORIENTASI LANDSCAPE MOBILE === */
        @media (max-height: 500px) and (orientation: landscape) {
            footer {
                padding: 30px 15px !important;
            }

            .footer-daun-kiri,
            .footer-daun-kanan {
                opacity: 0.4;
                transform: scale(0.8);
            }

            .footer-title {
                font-size: 20px;
            }

            .footer-text {
                font-size: 13px;
                margin-bottom: 12px;
            }
        }
    </style>

    <!-- Daun bergoyang -->
    <img src="<?= base_url('images/daun-kiri.png') ?>" alt="Daun Kiri" class="footer-daun footer-daun-kiri">
    <img src="<?= base_url('images/daun-kanan.png') ?>" alt="Daun Kanan" class="footer-daun footer-daun-kanan">

    <div class="warna"></div>
    <div class="footer-container">
        <img src="<?= base_url('images/logo-tigo.webp') ?>" alt="Logo TIGO" class="footer-logo">
        <div class="footer-title">TIGO</div>
        <p class="footer-text">Macam macam produk kami dari illustration, motion, sosmed, animation.</p>
        <div class="footer-social">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
    </div>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</footer>


<!-- Load FontAwesome -->
<script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>


<script>
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true
    });

    // Kru Scroll & Fokus
    function scrollKru(direction) {
        const container = document.getElementById('kru-scroll');
        const scrollAmount = 220;
        container.scrollLeft += direction === 'right' ? scrollAmount : -scrollAmount;
        setTimeout(updateActiveCard, 300);
    }

    function updateActiveCard() {
        const container = document.getElementById('kru-scroll');
        const cards = document.querySelectorAll('.kru-card');
        const containerCenter = container.scrollLeft + container.offsetWidth / 2;

        let closestCard = null;
        let minDiff = Infinity;

        cards.forEach(card => {
            const cardLeft = card.offsetLeft;
            const cardCenter = cardLeft + card.offsetWidth / 2;
            const diff = Math.abs(containerCenter - cardCenter);
            if (diff < minDiff) {
                minDiff = diff;
                closestCard = card;
            }
        });

        cards.forEach(c => c.classList.remove('active-kru'));
        if (closestCard) closestCard.classList.add('active-kru');
    }

    document.getElementById('kru-scroll').addEventListener('scroll', () => setTimeout(updateActiveCard, 100));
    document.addEventListener('DOMContentLoaded', updateActiveCard);

    // Hover effect
    document.querySelectorAll('.kru-card').forEach(card => {
        const img = card.querySelector('img');
        card.addEventListener('mouseenter', () => img.style.transform = 'scale(1.1)');
        card.addEventListener('mouseleave', () => img.style.transform = 'scale(1)');
    });
</script>
</body>

</html>