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
        <h1 style="font-size: 4rem; font-weight: 900; text-shadow: 2px 2px #000;">CONTACT</h1>
        <p style="font-size: 1.2rem; font-weight: 300; line-height: 1.5; text-shadow: 1px 1px #000;">
            “Bukan hanya sekedar Memasarkan, tapi bagaimana <br />
            <strong>RASA</strong> itu bisa sampai ke hati <strong>SANG MAHA KONSUMEN”</strong>
        </p>
    </div>
</section>


<!-- Workflow SECTION -->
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
</section>

<!-- GAYA UNTUK CARD KRУ -->
<style>
    /* KRU SECTION */
    #kru {
        background-color: white;
        padding: 60px 0;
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

    @media (max-width: 768px) {
        .container-kru {
            height: auto;
            flex-direction: column;
            align-items: center;
        }

        .card-kru {
            width: 100%;
            max-width: 400px;
        }

        .card-kru .description {
            width: 100%;
        }

        input[name="slide"]:checked+.card-kru {
            width: 100%;
            max-width: 400px;
        }
    }
</style>