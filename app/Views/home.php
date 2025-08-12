<!-- HOME SECTION -->
<section id="home">
    <img src="<?= base_url('images/daun-kiri.png') ?>" alt="Daun Kiri" class="daun-kiri">
    <img src="<?= base_url('images/daun-kanan.png') ?>" alt="Daun Kanan" class="daun-kanan">

    <div class="container text-center content-wrapper">
        <h1 class="hero-title">HIDANGAN VISUAL <br> UNTUK KAMU</h1>
        <p class="hero-subtitle">
            "Bukan hanya sekedar Memasarkan, tapi bagaimana <strong>RASA</strong> itu bisa sampai ke hati
            <strong>SANG MAHA KONSUMEN</strong>"
        </p>
        <a href="#order" class="btn btn-light">ORDER NOW</a>
    </div>
</section>

<style>
    /* HOME SECTION */
    #home {
        position: relative;
        background-color: #003DFF;
        color: white;
        padding: 100px 20px;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
    }

    footer {
        position: relative;
        overflow: hidden;
    }

    footer .daun-kiri,
    footer .daun-kanan {
        display: none !important;
    }

    /* ANIMASI KONTEN */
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
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        margin-bottom: 20px;
    }

    .hero-subtitle {
        font-size: 18px;
        max-width: 700px;
        margin: 0 auto 30px;
    }

    .btn {
        font-weight: bold;
        padding: 10px 25px;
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

    /* DAUN - PERBAIKAN CSS */
    .daun-kiri,
    .daun-kanan {
        position: absolute !important;
        z-index: 100 !important;
        opacity: 1 !important;
        pointer-events: none;
        transition: all 1s ease;
    }

    .daun-kiri {
        top: 40px !important;
        left: -230px !important;
        width: 400px !important;
        height: auto !important;
        transform: rotate(35deg);
        animation: goyangDaun 4s ease-in-out infinite;
    }

    .daun-kanan {
        top: 30% !important;
        right: -280px !important;
        width: 500px !important;
        height: auto !important;
        transform: rotate(-15deg) translateY(200px);
        animation: goyangDaunKanan 4s ease-in-out infinite;
    }

    /* ANIMASI DAUN */
    @keyframes goyangDaun {

        0%,
        100% {
            transform: rotate(35deg) translateX(0) translateY(0);
        }

        25% {
            transform: rotate(37deg) translateX(3px) translateY(-2px);
        }

        50% {
            transform: rotate(33deg) translateX(-2px) translateY(3px);
        }

        75% {
            transform: rotate(36deg) translateX(2px) translateY(-1px);
        }
    }

    @keyframes goyangDaunKanan {

        0%,
        100% {
            transform: rotate(-15deg) translateX(0) translateY(0);
        }

        25% {
            transform: rotate(-13deg) translateX(-3px) translateY(2px);
        }

        50% {
            transform: rotate(-17deg) translateX(2px) translateY(-3px);
        }

        75% {
            transform: rotate(-14deg) translateX(-2px) translateY(1px);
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

    /* RESPONSIVE DAUN */
    @media (max-width: 768px) {
        .daun-kiri {
            top: 20px !important;
            left: 20px !important;
            width: 180px !important;
        }

        .daun-kanan {
            bottom: 20px !important;
            right: 20px !important;
            width: 200px !important;
        }

        .hero-title {
            font-size: 32px;
        }

        .hero-subtitle {
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        .daun-kiri {
            width: 120px !important;
            top: 10px !important;
            left: 10px !important;
        }

        .daun-kanan {
            width: 140px !important;
            bottom: 10px !important;
            right: 10px !important;
        }
    }
</style>

<script>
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

    // Pastikan daun selalu tampil
    document.addEventListener('DOMContentLoaded', function() {
        const daunKiri = document.querySelector('.daun-kiri');
        const daunKanan = document.querySelector('.daun-kanan');

        if (daunKiri && daunKanan) {
            // Pastikan daun tampil
            daunKiri.style.display = 'block';
            daunKanan.style.display = 'block';
            daunKiri.style.opacity = '1';
            daunKanan.style.opacity = '1';

            console.log('Daun berhasil dimuat!');
        } else {
            console.warn('Elemen daun tidak ditemukan!');
        }
    });
</script>

<!-- IMAGE SECTION -->
<section id="carouselBanner" class="carousel slide" data-bs-ride="carousel" style="background-color: white;">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="images/foto-banner.webp" class="d-block w-100" alt="Banner 1" style="max-height: 500px; object-fit: cover;">
        </div>
        <div class="carousel-item">
            <img src="images/foto-banner-1.webp" class="d-block w-100" alt="Banner 2" style="max-height: 500px; object-fit: cover;">
        </div>
        <div class="carousel-item">
            <img src="images/foto-banner-2.webp" class="d-block w-100" alt="Banner 3" style="max-height: 500px; object-fit: cover;">
        </div>
        <div class="carousel-item">
            <img src="images/foto-banner-3.webp" class="d-block w-100" alt="Banner 3" style="max-height: 500px; object-fit: cover;">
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


<style>
    /* LAYANAN SECTION */
    .layanan-section {
        background-color: #003EFF;
        color: white;
        padding: 60px 20px;
        overflow: hidden;
    }

    .layanan-title {
        text-align: center;
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .layanan-subtitle {
        text-align: center;
        font-size: 16px;
        margin-top: 10px;
        margin-bottom: 40px;
    }

    /* Container Wrapper */
    .layanan-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        overflow: hidden;
        position: relative;
    }

    /* Swipe Container */
    .layanan-container {
        display: flex;
        gap: 30px;
        padding: 20px 0;
        transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        cursor: grab;
        user-select: none;
        touch-action: pan-y;
    }

    .layanan-container:active {
        cursor: grabbing;
    }

    .card {
        background-color: white;
        color: #333;
        padding: 40px 20px;
        min-width: 300px;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        flex-shrink: 0;
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #003EFF, #0066FF, #003EFF);
        background-size: 200% 100%;
        animation: shimmer 2s linear infinite;
    }

    @keyframes shimmer {
        0% {
            background-position: -200% 0;
        }

        100% {
            background-position: 200% 0;
        }
    }

    .card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 61, 255, 0.3);
    }

    /* Icon Styling - DIPERBESAR DAN BIRU */
    .card-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #003EFF, #0066FF);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 50px;
        color: white;
        box-shadow: 0 8px 25px rgba(0, 61, 255, 0.4);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .card-icon::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transform: rotate(45deg);
        transition: all 0.6s ease;
        opacity: 0;
    }

    .card:hover .card-icon::before {
        opacity: 1;
        transform: rotate(45deg) translate(100%, 100%);
    }

    .card:hover .card-icon {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 12px 35px rgba(0, 61, 255, 0.6);
    }

    .card h4 {
        font-size: 26px;
        font-weight: bold;
        margin: 25px 0 15px;
        text-transform: uppercase;
        color: #003EFF;
        letter-spacing: 1px;
    }

    .card p {
        font-size: 15px;
        line-height: 1.7;
        color: #666;
        max-width: 250px;
        margin: 0 auto;
    }

    /* Swipe Indicator */
    .swipe-indicator {
        text-align: center;
        margin-top: 20px;
        color: rgba(255, 255, 255, 0.7);
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .swipe-indicator i {
        animation: swipeHint 2s ease-in-out infinite;
    }

    @keyframes swipeHint {

        0%,
        100% {
            transform: translateX(0);
        }

        50% {
            transform: translateX(10px);
        }
    }

    /* Progress Dots */
    .progress-dots {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 25px;
    }

    .dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
    }

    .dot.active {
        background: white;
        transform: scale(1.2);
    }

    .dot::before {
        content: '';
        position: absolute;
        top: -3px;
        left: -3px;
        right: -3px;
        bottom: -3px;
        border: 2px solid transparent;
        border-radius: 50%;
        transition: border-color 0.3s ease;
    }

    .dot.active::before {
        border-color: rgba(255, 255, 255, 0.5);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .card {
            min-width: 280px;
            padding: 35px 15px;
        }

        .layanan-container {
            gap: 20px;
            padding: 15px 0;
        }

        .card-icon {
            width: 100px;
            height: 100px;
            font-size: 42px;
        }

        .card h4 {
            font-size: 22px;
        }

        .card p {
            font-size: 14px;
        }

        .layanan-title {
            font-size: 28px;
        }

        .layanan-subtitle {
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .card {
            min-width: 260px;
            padding: 30px 10px;
        }

        .card-icon {
            width: 90px;
            height: 90px;
            font-size: 38px;
        }

        .layanan-container {
            gap: 15px;
        }
    }

    /* Loading State */
    .loading-state {
        display: none;
        text-align: center;
        padding: 40px;
        color: rgba(255, 255, 255, 0.7);
    }

    .loading-state i {
        font-size: 24px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }
</style>

<!-- LAYANAN SECTION -->
<section id="layanan" class="layanan-section">
    <div class="container">
        <h2 class="layanan-title">LAYANAN</h2>
        <p class="layanan-subtitle">Menyediakan berbagai kebutuhan desain grafis, animasi, dan konten visual lainnya</p>

        <div class="layanan-wrapper">
            <div class="layanan-container" id="layananContainer">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <h4>SOSMED ACTIVATION</h4>
                    <p>Aktivasi sosmed di platform: Instagram & Tiktok. Merencanakan, menakonsep visual, posting, admin, & laporan bulanan.</p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <h4>ANIMESYEN</h4>
                    <p>Segala kebutuhan Animasi: Motion Graphics, Animasi Logo, Animasi hook video, Music Video Animation, etc.</p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-video"></i>
                    </div>
                    <h4>PRODUCTIONS!</h4>
                    <p>Fotografi, Produksi Video, (Tiktok video, Instagram reels, etc.) Untuk komersil maupun pribadi.</p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h4>BRANDING/GRAPHIC</h4>
                    <p>Branding, Visual Identity, Desain Poster, Desain Packaging, Graphic design etc.</p>
                </div>

                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-paint-brush"></i>
                    </div>
                    <h4>ILUSTRESYEN</h4>
                    <p>Segala kebutuhan ilustrasi: Ilustrasi baju, Buku, Album Cover, Desain Maskot, etc.</p>
                </div>
            </div>

            <div class="swipe-indicator">
                <i class="fas fa-hand-point-right"></i>
                <span>Geser untuk melihat layanan lainnya</span>
            </div>

            <div class="progress-dots" id="progressDots">
                <!-- Dots akan di-generate otomatis -->
            </div>
        </div>

        <div class="loading-state" id="loadingState">
            <i class="fas fa-spinner"></i>
            <p>Memuat layanan...</p>
        </div>
    </div>
</section>

<script>
    class LayananSwiper {
        constructor() {
            this.container = document.getElementById('layananContainer');
            this.cards = document.querySelectorAll('.card');
            this.dotsContainer = document.getElementById('progressDots');
            this.totalCards = this.cards.length;
            this.currentIndex = 0;
            this.isDragging = false;
            this.startX = 0;
            this.currentTranslate = 0;
            this.prevTranslate = 0;
            this.animationId = 0;
            this.isAnimating = false;

            this.init();
        }

        init() {
            this.generateDots();
            this.setupEventListeners();
            this.updateVisibility();
            this.updateDots();

            // Smooth initialization
            setTimeout(() => {
                this.container.style.opacity = '1';
            }, 100);
        }

        generateDots() {
            const visibleCards = this.getVisibleCards();
            const totalDots = Math.ceil(this.totalCards / visibleCards);

            this.dotsContainer.innerHTML = '';
            for (let i = 0; i < totalDots; i++) {
                const dot = document.createElement('div');
                dot.className = 'dot';
                dot.addEventListener('click', () => this.goToSlide(i));
                this.dotsContainer.appendChild(dot);
            }
        }

        getVisibleCards() {
            if (window.innerWidth <= 480) return 1;
            if (window.innerWidth <= 768) return 1;
            if (window.innerWidth <= 1024) return 2;
            return 3;
        }

        getCardWidth() {
            const containerWidth = this.container.parentElement.offsetWidth;
            const gap = 30;
            const visibleCards = this.getVisibleCards();
            return (containerWidth / visibleCards) - gap + (gap / visibleCards);
        }

        setupEventListeners() {
            // Touch Events
            this.container.addEventListener('touchstart', this.touchStart.bind(this), {
                passive: false
            });
            this.container.addEventListener('touchmove', this.touchMove.bind(this), {
                passive: false
            });
            this.container.addEventListener('touchend', this.touchEnd.bind(this), {
                passive: true
            });

            // Mouse Events (untuk desktop)
            this.container.addEventListener('mousedown', this.mouseDown.bind(this));
            this.container.addEventListener('mousemove', this.mouseMove.bind(this));
            this.container.addEventListener('mouseup', this.mouseUp.bind(this));
            this.container.addEventListener('mouseleave', this.mouseUp.bind(this));

            // Prevent context menu on long press
            this.container.addEventListener('contextmenu', (e) => e.preventDefault());

            // Resize handler
            window.addEventListener('resize', this.debounce(this.handleResize.bind(this), 250));

            // Prevent image dragging
            this.cards.forEach(card => {
                card.addEventListener('dragstart', (e) => e.preventDefault());
            });
        }

        touchStart(e) {
            this.startDrag(e.touches[0].clientX);
        }

        touchMove(e) {
            if (!this.isDragging) return;
            e.preventDefault();
            this.drag(e.touches[0].clientX);
        }

        touchEnd() {
            this.endDrag();
        }

        mouseDown(e) {
            e.preventDefault();
            this.startDrag(e.clientX);
            this.container.style.cursor = 'grabbing';
        }

        mouseMove(e) {
            if (!this.isDragging) return;
            e.preventDefault();
            this.drag(e.clientX);
        }

        mouseUp() {
            this.endDrag();
            this.container.style.cursor = 'grab';
        }

        startDrag(clientX) {
            if (this.isAnimating) return;

            this.isDragging = true;
            this.startX = clientX;
            this.container.style.transition = 'none';

            // Stop any ongoing animation
            if (this.animationId) {
                cancelAnimationFrame(this.animationId);
            }
        }

        drag(clientX) {
            if (!this.isDragging) return;

            const deltaX = clientX - this.startX;
            this.currentTranslate = this.prevTranslate + deltaX;

            // Add resistance at boundaries
            const maxTranslate = 50;
            const minTranslate = -((this.totalCards - this.getVisibleCards()) * this.getCardWidth()) - 50;

            if (this.currentTranslate > maxTranslate) {
                this.currentTranslate = maxTranslate - (this.currentTranslate - maxTranslate) * 0.3;
            } else if (this.currentTranslate < minTranslate) {
                this.currentTranslate = minTranslate - (this.currentTranslate - minTranslate) * 0.3;
            }

            this.updateTransform();
        }

        endDrag() {
            if (!this.isDragging) return;

            this.isDragging = false;
            this.container.style.transition = 'transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94)';

            const cardWidth = this.getCardWidth();
            const threshold = cardWidth * 0.2;
            const deltaX = this.currentTranslate - this.prevTranslate;

            if (Math.abs(deltaX) > threshold) {
                if (deltaX > 0 && this.currentIndex > 0) {
                    this.currentIndex--;
                } else if (deltaX < 0 && this.currentIndex < this.totalCards - this.getVisibleCards()) {
                    this.currentIndex++;
                }
            }

            this.snapToPosition();
        }

        snapToPosition() {
            const cardWidth = this.getCardWidth();
            const targetTranslate = -this.currentIndex * cardWidth;

            this.currentTranslate = targetTranslate;
            this.prevTranslate = targetTranslate;

            this.updateTransform();
            this.updateDots();
            this.updateVisibility();
        }

        updateTransform() {
            this.container.style.transform = `translateX(${this.currentTranslate}px)`;
        }

        updateDots() {
            const visibleCards = this.getVisibleCards();
            const activeDot = Math.floor(this.currentIndex / visibleCards);

            document.querySelectorAll('.dot').forEach((dot, index) => {
                dot.classList.toggle('active', index === activeDot);
            });
        }

        updateVisibility() {
            this.cards.forEach((card, index) => {
                const isVisible = index >= this.currentIndex &&
                    index < this.currentIndex + this.getVisibleCards();
                card.style.opacity = isVisible ? '1' : '0.7';
            });
        }

        goToSlide(slideIndex) {
            if (this.isDragging || this.isAnimating) return;

            const visibleCards = this.getVisibleCards();
            const maxIndex = Math.max(0, this.totalCards - visibleCards);

            this.currentIndex = Math.min(slideIndex * visibleCards, maxIndex);
            this.snapToPosition();
        }

        handleResize() {
            this.generateDots();
            this.snapToPosition();
        }

        debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }
    }

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', () => {
        new LayananSwiper();
    });

    // Fallback initialization
    if (document.readyState !== 'loading') {
        new LayananSwiper();
    }
</script>

<!-- KRU SECTION -->
<section id="kru">
    <div class="wrapper">
        <div class="container-kru">
            <input type="radio" name="slide" id="c1" checked>
            <label for="c1" class="card-kru" style="background-image: url('images/foto-banner.webp');">
                <div class="row">
                    <div class="icon">1</div>
                    <div class="description">
                        <h4>Winter</h4>
                        <p>Winter has so much to offer - creative activities</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c2">
            <label for="c2" class="card-kru" style="background-image: url('images/foto-banner-1.webp');">
                <div class="row">
                    <div class="icon">2</div>
                    <div class="description">
                        <h4>Digital Technology</h4>
                        <p>Gets better every day - stay tuned</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c3">
            <label for="c3" class="card-kru" style="background-image: url('images/foto-banner-2.webp');">
                <div class="row">
                    <div class="icon">3</div>
                    <div class="description">
                        <h4>Globalization</h4>
                        <p>Help people all over the world</p>
                    </div>
                </div>
            </label>

            <input type="radio" name="slide" id="c4">
            <label for="c4" class="card-kru" style="background-image: url('images/foto-banner-3.webp');">
                <div class="row">
                    <div class="icon">4</div>
                    <div class="description">
                        <h4>New technologies</h4>
                        <p>Space engineering becomes more and more advanced</p>
                    </div>
                </div>
            </label>
        </div>
    </div>

    <!-- Detail Button Container (placed below the slider) -->
    <div class="detail-button-container">
        <a href="/about" class="detail-button">View Details</a>
    </div>
</section>

<style>
    /* KRU SECTION */
    #kru {
        background-color: white;
        padding: 60px 0;
        position: relative;
    }

    .wrapper {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .container-kru {
        height: 400px;
        display: flex;
        flex-wrap: nowrap;
        justify-content: start;
        max-width: 1200px;
        margin: 0 auto;
    }

    .card-kru {
        width: 80px;
        border-radius: 1rem;
        cursor: pointer;
        overflow: hidden;
        margin: 0 10px;
        display: flex;
        align-items: flex-end;
        transition: .6s cubic-bezier(.28, -0.03, 0, .99);
        box-shadow: 0px 10px 30px -5px rgba(0, 0, 0, 0.8);
        background-size: cover;
        background-position: center;
    }

    .card-kru .row {
        color: white;
        display: flex;
        flex-wrap: nowrap;
        padding: 15px;
    }

    .card-kru .icon {
        background: #223;
        color: white;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 10px;
    }

    .card-kru .description {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        height: 80px;
        width: 520px;
        opacity: 0;
        transform: translateY(30px);
        transition: all .3s ease .3s;
    }

    .card-kru .description h4 {
        text-transform: uppercase;
        margin: 0;
    }

    .card-kru .description p {
        color: #b0b0ba;
        margin: 5px 0 0;
    }

    /* Detail Button Styles */
    .detail-button-container {
        text-align: center;
        margin-top: 40px;
        padding: 0 20px;
    }

    .detail-button {
        display: inline-block;
        padding: 12px 32px;
        background-color: #223;
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border: 2px solid #223;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .detail-button:hover {
        background-color: transparent;
        color: #223;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    /* Card Slider Functionality */
    input[name="slide"] {
        display: none;
    }

    input[name="slide"]:checked+.card-kru {
        width: 600px;
    }

    input[name="slide"]:checked+.card-kru .description {
        opacity: 1;
        transform: translateY(0);
    }

    /* Card Background Images */
    .card-kru[for="c1"] {
        background-image: url('images/foto-banner.webp');
    }

    .card-kru[for="c2"] {
        background-image: url('images/foto-banner-1.webp');
    }

    .card-kru[for="c3"] {
        background-image: url('images/foto-banner-2.webp');
    }

    .card-kru[for="c4"] {
        background-image: url('images/foto-banner-3.webp');
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
        .container-kru {
            height: auto;
            flex-direction: column;
            align-items: center;
        }

        .card-kru {
            width: 100%;
            max-width: 400px;
            margin: 10px 0;
        }

        .card-kru .description {
            width: 100%;
        }

        input[name="slide"]:checked+.card-kru {
            width: 100%;
            max-width: 400px;
        }

        .detail-button-container {
            margin-top: 30px;
        }

        .detail-button {
            padding: 10px 25px;
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        #kru {
            padding: 40px 0;
        }

        .detail-button {
            padding: 8px 20px;
            font-size: 13px;
        }
    }
</style>