<?php
include 'config/db.php';
include 'includes/functions.php';

$errors = [];
$success = false;

/* =========================
   CONTACT FORM SUBMIT
========================= */

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name    = sanitize($conn, $_POST['name']);
    $email   = sanitize($conn, $_POST['email']);
    $subject = sanitize($conn, $_POST['subject']);
    $message = sanitize($conn, $_POST['message']);


    /* NAME */

    if (empty($name)) {
        $errors[] = "Name is required.";
    }


    /* EMAIL */

    if (empty($email) || !isValidEmail($email)) {
        $errors[] = "Please enter a valid email.";
    }


    /* MESSAGE */

    if (empty($message)) {
        $errors[] = "Message cannot be empty.";
    }


    /* INSERT */

    if (empty($errors)) {

        $sql = "INSERT INTO contact_queries
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssss",
            $name,
            $email,
            $subject,
            $message
        );

        $stmt->execute();

        $success = true;
    }
}


include 'includes/header.php';
?>


<style>

/* =====================================================
   CONTACT PAGE
===================================================== */

.contact-page {
    background: #faf6f1;
    color: #2b1b13;
    min-height: 100vh;
}


/* =====================================================
   HERO
===================================================== */

.contact-hero {
    min-height: 350px;

    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;

    background:
        linear-gradient(
            rgba(39, 25, 18, .78),
            rgba(39, 25, 18, .70)
        ),
        url('assets/images/about_cafe.jpeg');

    background-size: cover;
    background-position: center;

    margin-bottom: 65px;

    border-radius: 0 0 35px 35px;
}


.contact-hero::before {
    content: "";

    position: absolute;

    width: 330px;
    height: 330px;

    border: 1px solid rgba(214,163,93,.22);

    border-radius: 50%;

    top: -140px;
    left: -90px;
}


.contact-hero::after {
    content: "";

    position: absolute;

    width: 280px;
    height: 280px;

    border: 1px solid rgba(214,163,93,.18);

    border-radius: 50%;

    right: -100px;
    bottom: -130px;
}


.contact-hero-content {
    position: relative;

    z-index: 2;

    max-width: 750px;

    padding: 25px;

    text-align: center;
}


.contact-small-title {
    display: inline-block;

    color: #d6a35d;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 3px;

    margin-bottom: 14px;
}


.contact-hero h1 {
    color: #ffffff;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: clamp(42px, 6vw, 65px);

    font-weight: 400;

    line-height: 1.05;

    margin: 0 0 15px;
}


.contact-hero h1 span {
    color: #d6a35d;
}


.contact-hero p {
    color: rgba(255,255,255,.78);

    max-width: 620px;

    margin: auto;

    font-size: 13px;

    line-height: 1.8;
}


/* =====================================================
   MAIN CONTACT SECTION
===================================================== */

.contact-container {
    max-width: 1100px;

    margin: 0 auto 80px;

    padding: 0 25px;
}


.contact-layout {
    display: grid;

    grid-template-columns: 40% 60%;

    gap: 45px;

    align-items: start;
}


/* =====================================================
   LEFT SIDE
===================================================== */

.contact-label {
    color: #ad7841;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: 3px;

    display: block;

    margin-bottom: 10px;
}


.contact-heading {
    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 40px;

    font-weight: 400;

    color: #2b1b13;

    line-height: 1.1;

    margin: 0 0 15px;
}


.contact-heading span {
    color: #a86d36;
}


.contact-intro {
    color: #786b62;

    font-size: 12px;

    line-height: 1.85;

    margin-bottom: 25px;
}


/* =====================================================
   INFO CARDS
===================================================== */

.contact-info-list {
    display: flex;

    flex-direction: column;

    gap: 11px;
}


.contact-info-card {
    display: flex;

    align-items: center;

    gap: 15px;

    padding: 13px 15px;

    background: #ffffff;

    border: 1px solid #e6dcd3;

    border-radius: 9px;

    transition: .25s;
}


.contact-info-card:hover {
    transform: translateX(5px);

    border-color: #c99a5b;

    box-shadow:
        0 8px 22px rgba(53,32,20,.08);
}


.contact-icon {
    width: 45px;
    height: 45px;

    min-width: 45px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #f3e8dc;

    color: #8a572f;

    border-radius: 50%;

    font-size: 17px;
}


.contact-info-card h4 {
    color: #2b1b13;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 17px;

    font-weight: 400;

    margin: 0 0 2px;
}


.contact-info-card p {
    color: #82756c;

    font-size: 10px;

    margin: 0;

    line-height: 1.5;
}


/* =====================================================
   FORM CARD
===================================================== */

.contact-form-card {
    background: #ffffff;

    border: 1px solid #e4d8ce;

    border-radius: 14px;

    padding: 32px 35px;

    box-shadow:
        0 15px 40px rgba(53,32,20,.09);
}


.form-top-label {
    color: #ad7841;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: 2.5px;

    margin-bottom: 7px;
}


.contact-form-card h2 {
    color: #2b1b13;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 31px;

    font-weight: 400;

    margin: 0 0 5px;
}


.form-description {
    color: #887970;

    font-size: 11px;

    margin-bottom: 22px;
}


/* =====================================================
   ALERT
===================================================== */

.contact-alert {
    border-radius: 7px;

    font-size: 11px;

    padding: 11px 13px;

    margin-bottom: 18px;
}


.contact-alert ul {
    padding-left: 18px;
}


/* =====================================================
   FORM
===================================================== */

.contact-form-group {
    margin-bottom: 16px;
}


.contact-form-row {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 15px;
}


.contact-label-input {
    display: block;

    color: #49352a;

    font-size: 10px;

    font-weight: 600;

    margin-bottom: 6px;
}


.contact-input {
    width: 100%;

    height: 42px;

    border: 1px solid #ddd1c7;

    border-radius: 7px;

    background: #fdfbf9;

    padding: 0 12px;

    color: #33241c;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    outline: none;

    transition: .25s;

    box-sizing: border-box;
}


.contact-input::placeholder {
    color: #aaa09a;
}


.contact-input:focus {
    border-color: #b47c43;

    background: #ffffff;

    box-shadow:
        0 0 0 3px rgba(180,124,67,.10);
}


textarea.contact-input {
    height: 115px;

    padding: 11px 12px;

    resize: vertical;

    line-height: 1.6;
}


/* =====================================================
   SEND BUTTON
===================================================== */

.contact-send-btn {
    width: 100%;

    height: 43px;

    border: none;

    border-radius: 7px;

    background: #2b1b13;

    color: #ffffff;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    font-weight: 600;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    cursor: pointer;

    transition: .25s;
}


.contact-send-btn:hover {
    background: #c99a5b;

    color: #2b1b13;

    transform: translateY(-2px);

    box-shadow:
        0 7px 18px rgba(43,27,19,.16);
}


/* =====================================================
   BOTTOM CTA
===================================================== */

.contact-cta-section {
    max-width: 1000px;

    margin: 0 auto 75px;

    padding: 0 25px;
}


.contact-cta {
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

    padding: 45px 30px;

    text-align: center;
}


.contact-cta::before {
    content: "☕";

    position: absolute;

    left: 35px;
    top: 22px;

    font-size: 50px;

    opacity: .08;
}


.contact-cta::after {
    content: "☕";

    position: absolute;

    right: 35px;
    bottom: 15px;

    font-size: 55px;

    opacity: .08;
}


.contact-cta-content {
    position: relative;

    z-index: 2;
}


.contact-cta h2 {
    color: #2b1b13;

    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 35px;

    font-weight: 400;

    margin: 0 0 10px;
}


.contact-cta p {
    max-width: 570px;

    margin: 0 auto 20px;

    color: #786b62;

    font-size: 11px;

    line-height: 1.8;
}


.contact-menu-btn {
    display: inline-flex;

    align-items: center;

    gap: 7px;

    background: #2b1b13;

    color: #ffffff;

    text-decoration: none;

    padding: 11px 20px;

    border-radius: 7px;

    font-size: 10px;

    font-weight: 600;

    transition: .25s;
}


.contact-menu-btn:hover {
    background: #c99a5b;

    color: #2b1b13;

    transform: translateY(-2px);
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 900px) {

    .contact-layout {
        grid-template-columns: 1fr;

        gap: 40px;
    }


    .contact-info-list {
        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 10px;
    }

}


@media (max-width: 600px) {

    .contact-hero {
        min-height: 320px;

        margin-bottom: 50px;

        border-radius: 0 0 25px 25px;
    }


    .contact-hero h1 {
        font-size: 42px;
    }


    .contact-hero p {
        font-size: 11px;
    }


    .contact-container {
        padding: 0 17px;

        margin-bottom: 60px;
    }


    .contact-heading {
        font-size: 35px;
    }


    .contact-info-list {
        grid-template-columns: 1fr;
    }


    .contact-form-card {
        padding: 25px 20px;
    }


    .contact-form-row {
        grid-template-columns: 1fr;

        gap: 0;
    }


    .contact-cta-section {
        padding: 0 17px;

        margin-bottom: 60px;
    }


    .contact-cta {
        padding: 40px 20px;
    }


    .contact-cta h2 {
        font-size: 31px;
    }

}

</style>


<div class="contact-page">


    <!-- =================================================
         HERO
    ================================================== -->

    <section class="contact-hero">

        <div class="contact-hero-content">

            <span class="contact-small-title">
                GET IN TOUCH
            </span>

            <h1>
                We'd Love to
                <span>Hear From You</span>
            </h1>

            <p>
                Have a question, feedback or simply want to say hello?
                Send us a message and our team will be happy to hear from you.
            </p>

        </div>

    </section>


    <!-- =================================================
         CONTACT MAIN
    ================================================== -->

    <section class="contact-container">

        <div class="contact-layout">


            <!-- =================================================
                 LEFT INFORMATION
            ================================================== -->

            <div>

                <span class="contact-label">
                    CONTACT US
                </span>


                <h2 class="contact-heading">

                    Let's Start a
                    <span>Conversation ☕</span>

                </h2>


                <p class="contact-intro">

                    Whether you want to know more about our menu,
                    place an order or share your experience,
                    feel free to contact us. We would love to hear from you.

                </p>


                <div class="contact-info-list">


                    <!-- LOCATION -->

                    <div class="contact-info-card">

                        <div class="contact-icon">

                            <i class="bi bi-geo-alt-fill"></i>

                        </div>

                        <div>

                            <h4>
                                Visit Us
                            </h4>

                            <p>
                                Surat, Gujarat, India
                            </p>

                        </div>

                    </div>


                    <!-- PHONE -->

                    <div class="contact-info-card">

                        <div class="contact-icon">

                            <i class="bi bi-telephone-fill"></i>

                        </div>

                        <div>

                            <h4>
                                Call Us
                            </h4>

                            <p>
                                +91 98765 43210
                            </p>

                        </div>

                    </div>


                    <!-- EMAIL -->

                    <div class="contact-info-card">

                        <div class="contact-icon">

                            <i class="bi bi-envelope-fill"></i>

                        </div>

                        <div>

                            <h4>
                                Email Us
                            </h4>

                            <p>
                                info@365degree.com
                            </p>

                        </div>

                    </div>


                    <!-- TIMING -->

                    <div class="contact-info-card">

                        <div class="contact-icon">

                            <i class="bi bi-clock-fill"></i>

                        </div>

                        <div>

                            <h4>
                                Opening Hours
                            </h4>

                            <p>
                                Monday - Sunday: 9:00 AM - 11:00 PM
                            </p>

                        </div>

                    </div>


                </div>

            </div>


            <!-- =================================================
                 CONTACT FORM
            ================================================== -->

            <div class="contact-form-card">


                <div class="form-top-label">
                    SEND A MESSAGE
                </div>


                <h2>
                    Tell Us What You Think
                </h2>


                <p class="form-description">
                    Fill out the form below and we'll get back to you shortly.
                </p>


                <!-- SUCCESS -->

                <?php if ($success): ?>

                    <div class="alert alert-success contact-alert">

                        <strong>
                            Message Sent! 🎉
                        </strong>

                        <br>

                        Thank you for contacting 360 Degree Cafe.
                        We'll get back to you soon.

                    </div>

                <?php endif; ?>


                <!-- ERRORS -->

                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger contact-alert">

                        <strong>
                            Please fix the following:
                        </strong>

                        <ul class="mb-0 mt-2">

                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?php
                                    echo htmlspecialchars($error);
                                    ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                    </div>

                <?php endif; ?>


                <!-- FORM -->

                <form
                    method="POST"
                    action="contact.php"
                >


                    <!-- NAME + EMAIL -->

                    <div class="contact-form-row">


                        <!-- NAME -->

                        <div class="contact-form-group">

                            <label class="contact-label-input">
                                Your Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="contact-input"
                                placeholder="Enter your full name"
                                value="<?php
                                echo isset($_POST['name'])
                                    ? htmlspecialchars($_POST['name'])
                                    : '';
                                ?>"
                                required
                            >

                        </div>


                        <!-- EMAIL -->

                        <div class="contact-form-group">

                            <label class="contact-label-input">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="contact-input"
                                placeholder="Enter your email address"
                                value="<?php
                                echo isset($_POST['email'])
                                    ? htmlspecialchars($_POST['email'])
                                    : '';
                                ?>"
                                required
                            >

                        </div>


                    </div>


                    <!-- SUBJECT -->

                    <div class="contact-form-group">

                        <label class="contact-label-input">
                            Subject
                        </label>

                        <input
                            type="text"
                            name="subject"
                            class="contact-input"
                            placeholder="What would you like to talk about?"
                            value="<?php
                            echo isset($_POST['subject'])
                                ? htmlspecialchars($_POST['subject'])
                                : '';
                            ?>"
                        >

                    </div>


                    <!-- MESSAGE -->

                    <div class="contact-form-group">

                        <label class="contact-label-input">
                            Your Message
                        </label>

                        <textarea
                            name="message"
                            class="contact-input"
                            placeholder="Write your message here..."
                            required
                        ><?php
                        echo isset($_POST['message'])
                            ? htmlspecialchars($_POST['message'])
                            : '';
                        ?></textarea>

                    </div>


                    <!-- SUBMIT -->

                    <button
                        type="submit"
                        class="contact-send-btn"
                    >

                        <i class="bi bi-send-fill"></i>

                        Send Message

                    </button>


                </form>

            </div>

        </div>

    </section>


    <!-- =================================================
         BOTTOM CTA
    ================================================== -->

    <section class="contact-cta-section">

        <div class="contact-cta">

            <div class="contact-cta-content">

                <h2>
                    Come Visit Us! ☕
                </h2>

                <p>
                    Great coffee, delicious food and a warm atmosphere
                    are waiting for you at 360 Degree Cafe.
                </p>

                <a
                    href="menu.php"
                    class="contact-menu-btn"
                >

                    <i class="bi bi-arrow-right-circle-fill"></i>

                    Explore Our Menu

                </a>

            </div>

        </div>

    </section>


</div>


<?php include 'includes/footer.php'; ?>