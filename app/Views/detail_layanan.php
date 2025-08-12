<style>
    .product-container {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .product-image {
        width: 300px;
        height: auto;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .product-details {
        flex: 1;
    }

    .product-title {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .product-subheading {
        font-size: 1.2rem;
        color: #6c757d;
        margin-bottom: 10px;
    }

    .product-description {
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        margin-bottom: 10px;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }

    .teks{
        color: #000;
    }
</style>


<section style="background-color: white; padding: 40px 0; min-height: 100vh;">
    <div class="container py-5">
        <h2 class="text-center mb-5 teks">Detail Layanan: <strong><?= ''; ?></strong></h2>

        <div class="product-container">
            <!-- Gambar Produk -->
            <div class="product-image">
                <img src="<?= base_url('images/product.jpg') ?>" alt="Deskripsi produk" class="img-fluid rounded">
                <div class="studio-badge">
                    <img src="<?= base_url('assets/images/studio-logo.png') ?>" alt="Studio Logo" style="width: 30px; height: 30px;">
                    <span class="teks">STUDIO<br>Photoshoot</span>
                </div>
            </div>

            <!-- Informasi Layanan -->
            <div class="product-details">
                <h2 class="product-title"><?= ''; ?></h2>
                <p class="product-subheading teks">Subheading</p>
                <p class="product-description teks">
                    Body text for describing what this product is and why this product is simply a must-buy.
                </p>
                <button type="button" class="btn btn-primary w-100">ORDER NOW</button>
                <button type="button" class="btn btn-success w-100">RATE CARD</button>
            </div>
        </div>

        <!-- Kembali ke daftar layanan -->
        <div class="mt-5 text-center">
            <a href="<?= base_url('layanan') ?>" class="btn btn-secondary">&larr; Kembali ke Daftar Layanan</a>
        </div>
    </div>
</section>

<style>
    .search-bar {
        margin: 20px auto;
        max-width: 600px;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin: 20px auto;
        max-width: 1200px;
    }

    .category-card {
        background-color: #e9ecef;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        height: 200px;
        /* Adjust as needed */
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .category-title {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .category-description {
        font-size: 14px;
        color: #6c757d;
    }

    .nav-menu {
        margin-top: 20px;
        display: flex;
        justify-content: space-around;
        list-style: none;
        padding: 50px;
    }

    .nav-menu li {
        font-size: 16px;
        font-weight: 500;
        color: #000;
        text-transform: capitalize;
        cursor: pointer;
        transition: color 0.3s;
    }

    .nav-menu li.active {
        color: #A4FF00;
        font-weight: bold;
    }
</style>

<section style="background-color: white; padding: 40px 0; min-height: 100vh;">

    <!-- Category Grid -->
    <div class="container category-grid" id="categoryGrid">
        <a href="<?= base_url('detail_layanan/sosmed') ?>" class="category-link">
            <div class="category-card" data-category="sosmed">
                <h3 class="category-title">Sosmed Activation</h3>
                <p class="category-description">Macam macam produk kami dari illustration, motion, sosmed, animation.</p>
            </div>
        </a>

        <a href="<?= base_url('detail_layanan/photography') ?>" class="category-link">
            <div class="category-card" data-category="photography">
                <h3 class="category-title">Photography</h3>
                <p class="category-description">Macam macam produk kami dari illustration, motion, sosmed, animation.</p>
            </div>
        </a>

        <a href="<?= base_url('detail_layanan/animesyen') ?>" class="category-link">
            <div class="category-card" data-category="animesyen">
                <h3 class="category-title">Animesyen</h3>
                <p class="category-description">Macam macam produk kami dari illustration, motion, sosmed, animation.</p>
            </div>
        </a>

        <a href="<?= base_url('detail_layanan/illustresyen') ?>" class="category-link">
            <div class="category-card" data-category="illustresyen">
                <h3 class="category-title">Illustresyen</h3>
                <p class="category-description">Macam macam produk kami dari illustration, motion, sosmed, animation.</p>
            </div>
        </a>

        <a href="<?= base_url('detail_layanan/branding') ?>" class="category-link">
            <div class="category-card" data-category="branding">
                <h3 class="category-title">Branding/Graphic</h3>
                <p class="category-description">Macam macam produk kami dari illustration, motion, sosmed, animation.</p>
            </div>
        </a>
    </div>
</section>

<!-- JavaScript -->
<script>
    function filterCategory(category) {
        const cards = document.querySelectorAll('.category-card');
        cards.forEach(card => {
            if (category === 'all') {
                card.style.display = 'flex';
            } else {
                card.style.display =
                    card.getAttribute('data-category') === category ? 'flex' : 'none';
            }
        });

        // Tandai menu aktif
        document.querySelectorAll('.nav-menu li').forEach(li => li.classList.remove('active'));
        event.target.classList.add('active');
    }
</script>