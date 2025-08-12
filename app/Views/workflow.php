<!-- Section Gambar Sepatu dan Judul -->
<section style="
  background: url('images/foto-banner-1.webp') center/cover no-repeat;
  height: 100vh;
  color: white;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  text-align: right;
  padding: 0 10%;
  position: relative;
">
    <div style="max-width: 600px;">
        <h1 style="font-size: 4rem; font-weight: 900; text-shadow: 2px 2px #000;">WORKFLOW</h1>
        <p style="font-size: 1.2rem; font-weight: 300; line-height: 1.5; text-shadow: 1px 1px #000;">
            “Bukan hanya sekedar Memasarkan, tapi bagaimana <br />
            <strong>RASA</strong> itu bisa sampai ke hati <strong>SANG MAHA KONSUMEN”</strong>
        </p>
    </div>
</section>

<style>
    /* Workflow SECTION */
    #workflow {
        background-color: white;
        padding: 60px 0;
    }

    .wrapper {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .container-workflow {
        height: 400px;
        display: flex;
        flex-wrap: nowrap;
        justify-content: start;
        max-width: 1200px;
        margin: 0 auto;
    }

    .card-workflow {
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
        position: relative;
    }

    .card-workflow .row {
        color: white;
        display: flex;
        flex-wrap: nowrap;
        padding: 15px;
        width: 100%;
    }

    .card-workflow .icon {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
        color: white;
        border-radius: 15px;
        width: 64px;
        height: 57px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 15px;
        font-size: 24px;
        font-weight: bold;
        flex-shrink: 0;
        background-image: url('images/logo-tigo.webp');
        background-size: cover;
        background-position: center;
    }

    .card-workflow .description {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        height: 80px;
        width: 520px;
        opacity: 0;
        transform: translateY(30px);
        transition: all .3s ease .3s;
    }

    .card-workflow .description h4 {
        text-transform: uppercase;
        margin: 0;
        font-size: 20px;
        font-weight: bold;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    .card-workflow .description p {
        color: #e0e0e0;
        margin: 5px 0 0;
        font-size: 14px;
        line-height: 1.4;
    }

    input[name="slide"] {
        display: none;
    }

    input[name="slide"]:checked+.card-workflow {
        width: 600px;
    }

    input[name="slide"]:checked+.card-workflow .description {
        opacity: 1;
        transform: translateY(0);
    }

    /* Background colors for each card */
    .card-workflow[for="c1"] {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
    }

    .card-workflow[for="c2"] {
        background: linear-gradient(135deg, #65a30d, #84cc16);
    }

    .card-workflow[for="c3"] {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
    }

    .card-workflow[for="c4"] {
        background: linear-gradient(135deg, #65a30d, #84cc16);
    }

    .card-workflow[for="c5"] {
        background: linear-gradient(135deg, #1e40af, #3b82f6);
    }

    /* Green card icons */
    .card-workflow[for="c2"] .icon,
    .card-workflow[for="c4"] .icon {
        background: linear-gradient(135deg, #65a30d, #84cc16);
        background-image: url('images/logo-tigo.webp');
    }

    @media (max-width: 992px) {
        .container-workflow {
            height: auto;
            flex-direction: column;
            align-items: center;
            padding: 0 15px;
        }

        .card-workflow {
            width: 100%;
            max-width: 400px;
            margin: 10px 0;
            height: 120px;
        }

        .card-workflow .description {
            width: 100%;
            opacity: 1;
            transform: translateY(0);
        }

        input[name="slide"]:checked+.card-workflow {
            width: 100%;
            max-width: 400px;
        }

        .card-workflow .row {
            padding: 15px;
        }

        .card-workflow .icon {
            width: 50px;
            height: 44px;
            font-size: 18px;
        }

        .card-workflow .description h4 {
            font-size: 16px;
        }

        .card-workflow .description p {
            font-size: 12px;
        }
    }

    @media (max-width: 576px) {
        .card-workflow {
            height: 100px;
        }

        .card-workflow .description {
            height: 60px;
        }

        .card-workflow .icon {
            width: 40px;
            height: 35px;
            font-size: 14px;
            margin-right: 10px;
        }
    }
</style>

<!-- Workflow SECTION -->
<section id="workflow">
    <div class="container-fluid">
        <div class="text-center mb-5">
            <h2 class="display-4 fw-bold text-dark mb-3">Our Workflow</h2>
            <p class="lead text-muted">5 Tahap Proses Kerja Yang Terstruktur</p>
        </div>

        <div class="wrapper">
            <div class="container-workflow">
                <input type="radio" name="slide" id="c1" checked>
                <label for="c1" class="card-workflow">
                    <div class="row">
                        <div class="icon">1</div>
                        <div class="description">
                            <h4>Dealing & Klayan Concept</h4>
                            <p>Menggali informasi visi misi, guideline, tujuan, target market, tipe konten yang diinginkan klien</p>
                        </div>
                    </div>
                </label>

                <input type="radio" name="slide" id="c2">
                <label for="c2" class="card-workflow">
                    <div class="row">
                        <div class="icon">2</div>
                        <div class="description">
                            <h4>Konten Planning</h4>
                            <p>Merencanakan konten sesuai dengan marketing klayan dan relevansi kondisi saat ini</p>
                        </div>
                    </div>
                </label>

                <input type="radio" name="slide" id="c3">
                <label for="c3" class="card-workflow">
                    <div class="row">
                        <div class="icon">3</div>
                        <div class="description">
                            <h4>Production & Design</h4>
                            <p>Take konten sesuai dengan konten plan dan membuat visual yang menarik</p>
                        </div>
                    </div>
                </label>

                <input type="radio" name="slide" id="c4">
                <label for="c4" class="card-workflow">
                    <div class="row">
                        <div class="icon">4</div>
                        <div class="description">
                            <h4>Content Review</h4>
                            <p>Review dan revisi konten berdasarkan feedback klien untuk hasil yang optimal</p>
                        </div>
                    </div>
                </label>

                <input type="radio" name="slide" id="c5">
                <label for="c5" class="card-workflow">
                    <div class="row">
                        <div class="icon">5</div>
                        <div class="description">
                            <h4>Publishing & Analytics</h4>
                            <p>Publish konten sesuai jadwal dan monitoring performa untuk optimasi lebih lanjut</p>
                        </div>
                    </div>
                </label>
            </div>
        </div>
    </div>
</section>