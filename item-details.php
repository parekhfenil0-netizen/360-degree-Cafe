<?php
include 'config/db.php';
include 'includes/functions.php';

/* =========================
   ITEM ID CHECK
========================= */

$item_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($item_id <= 0) {
    header("Location: menu.php");
    exit;
}


/* =========================
   ITEM DETAILS
========================= */

$sql = "SELECT m.*, c.category_name
        FROM menu_items m
        LEFT JOIN categories c ON m.category_id = c.category_id
        WHERE m.item_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $item_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: menu.php");
    exit;
}

$item = $result->fetch_assoc();


/* =========================
   ADD TO CART
========================= */

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {

    if (!isUserLoggedIn()) {
        header("Location: login.php");
        exit;
    }

    $user_id = $_SESSION['user_id'];

    $quantity = isset($_POST['quantity'])
        ? (int)$_POST['quantity']
        : 1;

    if ($quantity < 1) {
        $quantity = 1;
    }

    if ($quantity > 20) {
        $quantity = 20;
    }


    /* Check existing cart item */

    $check_sql = "SELECT cart_id, quantity
                  FROM cart
                  WHERE user_id = ? AND item_id = ?";

    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $user_id, $item_id);
    $check_stmt->execute();

    $check_result = $check_stmt->get_result();


    if ($check_result->num_rows > 0) {

        $existing = $check_result->fetch_assoc();

        $new_qty = $existing['quantity'] + $quantity;

        if ($new_qty > 20) {
            $new_qty = 20;
        }

        $update_sql = "UPDATE cart
                       SET quantity = ?
                       WHERE cart_id = ?";

        $update_stmt = $conn->prepare($update_sql);

        $update_stmt->bind_param(
            "ii",
            $new_qty,
            $existing['cart_id']
        );

        $update_stmt->execute();

    } else {

        $insert_sql = "INSERT INTO cart
                       (user_id, item_id, quantity)
                       VALUES (?, ?, ?)";

        $insert_stmt = $conn->prepare($insert_sql);

        $insert_stmt->bind_param(
            "iii",
            $user_id,
            $item_id,
            $quantity
        );

        $insert_stmt->execute();
    }


    setMessage(
        'success',
        $item['item_name'] . ' added to cart successfully!'
    );

    header("Location: item-details.php?id=" . $item_id);
    exit;
}


/* =========================
   IMAGE PATH
========================= */

if (!empty($item['image'])) {

    $image_path =
        "/360degree/uploads/menu-images/" .
        $item['image'];

} else {

    $image_path =
        "/360degree/assets/images/no-image.png";
}


$item_price = (float)$item['price'];

include 'includes/header.php';

?>


<style>

/* =====================================================
   ITEM DETAILS PAGE
===================================================== */

.item-details-page {
    background: #faf6f1;
    min-height: calc(100vh - 78px);
    padding: 25px 25px 35px;
    display: flex;
    align-items: center;
}


/* =====================================================
   CONTAINER
===================================================== */

.item-details-container {
    width: 100%;
    max-width: 1080px;
    margin: 0 auto;
}


/* =====================================================
   BREADCRUMB
===================================================== */

.item-breadcrumb {
    margin-bottom: 15px;
    font-size: 11px;
    color: #8a7970;
}

.item-breadcrumb a {
    color: #765038;
    text-decoration: none;
    font-weight: 600;
}

.item-breadcrumb a:hover {
    color: #b47f42;
}

.item-breadcrumb i {
    margin: 0 7px;
    color: #b9a79a;
}


/* =====================================================
   MAIN CARD
===================================================== */

.item-product-area {
    width: 100%;
    height: 500px;

    display: grid;
    grid-template-columns: 47% 53%;

    background: #ffffff;

    border-radius: 22px;

    overflow: hidden;

    box-shadow:
        0 15px 45px rgba(53, 32, 20, 0.11);
}


/* =====================================================
   IMAGE SIDE
===================================================== */

.item-image-side {
    position: relative;

    height: 500px;

    background: #eee3d7;

    overflow: hidden;
}


/* Decorative circles */

.item-image-side::before {
    content: "";

    position: absolute;

    width: 330px;
    height: 330px;

    border: 1px solid rgba(112, 72, 45, .14);

    border-radius: 50%;

    top: 50%;
    left: 50%;

    transform: translate(-50%, -50%);
}


.item-image-side::after {
    content: "";

    position: absolute;

    width: 410px;
    height: 410px;

    border: 1px solid rgba(112, 72, 45, .08);

    border-radius: 50%;

    top: 50%;
    left: 50%;

    transform: translate(-50%, -50%);
}


/* Main Image */

.item-main-image {
    position: absolute;

    width: 82%;
    height: 82%;

    left: 9%;
    top: 9%;

    object-fit: cover;

    z-index: 2;

    border-radius: 5px;

    box-shadow:
        0 18px 35px rgba(48, 28, 17, .20);
}


/* =====================================================
   IMAGE LABEL
===================================================== */

.item-image-label {
    position: absolute;

    z-index: 5;

    top: 18px;
    left: 18px;

    background: #2b1b13;
    color: #ffffff;

    padding: 7px 12px;

    font-size: 8px;

    letter-spacing: 1.8px;

    font-weight: 700;

    border-radius: 3px;
}


/* =====================================================
   VEG BADGE
===================================================== */

.item-veg-badge {
    position: absolute;

    z-index: 5;

    bottom: 18px;
    left: 18px;

    background: #ffffff;

    padding: 7px 11px;

    font-size: 10px;

    font-weight: 600;

    border-radius: 20px;

    box-shadow:
        0 5px 15px rgba(0,0,0,.10);
}

.item-veg-badge.veg {
    color: #4e7b47;
}

.item-veg-badge.nonveg {
    color: #a4473b;
}

.item-veg-badge i {
    font-size: 6px;
    margin-right: 5px;
}


/* =====================================================
   INFORMATION SIDE
===================================================== */

.item-info-side {
    padding: 38px 45px;

    display: flex;

    flex-direction: column;

    justify-content: center;

    min-width: 0;
}


/* =====================================================
   CATEGORY
===================================================== */

.item-category {
    color: #b47f42;

    font-size: 9px;

    letter-spacing: 2.5px;

    font-weight: 700;

    text-transform: uppercase;

    margin-bottom: 8px;
}


/* =====================================================
   TITLE
===================================================== */

.item-title {
    font-family: 'DM Serif Display', Georgia, serif;

    font-size: 43px;

    line-height: 1.05;

    font-weight: 400;

    color: #2a1a12;

    margin: 0 0 10px;
}


/* =====================================================
   PRICE
===================================================== */

.item-price-label {
    color: #95847a;

    font-size: 10px;

    margin-bottom: 1px;
}

.item-price {
    font-size: 25px;

    color: #68432d;

    font-weight: 700;

    margin-bottom: 13px;
}


/* =====================================================
   LINE
===================================================== */

.item-line {
    width: 45px;

    height: 2px;

    background: #c99a5b;

    margin-bottom: 13px;
}


/* =====================================================
   DESCRIPTION
===================================================== */

.item-description {
    color: #786c64;

    font-size: 12px;

    line-height: 1.65;

    max-width: 455px;

    margin-bottom: 13px;
}


/* =====================================================
   AVAILABLE
===================================================== */

.item-available {
    display: flex;

    align-items: center;

    gap: 6px;

    color: #4e7548;

    font-size: 10px;

    font-weight: 600;

    margin-bottom: 14px;
}

.item-available i {
    font-size: 6px;
}


/* =====================================================
   CART AREA
===================================================== */

.add-cart-area {
    display: flex;

    align-items: center;

    gap: 10px;

    margin-bottom: 12px;
}


/* =====================================================
   QUANTITY BOX
===================================================== */

.quantity-box {
    display: flex;

    align-items: center;

    height: 42px;

    border: 1px solid #d8c9bc;

    background: #ffffff;

    border-radius: 8px;

    overflow: hidden;

    flex-shrink: 0;
}

.quantity-btn {
    width: 36px;

    height: 40px;

    border: 0;

    background: #f8f2ec;

    color: #573724;

    font-size: 16px;

    cursor: pointer;

    transition: .2s;
}

.quantity-btn:hover {
    background: #eadbcd;
}

.quantity-input {
    width: 40px;

    height: 40px;

    border: 0;

    border-left: 1px solid #e0d5cc;

    border-right: 1px solid #e0d5cc;

    text-align: center;

    font-size: 13px;

    font-weight: 600;

    color: #2b1b13;

    outline: none;

    background: #ffffff;
}


/* Remove arrows */

.quantity-input::-webkit-inner-spin-button,
.quantity-input::-webkit-outer-spin-button {
    -webkit-appearance: none;

    margin: 0;
}

.quantity-input {
    appearance: textfield;
}


/* =====================================================
   TOTAL
===================================================== */

.item-total {
    display: flex;

    align-items: center;

    gap: 5px;

    white-space: nowrap;

    font-size: 11px;

    color: #82736a;
}

.item-total-price {
    color: #8a532f;

    font-size: 17px;

    font-weight: 700;
}


/* =====================================================
   ADD TO CART BUTTON
===================================================== */

.add-cart-button {
    height: 42px;

    min-width: 140px;

    padding: 0 17px;

    border: 0;

    border-radius: 8px;

    background: #2b1b13;

    color: #ffffff;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    font-weight: 600;

    letter-spacing: .2px;

    cursor: pointer;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 6px;

    white-space: nowrap;

    transition: .25s;
}

.add-cart-button:hover {
    background: #c99a5b;

    color: #2b1b13;
}

.add-cart-button i {
    font-size: 12px;
}


/* =====================================================
   BACK BUTTON
===================================================== */

.back-menu-btn {
    display: inline-flex;

    align-items: center;

    gap: 6px;

    width: fit-content;

    color: #68432d;

    background: #f7f0e9;

    border: 1px solid #d9c7b8;

    border-radius: 7px;

    padding: 7px 13px;

    font-size: 10px;

    font-weight: 600;

    text-decoration: none;

    transition: .25s;
}

.back-menu-btn:hover {
    background: #2b1b13;

    border-color: #2b1b13;

    color: #ffffff;
}

.back-menu-btn i {
    font-size: 10px;
}


/* =====================================================
   LOGIN NOTE
===================================================== */

.login-note {
    color: #8a7b72;

    font-size: 10px;

    margin-top: 1px;
}

.login-note a {
    color: #8b542f;

    font-weight: 600;

    text-decoration: none;
}

.login-note a:hover {
    text-decoration: underline;
}


/* =====================================================
   UNAVAILABLE
===================================================== */

.item-unavailable {
    display: inline-flex;

    align-items: center;

    gap: 7px;

    background: #f9e9e6;

    color: #a4473b;

    padding: 9px 13px;

    font-size: 10px;

    font-weight: 600;

    width: fit-content;

    margin-bottom: 13px;

    border-radius: 6px;
}


/* =====================================================
   TABLET
===================================================== */

@media (max-width: 900px) {

    .item-details-page {
        display: block;

        padding: 25px 20px 40px;
    }

    .item-product-area {
        height: auto;

        grid-template-columns: 1fr;
    }

    .item-image-side {
        height: 400px;

        min-height: 400px;
    }

    .item-info-side {
        padding: 35px;
    }

    .item-title {
        font-size: 40px;
    }
}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 600px) {

    .item-details-page {
        padding: 18px 12px 40px;
    }

    .item-breadcrumb {
        margin-bottom: 12px;
    }

    .item-product-area {
        border-radius: 16px;
    }

    .item-image-side {
        height: 300px;

        min-height: 300px;
    }

    .item-main-image {
        width: 82%;
        height: 82%;

        left: 9%;
        top: 9%;
    }

    .item-image-side::before {
        width: 230px;
        height: 230px;
    }

    .item-image-side::after {
        width: 290px;
        height: 290px;
    }

    .item-info-side {
        padding: 28px 22px;
    }

    .item-title {
        font-size: 34px;
    }

    .item-description {
        font-size: 12px;
    }

    .add-cart-area {
        flex-wrap: wrap;
    }

    .add-cart-button {
        min-width: 140px;
    }
}


/* =====================================================
   SMALL MOBILE
===================================================== */

@media (max-width: 420px) {

    .add-cart-area {
        display: grid;

        grid-template-columns: auto 1fr;
    }

    .add-cart-button {
        width: 100%;
        min-width: 0;
    }

    .item-total {
        grid-column: 1 / -1;

        margin-top: 2px;
    }
}


/* =====================================================
   SMALL HEIGHT DESKTOP
===================================================== */

@media (max-height: 700px) and (min-width: 901px) {

    .item-details-page {
        padding-top: 12px;

        padding-bottom: 18px;
    }

    .item-breadcrumb {
        margin-bottom: 8px;
    }

    .item-product-area {
        height: 465px;
    }

    .item-image-side {
        height: 465px;
    }

    .item-info-side {
        padding: 25px 40px;
    }

    .item-title {
        font-size: 39px;
    }

    .item-description {
        margin-bottom: 10px;
    }

    .item-line {
        margin-bottom: 10px;
    }

    .item-price {
        margin-bottom: 10px;
    }

    .item-available {
        margin-bottom: 10px;
    }

    .add-cart-area {
        margin-bottom: 9px;
    }
}

</style>


<div class="item-details-page">

    <div class="item-details-container">


        <!-- =========================
             BREADCRUMB
        ========================== -->

        <div class="item-breadcrumb">

            <a href="menu.php">
                Menu
            </a>

            <i class="bi bi-chevron-right"></i>

            <span>
                <?php
                echo htmlspecialchars(
                    $item['category_name'] ?? 'Item'
                );
                ?>
            </span>

            <i class="bi bi-chevron-right"></i>

            <span>
                <?php
                echo htmlspecialchars(
                    $item['item_name']
                );
                ?>
            </span>

        </div>


        <!-- =========================
             PRODUCT CARD
        ========================== -->

        <div class="item-product-area">


            <!-- =========================
                 IMAGE
            ========================== -->

            <div class="item-image-side">

                <span class="item-image-label">
                    360 DEGREE CAFE
                </span>


                <img
                    src="<?php echo htmlspecialchars($image_path); ?>"
                    class="item-main-image"
                    alt="<?php echo htmlspecialchars($item['item_name']); ?>"
                    onerror="this.src='/360degree/assets/images/no-image.png';"
                >


                <?php if ($item['is_veg'] == 'veg') { ?>

                    <span class="item-veg-badge veg">

                        <i class="bi bi-circle-fill"></i>

                        VEGETARIAN

                    </span>

                <?php } else { ?>

                    <span class="item-veg-badge nonveg">

                        <i class="bi bi-circle-fill"></i>

                        NON-VEGETARIAN

                    </span>

                <?php } ?>

            </div>


            <!-- =========================
                 INFORMATION
            ========================== -->

            <div class="item-info-side">


                <!-- CATEGORY -->

                <div class="item-category">

                    <?php
                    echo htmlspecialchars(
                        $item['category_name'] ?? 'Our Menu'
                    );
                    ?>

                </div>


                <!-- TITLE -->

                <h1 class="item-title">

                    <?php
                    echo htmlspecialchars(
                        $item['item_name']
                    );
                    ?>

                </h1>


                <!-- PRICE -->

                <div class="item-price-label">
                    Price
                </div>

                <div class="item-price">

                    ₹<?php echo number_format($item_price, 2); ?>

                </div>


                <div class="item-line"></div>


                <!-- DESCRIPTION -->

                <p class="item-description">

                    <?php
                    echo nl2br(
                        htmlspecialchars(
                            $item['description']
                            ?? 'Freshly prepared with quality ingredients.'
                        )
                    );
                    ?>

                </p>


                <?php if ($item['is_available'] == 1) { ?>


                    <!-- AVAILABLE -->

                    <div class="item-available">

                        <i class="bi bi-circle-fill"></i>

                        Available to order

                    </div>


                    <!-- =========================
                         ADD CART FORM
                    ========================== -->

                    <form
                        method="POST"
                        action="item-details.php?id=<?php echo $item_id; ?>"
                    >

                        <div class="add-cart-area">


                            <!-- QUANTITY -->

                            <div class="quantity-box">

                                <button
                                    type="button"
                                    class="quantity-btn"
                                    onclick="changeQuantity(-1)"
                                >
                                    −
                                </button>


                                <input
                                    type="number"
                                    id="quantity"
                                    name="quantity"
                                    class="quantity-input"
                                    value="1"
                                    min="1"
                                    max="20"
                                    readonly
                                >


                                <button
                                    type="button"
                                    class="quantity-btn"
                                    onclick="changeQuantity(1)"
                                >
                                    +
                                </button>

                            </div>


                            <!-- ADD TO CART -->

                            <button
                                type="submit"
                                name="add_to_cart"
                                class="add-cart-button"
                            >

                                <i class="bi bi-bag-heart-fill"></i>

                                Add to Cart

                            </button>


                            <!-- TOTAL -->

                            <div class="item-total">

                                Total:

                                <span
                                    class="item-total-price"
                                    id="totalPrice"
                                >
                                    ₹<?php echo number_format($item_price, 2); ?>
                                </span>

                            </div>


                        </div>

                    </form>


                <?php } else { ?>


                    <div class="item-unavailable">

                        <i class="bi bi-x-circle-fill"></i>

                        Currently Unavailable

                    </div>


                <?php } ?>


                <!-- BACK TO MENU -->

                <a
                    href="menu.php"
                    class="back-menu-btn"
                >

                    <i class="bi bi-arrow-left"></i>

                    Back to Menu

                </a>


                <?php if (!isUserLoggedIn()) { ?>

                    <div class="login-note">

                        Please
                        <a href="login.php">login</a>
                        to add this item to your cart.

                    </div>

                <?php } ?>


            </div>

        </div>

    </div>

</div>


<script>

/* =====================================================
   PRICE
===================================================== */

const itemPrice = <?php echo $item_price; ?>;


/* =====================================================
   CHANGE QUANTITY
===================================================== */

function changeQuantity(amount) {

    const input =
        document.getElementById("quantity");

    const total =
        document.getElementById("totalPrice");


    if (!input || !total) {
        return;
    }


    let quantity =
        parseInt(input.value) || 1;


    quantity =
        quantity + amount;


    /* Minimum */

    if (quantity < 1) {
        quantity = 1;
    }


    /* Maximum */

    if (quantity > 20) {
        quantity = 20;
    }


    /* Set quantity */

    input.value = quantity;


    /* Calculate total */

    const totalAmount =
        itemPrice * quantity;


    /* Update total */

    total.innerText =
        "₹" + totalAmount.toFixed(2);
}

</script>


<?php include 'includes/footer.php'; ?>