<?php
include 'config/db.php';
include 'includes/functions.php';
include 'includes/header.php';
?>

<style>

/* =====================================================
   ABOUT PAGE
===================================================== */

.about-page {
    background: #faf6f1;
    color: #2b1b13;
}


/* =====================================================
   HERO
===================================================== */

.about-hero {
    min-height: 390px;

    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;

    background:
        linear-gradient(
            rgba(38, 24, 17, .76),
            rgba(38, 24, 17, .68)
        ),
        url('assets/images/about_cafe.jpeg');

    background-size: cover;
    background-position: center;

    margin: 0 0 75px;

    border-radius: 0 0 35px 35px;
}


.about-hero-content {
    max-width: 780px;

    padding: 30px;

    text-align: center;

    position: relative;

    z-index: 2;
}


.about-small-title {
    display: inline-block;

    color: #e0b06b;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: 3px;

    text-transform: uppercase;

    margin-bottom: 16px;
}


.about-hero h1 {
    color: #ffffff;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: clamp(45px, 6vw, 72px);

    font-weight: 400;

    line-height: 1.05;

    margin: 0 0 18px;
}


.about-hero h1 span {
    color: #d6a35d;
}


.about-hero p {
    max-width: 650px;

    margin: auto;

    color: rgba(255,255,255,.82);

    font-size: 14px;

    line-height: 1.8;
}


/* Decorative circle */

.about-hero::before {
    content: "";

    position: absolute;

    width: 330px;
    height: 330px;

    border: 1px solid rgba(224,176,107,.25);

    border-radius: 50%;

    top: -120px;
    left: -100px;
}


.about-hero::after {
    content: "";

    position: absolute;

    width: 280px;
    height: 280px;

    border: 1px solid rgba(224,176,107,.20);

    border-radius: 50%;

    bottom: -130px;
    right: -80px;
}


/* =====================================================
   COMMON SECTION
===================================================== */

.about-section {
    max-width: 1100px;

    margin: 0 auto 85px;

    padding: 0 25px;
}


.about-section-label {
    color: #ad7841;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 3px;

    text-transform: uppercase;

    display: block;

    margin-bottom: 12px;
}


.about-section-title {
    color: #2b1b13;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 43px;

    font-weight: 400;

    line-height: 1.1;

    margin: 0 0 18px;
}


.about-section-title span {
    color: #a86d36;
}


.about-text {
    color: #776a61;

    font-size: 13px;

    line-height: 1.9;

    margin-bottom: 14px;
}


/* =====================================================
   STORY SECTION
===================================================== */

.about-story {
    display: grid;

    grid-template-columns: 48% 52%;

    gap: 55px;

    align-items: center;
}


/* IMAGE */

.about-image-wrapper {
    position: relative;

    padding: 12px;
}


.about-image-wrapper::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 85px;
    height: 85px;

    border-top: 2px solid #c49658;
    border-left: 2px solid #c49658;
}


.about-image-wrapper::after {
    content: "";

    position: absolute;

    bottom: 0;
    right: 0;

    width: 85px;
    height: 85px;

    border-bottom: 2px solid #c49658;
    border-right: 2px solid #c49658;
}


.about-main-image {
    width: 100%;

    height: 450px;

    object-fit: cover;

    display: block;

    border-radius: 5px;

    box-shadow:
        0 18px 45px rgba(53,32,20,.18);

    position: relative;

    z-index: 2;
}


/* EXPERIENCE BADGE */

.experience-badge {
    position: absolute;

    z-index: 5;

    right: -18px;

    bottom: 35px;

    width: 125px;
    height: 125px;

    background: #2b1b13;

    border: 5px solid #faf6f1;

    border-radius: 50%;

    display: flex;

    flex-direction: column;

    justify-content: center;

    align-items: center;

    text-align: center;

    box-shadow:
        0 12px 25px rgba(0,0,0,.18);
}


.experience-badge h3 {
    color: #d6a35d;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 35px;

    font-weight: 400;

    margin: 0;

    line-height: 1;
}


.experience-badge span {
    color: #ffffff;

    font-size: 9px;

    letter-spacing: 1px;

    margin-top: 5px;
}


/* =====================================================
   STATS
===================================================== */

.about-stats {
    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 22px;

    margin-top: 28px;
}


.about-stat {
    padding: 17px 0;

    border-top: 1px solid #e2d6ca;
}


.about-stat-number {
    color: #a86d36;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 29px;

    line-height: 1;

    margin-bottom: 5px;
}


.about-stat-text {
    color: #82756c;

    font-size: 10px;

    letter-spacing: .5px;
}


/* =====================================================
   WHY CHOOSE US
===================================================== */

.why-section {
    background: #2b1b13;

    padding: 75px 25px;

    margin-bottom: 85px;

    position: relative;

    overflow: hidden;
}


.why-section::before {
    content: "";

    position: absolute;

    width: 350px;
    height: 350px;

    border: 1px solid rgba(214,163,93,.15);

    border-radius: 50%;

    left: -150px;
    top: -150px;
}


.why-section::after {
    content: "";

    position: absolute;

    width: 300px;
    height: 300px;

    border: 1px solid rgba(214,163,93,.12);

    border-radius: 50%;

    right: -130px;
    bottom: -140px;
}


.why-inner {
    max-width: 1100px;

    margin: auto;

    position: relative;

    z-index: 2;
}


.why-heading {
    text-align: center;

    max-width: 650px;

    margin: 0 auto 45px;
}


.why-heading .about-section-label {
    color: #d6a35d;
}


.why-heading h2 {
    color: #ffffff;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 43px;

    font-weight: 400;

    margin: 0 0 12px;
}


.why-heading p {
    color: rgba(255,255,255,.62);

    font-size: 12px;

    line-height: 1.8;

    margin: 0;
}


/* FEATURE GRID */

.feature-grid {
    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 20px;
}


.feature-card {
    background: rgba(255,255,255,.055);

    border: 1px solid rgba(255,255,255,.10);

    padding: 30px 24px;

    text-align: center;

    border-radius: 10px;

    transition: .3s;
}


.feature-card:hover {
    transform: translateY(-7px);

    background: rgba(255,255,255,.09);

    border-color: rgba(214,163,93,.55);
}


.feature-icon {
    width: 58px;
    height: 58px;

    margin: 0 auto 18px;

    border-radius: 50%;

    background: #d6a35d;

    color: #2b1b13;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 25px;
}


.feature-card h3 {
    color: #ffffff;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 23px;

    font-weight: 400;

    margin: 0 0 10px;
}


.feature-card p {
    color: rgba(255,255,255,.60);

    font-size: 11px;

    line-height: 1.8;

    margin: 0;
}


/* =====================================================
   OUR PROMISE
===================================================== */

.promise-section {
    max-width: 1000px;

    margin: 0 auto 85px;

    padding: 0 25px;
}


.promise-box {
    position: relative;

    overflow: hidden;

    background:
        linear-gradient(
            135deg,
            #eee1d3,
            #fbf7f2
        );

    border: 1px solid #dfcdbb;

    border-radius: 15px;

    padding: 55px 35px;

    text-align: center;
}


.promise-box::before {
    content: "“";

    position: absolute;

    top: -30px;
    left: 35px;

    font-family: Georgia, serif;

    font-size: 180px;

    line-height: 1;

    color: rgba(169,109,54,.10);
}


.promise-box::after {
    content: "”";

    position: absolute;

    bottom: -85px;
    right: 35px;

    font-family: Georgia, serif;

    font-size: 180px;

    line-height: 1;

    color: rgba(169,109,54,.10);
}


.promise-content {
    position: relative;

    z-index: 2;
}


.promise-box h2 {
    color: #2b1b13;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 38px;

    font-weight: 400;

    margin: 8px 0 13px;
}


.promise-box p {
    max-width: 650px;

    margin: 0 auto 25px;

    color: #776a61;

    font-size: 12px;

    line-height: 1.9;
}


/* =====================================================
   MENU BUTTON
===================================================== */

.about-menu-button {
    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    background: #2b1b13;

    color: #ffffff;

    text-decoration: none;

    padding: 12px 22px;

    border-radius: 7px;

    font-size: 11px;

    font-weight: 600;

    transition: .25s;
}


.about-menu-button:hover {
    background: #c99a5b;

    color: #2b1b13;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(43,27,19,.18);
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 900px) {

    .about-hero {
        min-height: 340px;

        margin-bottom: 55px;
    }


    .about-story {
        grid-template-columns: 1fr;

        gap: 45px;
    }


    .about-main-image {
        height: 400px;
    }


    .feature-grid {
        grid-template-columns: 1fr;
    }

}


@media (max-width: 600px) {

    .about-hero {
        min-height: 330px;

        border-radius: 0 0 25px 25px;
    }


    .about-hero-content {
        padding: 20px;
    }


    .about-hero h1 {
        font-size: 43px;
    }


    .about-hero p {
        font-size: 12px;
    }


    .about-section {
        margin-bottom: 60px;

        padding: 0 18px;
    }


    .about-section-title {
        font-size: 35px;
    }


    .about-main-image {
        height: 320px;
    }


    .experience-badge {
        width: 105px;
        height: 105px;

        right: -5px;

        bottom: 25px;
    }


    .experience-badge h3 {
        font-size: 29px;
    }


    .about-stats {
        gap: 10px;
    }


    .why-section {
        padding: 55px 18px;

        margin-bottom: 60px;
    }


    .why-heading h2 {
        font-size: 35px;
    }


    .feature-card {
        padding: 25px 20px;
    }


    .promise-section {
        padding: 0 18px;

        margin-bottom: 60px;
    }


    .promise-box {
        padding: 45px 22px;
    }


    .promise-box h2 {
        font-size: 31px;
    }

}

</style>


<div class="about-page">


    <!-- =================================================
         HERO
    ================================================== -->

    <section class="about-hero">

        <div class="about-hero-content">

            <span class="about-small-title">
                Welcome to 360 Degree Cafe
            </span>

            <h1>
                More Than Just
                <span>A Cafe</span>
            </h1>

            <p>
                A cozy place where delicious food, freshly brewed coffee
                and unforgettable memories come together.
            </p>

        </div>

    </section>


    <!-- =================================================
         OUR STORY
    ================================================== -->

    <section class="about-section">

        <div class="about-story">


            <!-- IMAGE -->

            <div class="about-image-wrapper">

                <img
                    src="assets/images/about_cafe.jpeg"
                    class="about-main-image"
                    alt="360 Degree Cafe"
                    onerror="this.src='assets/images/no-image.png'"
                >


                <div class="experience-badge">

                    <h3>365</h3>

                    <span>
                        DAYS OF TASTE
                    </span>

                </div>

            </div>


            <!-- CONTENT -->

            <div>

                <span class="about-section-label">
                    ABOUT OUR CAFE
                </span>


                <h2 class="about-section-title">

                    Great Taste Meets
                    <span>Warm Hospitality</span>

                </h2>


                <p class="about-text">

                    Welcome to <strong>360 Degree Cafe</strong>, where every
                    day is a celebration of great food, freshly brewed coffee
                    and wonderful moments.

                </p>


                <p class="about-text">

                    Founded with a passion for quality and comfort, we
                    carefully prepare every dish using fresh ingredients
                    and lots of love. Whether you're stopping by for your
                    morning coffee, enjoying a relaxed lunch or celebrating
                    with friends, we are here to make every visit special.

                </p>


                <!-- STATS -->

                <div class="about-stats">


                    <div class="about-stat">

                        <div class="about-stat-number">
                            100%
                        </div>

                        <div class="about-stat-text">
                            Fresh Ingredients
                        </div>

                    </div>


                    <div class="about-stat">

                        <div class="about-stat-number">
                            365
                        </div>

                        <div class="about-stat-text">
                            Days Open
                        </div>

                    </div>


                    <div class="about-stat">

                        <div class="about-stat-number">
                            24/7
                        </div>

                        <div class="about-stat-text">
                            Online Ordering
                        </div>

                    </div>


                    <div class="about-stat">

                        <div class="about-stat-number">
                            100%
                        </div>

                        <div class="about-stat-text">
                            Made With Love
                        </div>

                    </div>


                </div>

            </div>

        </div>

    </section>


    <!-- =================================================
         WHY CHOOSE US
    ================================================== -->

    <section class="why-section">

        <div class="why-inner">


            <div class="why-heading">

                <span class="about-section-label">
                    WHY CHOOSE US
                </span>

                <h2>
                    What Makes Us Special?
                </h2>

                <p>
                    We believe that every cup, every dish and every visit
                    should be a memorable experience.
                </p>

            </div>


            <div class="feature-grid">


                <!-- CARD 1 -->

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-cup-hot-fill"></i>
                    </div>

                    <h3>
                        Fresh Ingredients
                    </h3>

                    <p>
                        We use fresh and high-quality ingredients to create
                        delicious food and beverages every day.
                    </p>

                </div>


                <!-- CARD 2 -->

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>

                    <h3>
                        Fast Service
                    </h3>

                    <p>
                        Quick service and hassle-free ordering make your
                        cafe experience smooth and enjoyable.
                    </p>

                </div>


                <!-- CARD 3 -->

                <div class="feature-card">

                    <div class="feature-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>

                    <h3>
                        Made With Love
                    </h3>

                    <p>
                        Every dish and drink is prepared with care,
                        passion and love for our customers.
                    </p>

                </div>


            </div>

        </div>

    </section>


    <!-- =================================================
         OUR PROMISE
    ================================================== -->

    <section class="promise-section">

        <div class="promise-box">

            <div class="promise-content">

                <span class="about-section-label">
                    OUR PROMISE
                </span>


                <h2>
                    Your Happiness Is Our Priority ❤️
                </h2>


                <p>
                    At 360 Degree Cafe, we don't just serve food and coffee.
                    We create a warm and welcoming place where you can relax,
                    connect and enjoy life's little moments.
                </p>


                <a
                    href="menu.php"
                    class="about-menu-button"
                >

                    <i class="bi bi-arrow-right-circle-fill"></i>

                    Explore Our Menu

                </a>

            </div>

        </div>

    </section>


</div>


<?php include 'includes/footer.php'; ?>