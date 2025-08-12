<style>
    /* RESET */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Montserrat', sans-serif;
        overflow-x: hidden;
    }

    /* HOME */
    #home {
        position: relative;
        background-color: #003DFF;
        color: white;
        padding: 60px 20px;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
    }

    .hero-title,
    .hero-subtitle,
    .btn {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity 1s ease, transform 1s ease;
    }

    .fade-in {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }

    .fade-out {
        opacity: 0 !important;
        transform: translateY(40px) !important;
    }

    .fade-in.hero-title {
        opacity: 1;
        transform: translateY(0);
        transition-delay: 0.2s;
        animation: goyangTeks 2.5s ease-in-out infinite;
    }

    .fade-in.hero-subtitle {
        opacity: 1;
        transform: translateY(0);
        transition-delay: 0.5s;
        animation: goyangTeks 3s ease-in-out infinite;
    }

    .btn.fade-in {
        opacity: 1;
        transform: translateY(0);
        transition-delay: 0.8s;
        animation: goyangTeks 3.5s ease-in-out infinite;
    }

    .hero-title {
        font-family: 'Climate Crisis', cursive;
        font-size: clamp(2rem, 8vw, 4.5rem);
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .hero-subtitle {
        font-size: clamp(14px, 3vw, 18px);
        max-width: 700px;
        margin: 0 auto 30px;
        padding: 0 10px;
    }

    .btn {
        font-weight: bold;
        padding: 8px 20px;
        font-size: 14px;
        border: 2px solid white;
        color: #003DFF;
        background-color: white;
        border-radius: 4px;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 0 0 transparent;
    }

    .btn:hover {
        background-color: #f1f1f1;
        transform: scale(1.05);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    /* DAUN */
    .daun-kiri,
    .daun-kanan {
        position: absolute;
        height: auto;
        opacity: 0;
        transition: opacity 1s ease, transform 1s ease;
        z-index: 0;
    }

    .daun-kiri {
        top: 0;
        left: -180px;
        width: 300px;
        transform: rotate(35deg) translateX(-200px);
    }

    .daun-kanan {
        bottom: 0;
        right: -180px;
        width: 350px;
        transform: translateX(200px);
    }

    .daun-show.daun-kiri {
        opacity: 1;
        transform: rotate(35deg) translateX(0);
        animation: goyangDaun 3s ease-in-out infinite;
    }

    .daun-show.daun-kanan {
        opacity: 1;
        transform: translateX(0);
        animation: goyangDaunKanan 3s ease-in-out infinite;
    }

    @media (max-width: 576px) {
        .daun-kiri {
            left: -120px;
            width: 200px;
        }

        .daun-kanan {
            right: -120px;
            width: 250px;
        }
    }

    @keyframes goyangTeks {

        0%,
        100% {
            transform: translateY(0);
        }

        25% {
            transform: translateY(-2px);
        }

        50% {
            transform: translateY(2px);
        }

        75% {
            transform: translateY(-1px);
        }
    }

    @keyframes goyangDaun {
        0% {
            transform: rotate(35deg) translateX(0) rotateZ(0deg);
        }

        25% {
            transform: rotate(35deg) translateX(0) rotateZ(2deg);
        }

        50% {
            transform: rotate(35deg) translateX(0) rotateZ(0deg);
        }

        75% {
            transform: rotate(35deg) translateX(0) rotateZ(-2deg);
        }

        100% {
            transform: rotate(35deg) translateX(0) rotateZ(0deg);
        }
    }

    @keyframes goyangDaunKanan {
        0% {
            transform: translateX(0) rotateZ(0deg);
        }

        25% {
            transform: translateX(0) rotateZ(2deg);
        }

        50% {
            transform: translateX(0) rotateZ(0deg);
        }

        75% {
            transform: translateX(0) rotateZ(-2deg);
        }

        100% {
            transform: translateX(0) rotateZ(0deg);
        }
    }

    /* CAROUSEL */
    #carouselBanner .carousel-item img {
        max-height: 300px;
        object-fit: cover;
    }

    @media (min-width: 768px) {
        #carouselBanner .carousel-item img {
            max-height: 400px;
        }
    }

    @media (min-width: 992px) {
        #carouselBanner .carousel-item img {
            max-height: 500px;
        }
    }

    /* LAYANAN */
    .layanan-section {
        background-color: #003EFF;
        color: white;
        padding: 40px 15px;
    }

    .layanan-title {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
    }

    .layanan-subtitle {
        text-align: center;
        font-size: 14px;
        margin-top: 10px;
    }

    .layanan-grid {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .card {
        background-color: white;
        color: #003EFF;
        padding: 15px;
        width: calc(50% - 20px);
        min-width: 150px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .thumbnail {
        height: 120px;
        border-radius: 10px;
        overflow: hidden;
        background-color: #ccc;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        border-radius: 10px;
    }

    @media (min-width: 768px) {
        .layanan-section {
            padding: 60px 20px;
        }

        .layanan-title {
            font-size: 36px;
        }

        .layanan-subtitle {
            font-size: 16px;
        }

        .card {
            width: calc(25% - 30px);
        }

        .thumbnail {
            height: 150px;
        }
    }

    @media (min-width: 992px) {
        .card {
            width: 250px;
        }

        .thumbnail {
            height: 180px;
        }
    }

    /* KRU SECTION */
    #kru {
        background-color: white;
        padding: 40px 0;
    }

    .wrapper {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .container-kru {
        height: auto;
        display: flex;
        flex-wrap: nowrap;
        justify-content: start;
        max-width: 1200px;
        margin: 0 auto;
        flex-direction: column;
        align-items: center;
        padding: 0 15px;
    }

    .card-kru {
        width: 100%;
        max-width: 400px;
        height: 80px;
        border-radius: 2rem;
        cursor: pointer;
        overflow: hidden;
        margin: 5px 0;
        display: flex;
        align-items: center;
        transition: all 0.6s cubic-bezier(0.25, 0.1, 0.25, 1);
        box-shadow: 0px 10px 30px -5px rgba(0, 0, 0, 0.8);
        background-size: cover;
        background-position: center;
        will-change: width, height;
    }

    .card-kru .row {
        color: white;
        display: flex;
        flex-wrap: nowrap;
        padding: 15px;
        width: 100%;
    }

    .card-kru .icon {
        background: rgba(34, 34, 51, 0.8);
        color: white;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 10px;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .card-kru .description {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        height: 0;
        width: 0;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.6s cubic-bezier(0.25, 0.1, 0.25, 1) 0.3s;
        will-change: opacity, transform;
    }

    .card-kru .description h4 {
        text-transform: uppercase;
        margin: 0;
        font-size: 18px;
    }

    .card-kru .description p {
        color: rgba(255, 255, 255, 0.9);
        margin: 8px 0 0;
        font-size: 14px;
    }

    input[name="slide"] {
        display: none;
    }

    input[name="slide"]:checked+.card-kru {
        width: 100%;
        height: 200px;
        max-width: 400px;
    }

    input[name="slide"]:checked+.card-kru .icon {
        background: rgba(34, 34, 51, 0.95);
    }

    input[name="slide"]:checked+.card-kru .description {
        width: 100%;
        height: auto;
        opacity: 1;
        transform: translateY(0);
    }

    @media (min-width: 768px) {
        #kru {
            padding: 60px 0;
        }

        .container-kru {
            height: 300px;
            flex-direction: row;
            justify-content: center;
            padding: 0;
        }

        .card-kru {
            width: 80px;
            height: 300px;
            margin: 0 5px;
            align-items: flex-end;
        }

        .card-kru .description {
            width: 520px;
        }

        input[name="slide"]:checked+.card-kru {
            width: 400px;
            height: 300px;
        }

        .card-kru .description h4 {
            font-size: 20px;
        }

        .card-kru .description p {
            font-size: 16px;
        }
    }

    @media (min-width: 992px) {
        .container-kru {
            height: 400px;
        }

        .card-kru {
            height: 400px;
            margin: 0 10px;
        }

        input[name="slide"]:checked+.card-kru {
            width: 600px;
            height: 400px;
        }
    }

    /* Untuk mobile */
    @media (max-width: 767px) {
        .card-kru {
            transition: all 0.5s cubic-bezier(0.25, 0.1, 0.25, 1);
        }

        input[name="slide"]:checked+.card-kru {
            transition: all 0.5s cubic-bezier(0.25, 0.1, 0.25, 1);
        }

        .card-kru .description {
            transition: all 0.5s cubic-bezier(0.25, 0.1, 0.25, 1) 0.2s;
        }
    }
</style>

<!-- HOME SECTION -->
<section id="home">
    <img src="images/daun-kiri.png" alt="Daun Kiri" class="daun-kiri">
    <img src="images/daun-kanan.png" alt="Daun Kanan" class="daun-kanan">

    <div class="container text-center content-wrapper">
        <h1 class="hero-title">HIDANGAN VISUAL <br> UNTUK KAMU</h1>
        <p class="hero-subtitle">
            "Bukan hanya sekedar Memasarkan, tapi bagaimana <strong>RASA</strong> itu bisa sampai ke hati
            <strong>SANG MAHA KONSUMEN</strong>"
        </p>
        <a href="#order" class="btn btn-light">ORDER NOW</a>
    </div>
</section>

<!-- IMAGE SECTION -->
<section id="carouselBanner" class="carousel slide" data-bs-ride="carousel" style="background-color: white;">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="images/foto-banner.jpg" class="d-block w-100" alt="Banner 1">
        </div>
        <div class="carousel-item">
            <img src="images/foto-banner-1.jpg" class="d-block w-100" alt="Banner 2">
        </div>
        <div class="carousel-item">
            <img src="images/foto-banner-2.jpg" class="d-block w-100" alt="Banner 3">
        </div>
        <div class="carousel-item">
            <img src="images/foto-banner-3.jpg" class="d-block w-100" alt="Banner 4">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanner" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselBanner" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</section>

<!-- LAYANAN SECTION -->
<section id="layanan" class="layanan-section">
    <div class="container">
        <h2 class="layanan-title">LAYANAN</h2>
        <p class="layanan-subtitle">Menyediakan berbagai kebutuhan desain grafis, animasi, dan konten visual lainnya</p>

        <div class="layanan-grid">
            <div class="card">
                <div class="thumbnail">
                    <img src="images/foto-banner-1.jpg" alt="Layanan Animasi">
                </div>
                <h4>ANIMASI</h4>
                <p>Konten bergerak yang menarik perhatian untuk brand kamu</p>
            </div>
            <div class="card">
                <div class="thumbnail">
                    <img src="images/foto-banner-2.jpg" alt="Layanan Desain Grafis">
                </div>
                <h4>DESAIN GRAFIS</h4>
                <p>Visual kreatif untuk media sosial dan branding</p>
            </div>
            <div class="card">
                <div class="thumbnail">
                    <img src="images/foto-banner-3.jpg" alt="Layanan Fotografi">
                </div>
                <h4>FOTOGRAFI</h4>
                <p>Momen berharga diabadikan dengan kualitas profesional</p>
            </div>
            <div class="card">
                <div class="thumbnail">
                    <img src="images/foto-banner.jpg" alt="Layanan Video">
                </div>
                <h4>VIDEO PRODUKSI</h4>
                <p>Konten video menarik untuk promosi bisnis Anda</p>
            </div>
        </div>
    </div>
</section>

<!-- KRU SECTION -->
<section id="kru">
    <div class="wrapper">
        <div class="container-kru">
            <input type="radio" name="slide" id="c1" checked>
            <label for="c1" class="card-kru" style="background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('images/foto-banner.jpg');">
                <div class="row">
                    <div class="icon">1</div>
                    <div class="description">
                        <h4>Kreativitas</h4>
                        <p>Setiap proyek kami mulai dengan ide-ide segar dan pendekatan kreatif</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c2">
            <label for="c2" class="card-kru" style="background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('images/foto-banner-1.jpg');">
                <div class="row">
                    <div class="icon">2</div>
                    <div class="description">
                        <h4>Teknologi</h4>
                        <p>Menggunakan peralatan dan software terbaru untuk hasil maksimal</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c3">
            <label for="c3" class="card-kru" style="background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('images/foto-banner-2.jpg');">
                <div class="row">
                    <div class="icon">3</div>
                    <div class="description">
                        <h4>Tim Profesional</h4>
                        <p>Dikerjakan oleh ahli di bidangnya masing-masing</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c4">
            <label for="c4" class="card-kru" style="background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('images/foto-banner-3.jpg');">
                <div class="row">
                    <div class="icon">4</div>
                    <div class="description">
                        <h4>Kepuasan Klien</h4>
                        <p>Prioritas utama kami adalah kepuasan Anda</p>
                    </div>
                </div>
            </label>
        </div>
    </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Animasi daun saat scroll
    window.addEventListener('scroll', () => {
        const daunKiri = document.querySelector('.daun-kiri');
        const daunKanan = document.querySelector('.daun-kanan');
        const scrollY = window.scrollY;

        if (scrollY > 150) {
            daunKiri.classList.remove('daun-show');
            daunKanan.classList.remove('daun-show');
        } else {
            daunKiri.classList.add('daun-show');
            daunKanan.classList.add('daun-show');
        }
    });

    // Tampilkan daun saat halaman dimuat
    window.addEventListener('DOMContentLoaded', () => {
        document.querySelector('.daun-kiri').classList.add('daun-show');
        document.querySelector('.daun-kanan').classList.add('daun-show');
    });

    // Observer untuk animasi konten
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            const elements = entry.target.querySelectorAll('.hero-title, .hero-subtitle, .btn');

            elements.forEach(el => {
                if (entry.isIntersecting) {
                    el.classList.add('fade-in');
                    el.classList.remove('fade-out');
                } else {
                    el.classList.add('fade-out');
                    el.classList.remove('fade-in');
                }
            });
        });
    }, {
        threshold: 0.3
    });

    observer.observe(document.querySelector('#home'));

    // Adjust daun position on resize
    window.addEventListener('resize', adjustDaunPosition);

    function adjustDaunPosition() {
        const daunKiri = document.querySelector('.daun-kiri');
        const daunKanan = document.querySelector('.daun-kanan');

        if (window.innerWidth < 576) {
            daunKiri.style.left = '-120px';
            daunKiri.style.width = '200px';
            daunKanan.style.right = '-120px';
            daunKanan.style.width = '250px';
        } else {
            daunKiri.style.left = '-180px';
            daunKiri.style.width = '300px';
            daunKanan.style.right = '-180px';
            daunKanan.style.width = '350px';
        }
    }

    // Initial adjustment
    adjustDaunPosition();

    document.querySelectorAll('input[name="slide"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const allCards = document.querySelectorAll('.card-kru');
            const selectedCard = this.nextElementSibling;

            // Animate closing other cards
            allCards.forEach(card => {
                if (card !== selectedCard && card.classList.contains('expanded')) {
                    card.style.transition = 'all 0.4s cubic-bezier(0.25, 0.1, 0.25, 1)';
                    card.classList.remove('expanded');

                    const desc = card.querySelector('.description');
                    desc.style.transition = 'all 0.3s cubic-bezier(0.25, 0.1, 0.25, 1)';
                }
            });

            // Animate opening selected card
            if (this.checked) {
                selectedCard.style.transition = 'all 0.6s cubic-bezier(0.25, 0.1, 0.25, 1)';
                selectedCard.classList.add('expanded');

                const desc = selectedCard.querySelector('.description');
                desc.style.transition = 'all 0.5s cubic-bezier(0.25, 0.1, 0.25, 1) 0.3s';
            }
        });
    });

    // Initialize first card as expanded
    document.querySelector('.card-kru').classList.add('expanded');
</script>