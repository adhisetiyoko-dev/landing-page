<!-- Section Gambar Sepatu dan Judul -->
<section style="
  background: url('images/foto-banner-1.webp') center/cover no-repeat;
  height: 90vh;
  color: white;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  text-align: right;
  padding: 0 10%;
  position: relative;
">
    <div style="max-width: 600px;">
        <h1 style="font-size: 4rem; font-weight: 900; text-shadow: 2px 2px #000;">SERVICE</h1>
        <p style="font-size: 1.2rem; font-weight: 300; line-height: 1.5; text-shadow: 1px 1px #000;">
            “Bukan hanya sekedar Memasarkan, tapi bagaimana <br />
            <strong>RASA</strong> itu bisa sampai ke hati <strong>SANG MAHA KONSUMEN”</strong>
        </p>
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
    <!-- Search Bar -->
    <div class="container">
        <div class="search-bar">
            <input type="text" class="form-control" placeholder="Search" aria-label="Search" id="searchInput">
        </div>

        <!-- Navigation Menu -->
        <ul class="nav-menu col-8 text-center mx-auto" id="navMenu">
            <li class="active" onclick="filterCategory('all')">All</li>
            <li onclick="filterCategory('sosmed')">Sosmed Activation</li>
            <li onclick="filterCategory('photography')">Photography</li>
            <li onclick="filterCategory('animesyen')">Animesyen</li>
            <li onclick="filterCategory('illustresyen')">Illustresyen</li>
            <li onclick="filterCategory('branding')">Branding/Graphic</li>
        </ul>
    </div>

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