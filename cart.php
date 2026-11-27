<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

requireUserLogin();

$user_id = $_SESSION['user_id'];

/* =========================
   UPDATE CART
========================= */

if (isset($_POST['update_cart'])) {

    $cart_id = (int)$_POST['cart_id'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity < 1) {
        $quantity = 1;
    }

    if ($quantity > 20) {
        $quantity = 20;
    }

    $update_sql = "UPDATE cart 
                   SET quantity = ? 
                   WHERE cart_id = ? AND user_id = ?";

    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("iii", $quantity, $cart_id, $user_id);

    if ($stmt->execute()) {

        $_SESSION['cart_toast'] = [
            'type' => 'success',
            'title' => 'Cart Updated!',
            'message' => 'Your item quantity has been updated successfully.'
        ];

    } else {

        $_SESSION['cart_toast'] = [
            'type' => 'error',
            'title' => 'Update Failed!',
            'message' => 'Unable to update your cart.'
        ];
    }

    header("Location: cart.php");
    exit;
}


/* =========================
   REMOVE ITEM
========================= */

if (isset($_GET['remove'])) {

    $cart_id = (int)$_GET['remove'];

    $delete_sql = "DELETE FROM cart 
                   WHERE cart_id = ? AND user_id = ?";

    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("ii", $cart_id, $user_id);

    if ($stmt->execute()) {

        $_SESSION['cart_toast'] = [
            'type' => 'success',
            'title' => 'Item Removed!',
            'message' => 'The item has been removed from your cart.'
        ];

    } else {

        $_SESSION['cart_toast'] = [
            'type' => 'error',
            'title' => 'Remove Failed!',
            'message' => 'Unable to remove the item.'
        ];
    }

    header("Location: cart.php");
    exit;
}


/* =========================
   FETCH CART ITEMS
========================= */

$cart_sql = "SELECT 
                c.cart_id,
                c.item_id,
                c.quantity,
                m.item_name,
                m.description,
                m.price,
                m.image,
                m.is_veg
             FROM cart c
             INNER JOIN menu_items m 
                ON c.item_id = m.item_id
             WHERE c.user_id = ?
             ORDER BY c.cart_id DESC";

$stmt = $conn->prepare($cart_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$cart_result = $stmt->get_result();

$grand_total = 0;
$total_quantity = 0;
$cart_items = [];

while ($item = $cart_result->fetch_assoc()) {

    $subtotal = $item['price'] * $item['quantity'];

    $item['subtotal'] = $subtotal;

    $grand_total += $subtotal;
    $total_quantity += $item['quantity'];

    $cart_items[] = $item;
}


/* =========================
   TOAST
========================= */

$cart_toast = null;

if (isset($_SESSION['cart_toast'])) {

    $cart_toast = $_SESSION['cart_toast'];

    unset($_SESSION['cart_toast']);
}

include 'includes/header.php';
?>

<style>

/* =========================
   CART PAGE
========================= */

.cart-page {
    background: #f7f1e8;
    min-height: calc(100vh - 80px);
    padding: 45px 0 70px;
}

.cart-container {
    max-width: 1200px;
    margin: auto;
}

/* Heading */

.cart-heading {
    margin-bottom: 28px;
}

.cart-heading small {
    display: block;
    color: #a66a3f;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 7px;
}

.cart-heading h1 {
    margin: 0;
    color: #3a2418;
    font-family: Georgia, serif;
    font-size: 38px;
    font-weight: 700;
}

.cart-heading p {
    color: #806d61;
    margin-top: 8px;
}

/* Main Layout */

.cart-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 330px;
    gap: 25px;
    align-items: start;
}

/* Cart Card */

.cart-card {
    background: #fffdf9;
    border: 1px solid #eadfd2;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(72, 43, 25, 0.08);
}

/* Cart Item */

.cart-item {
    display: grid;
    grid-template-columns: 105px minmax(0, 1fr) 115px 130px 45px;
    align-items: center;
    gap: 18px;
    padding: 20px;
    border-bottom: 1px solid #eee3d8;
}

.cart-item:last-child {
    border-bottom: none;
}

/* Image */

.cart-item-image {
    width: 105px;
    height: 90px;
    border-radius: 13px;
    overflow: hidden;
    background: #eee4d8;
}

.cart-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Details */

.cart-item-details h3 {
    color: #3d2619;
    font-size: 17px;
    margin: 0 0 7px;
    font-weight: 700;
}

.cart-item-details p {
    color: #8b776a;
    font-size: 13px;
    margin: 0;
    line-height: 1.5;

    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Veg */

.veg-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #438348;
    background: #edf7ed;
    border: 1px solid #cfe7cf;
    border-radius: 20px;
    padding: 4px 8px;
    font-size: 10px;
    font-weight: 700;
    margin-top: 8px;
}

/* Price */

.cart-item-price {
    color: #6b432b;
    font-weight: 700;
    font-size: 16px;
}

/* Quantity */

.quantity-form {
    display: flex;
    align-items: center;
    gap: 7px;
}

.quantity-input {
    width: 48px;
    height: 38px;
    text-align: center;
    border: 1px solid #d8c7b8;
    border-radius: 9px;
    background: #fff;
    color: #3d2619;
    font-weight: 600;
    outline: none;
}

.quantity-input:focus {
    border-color: #9a6847;
}

.update-btn {
    height: 38px;
    border: none;
    background: #5a3826;
    color: #fff;
    border-radius: 9px;
    padding: 0 11px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.25s;
}

.update-btn:hover {
    background: #3e2519;
    transform: translateY(-1px);
}

/* Remove */

.remove-item {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: #a34b42;
    background: #fff1ef;
    border: 1px solid #f1d1cd;
    cursor: pointer;
    transition: 0.25s;
}

.remove-item:hover {
    color: #fff;
    background: #a34b42;
    border-color: #a34b42;
}

/* Summary */

.cart-summary {
    background: #4b3021;
    color: #fff;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 15px 35px rgba(67, 40, 24, 0.18);
    position: sticky;
    top: 100px;
}

.cart-summary h2 {
    font-family: Georgia, serif;
    font-size: 25px;
    margin: 0 0 22px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #e8d9cb;
    font-size: 14px;
    margin-bottom: 13px;
}

.summary-row strong {
    color: #fff;
}

.summary-divider {
    border-top: 1px solid rgba(255,255,255,0.16);
    margin: 18px 0;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.summary-total span {
    color: #e7d6c7;
    font-size: 15px;
}

.summary-total strong {
    color: #f2c078;
    font-size: 25px;
}

.checkout-btn {
    width: 100%;
    margin-top: 23px;
    background: #d39a57;
    color: #fff;
    border: none;
    border-radius: 11px;
    padding: 13px 18px;
    text-align: center;
    text-decoration: none;
    font-weight: 700;
    font-size: 14px;
    display: block;
    transition: 0.25s;
}

.checkout-btn:hover {
    background: #e1aa69;
    color: #fff;
    transform: translateY(-2px);
}

.continue-btn {
    width: 100%;
    margin-top: 11px;
    background: transparent;
    color: #ead9cb;
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 11px;
    padding: 11px 18px;
    text-align: center;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: block;
    transition: 0.25s;
}

.continue-btn:hover {
    background: rgba(255,255,255,0.08);
    color: #fff;
}

/* Empty Cart */

.empty-cart {
    background: #fffdf9;
    border: 1px solid #eadfd2;
    border-radius: 20px;
    text-align: center;
    padding: 65px 25px;
    box-shadow: 0 12px 35px rgba(72, 43, 25, 0.07);
}

.empty-cart-icon {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: #f0e4d7;
    color: #795035;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 31px;
}

.empty-cart h2 {
    font-family: Georgia, serif;
    color: #3d2619;
    font-size: 27px;
    margin-bottom: 8px;
}

.empty-cart p {
    color: #8b776a;
    margin-bottom: 22px;
}

.menu-btn {
    display: inline-block;
    background: #5a3826;
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    padding: 11px 23px;
    font-size: 13px;
    font-weight: 700;
    transition: 0.25s;
}

.menu-btn:hover {
    background: #3e2519;
    color: #fff;
    transform: translateY(-2px);
}


/* =========================
   SUCCESS / ERROR TOAST
========================= */

.cart-toast {
    position: fixed;
    top: 95px;
    right: 25px;
    width: 350px;
    max-width: calc(100vw - 40px);
    background: #fffdf9;
    border: 1px solid #e5d6c8;
    border-radius: 15px;
    box-shadow: 0 15px 45px rgba(50, 30, 20, 0.18);
    padding: 15px 17px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    z-index: 9999;
    animation: toastSlide 0.35s ease;
}

.cart-toast.hide {
    animation: toastHide 0.35s ease forwards;
}

.toast-icon {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.cart-toast.success .toast-icon {
    background: #e9f5e9;
    color: #4d8a50;
}

.cart-toast.error .toast-icon {
    background: #fcebea;
    color: #a34b42;
}

.toast-content {
    flex: 1;
}

.toast-content strong {
    display: block;
    color: #3d2619;
    font-size: 14px;
    margin-bottom: 3px;
}

.toast-content span {
    display: block;
    color: #806d61;
    font-size: 12px;
    line-height: 1.45;
}

.toast-close {
    border: none;
    background: transparent;
    color: #9a897d;
    font-size: 18px;
    cursor: pointer;
    padding: 0;
    line-height: 1;
}

.toast-close:hover {
    color: #4b3021;
}

@keyframes toastSlide {
    from {
        opacity: 0;
        transform: translateX(35px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes toastHide {
    to {
        opacity: 0;
        transform: translateX(35px);
    }
}


/* =========================
   CUSTOM CONFIRM MODAL
========================= */

.remove-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(35, 22, 15, 0.62);
    backdrop-filter: blur(5px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    z-index: 10000;
}

.remove-modal-overlay.show {
    display: flex;
}

.remove-modal {
    width: 100%;
    max-width: 410px;
    background: #fffdf9;
    border-radius: 20px;
    padding: 28px;
    text-align: center;
    box-shadow: 0 25px 70px rgba(20, 10, 5, 0.3);
    animation: modalPop 0.25s ease;
}

@keyframes modalPop {
    from {
        opacity: 0;
        transform: scale(0.92) translateY(10px);
    }

    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.remove-modal-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    margin: 0 auto 18px;
    background: #fff0ed;
    color: #a34b42;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 27px;
}

.remove-modal h2 {
    margin: 0 0 8px;
    color: #3d2619;
    font-family: Georgia, serif;
    font-size: 25px;
}

.remove-modal p {
    color: #806d61;
    font-size: 14px;
    line-height: 1.55;
    margin: 0 auto 24px;
    max-width: 320px;
}

.remove-modal-buttons {
    display: flex;
    gap: 10px;
}

.modal-cancel,
.modal-remove {
    flex: 1;
    border-radius: 10px;
    padding: 12px 15px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.25s;
}

.modal-cancel {
    background: #f1e7dd;
    color: #5a3826;
    border: 1px solid #dfd0c2;
}

.modal-cancel:hover {
    background: #e7dacd;
}

.modal-remove {
    background: #9d4c43;
    color: #fff;
    border: 1px solid #9d4c43;
}

.modal-remove:hover {
    background: #813b34;
    border-color: #813b34;
}


/* =========================
   RESPONSIVE
========================= */

@media (max-width: 1050px) {

    .cart-item {
        grid-template-columns: 90px minmax(0, 1fr) 90px 115px 40px;
        gap: 12px;
    }

    .cart-item-image {
        width: 90px;
        height: 82px;
    }
}

@media (max-width: 900px) {

    .cart-layout {
        grid-template-columns: 1fr;
    }

    .cart-summary {
        position: static;
    }
}

@media (max-width: 700px) {

    .cart-page {
        padding: 30px 12px 50px;
    }

    .cart-heading h1 {
        font-size: 31px;
    }

    .cart-item {
        grid-template-columns: 75px 1fr 35px;
        gap: 13px;
        padding: 16px;
    }

    .cart-item-image {
        width: 75px;
        height: 70px;
    }

    .cart-item-details h3 {
        font-size: 15px;
    }

    .cart-item-price {
        display: none;
    }

    .quantity-form {
        grid-column: 2 / 3;
        margin-top: -3px;
    }

    .remove-item {
        grid-column: 3;
        grid-row: 1;
    }

    .quantity-input {
        width: 48px;
    }

    .cart-toast {
        top: 80px;
        right: 15px;
        width: calc(100vw - 30px);
    }
}

@media (max-width: 480px) {

    .cart-heading h1 {
        font-size: 28px;
    }

    .cart-item {
        grid-template-columns: 65px 1fr 32px;
    }

    .cart-item-image {
        width: 65px;
        height: 62px;
    }

    .update-btn {
        padding: 0 9px;
        font-size: 10px;
    }

    .remove-modal {
        padding: 23px 18px;
    }

    .remove-modal-buttons {
        flex-direction: column-reverse;
    }
}

</style>


<div class="cart-page">

    <div class="container cart-container">

        <div class="cart-heading">

            <small>Your Selection</small>

            <h1>My Cart</h1>

            <p>
                Review your delicious choices before placing your order.
            </p>

        </div>


        <?php if (count($cart_items) > 0): ?>

            <div class="cart-layout">

                <!-- =========================
                     CART ITEMS
                ========================= -->

                <div class="cart-card">

                    <?php foreach ($cart_items as $item): ?>

                        <div class="cart-item">

                            <!-- IMAGE -->

                            <div class="cart-item-image">

                                <?php
                                $image_path = '';

                                if (!empty($item['image'])) {
                                    $image_path = '/360degree/uploads/menu-images/' . $item['image'];
                                }
                                ?>

                                <?php if (!empty($image_path)): ?>

                                    <img
                                        src="<?php echo htmlspecialchars($image_path); ?>"
                                        alt="<?php echo htmlspecialchars($item['item_name']); ?>"
                                        onerror="this.style.display='none';"
                                    >

                                <?php else: ?>

                                    <div style="
                                        width:100%;
                                        height:100%;
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                        color:#806d61;
                                        font-size:25px;
                                    ">
                                        <i class="bi bi-cup-hot-fill"></i>
                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- DETAILS -->

                            <div class="cart-item-details">

                                <h3>
                                    <?php echo htmlspecialchars($item['item_name']); ?>
                                </h3>

                                <p>
                                    <?php
                                    echo htmlspecialchars(
                                        !empty($item['description'])
                                            ? $item['description']
                                            : 'Freshly prepared with love.'
                                    );
                                    ?>
                                </p>

                                <?php if (!empty($item['is_veg'])): ?>

                                    <span class="veg-badge">
                                        <i class="bi bi-circle-fill"></i>
                                        Vegetarian
                                    </span>

                                <?php endif; ?>

                            </div>


                            <!-- PRICE -->

                            <div class="cart-item-price">

                                ₹<?php echo number_format($item['price'], 2); ?>

                            </div>


                            <!-- QUANTITY -->

                            <form method="POST" class="quantity-form">

                                <input
                                    type="hidden"
                                    name="cart_id"
                                    value="<?php echo $item['cart_id']; ?>"
                                >

                                <input
                                    type="number"
                                    name="quantity"
                                    value="<?php echo $item['quantity']; ?>"
                                    min="1"
                                    max="20"
                                    class="quantity-input"
                                    required
                                >

                                <button
                                    type="submit"
                                    name="update_cart"
                                    class="update-btn"
                                >
                                    Update
                                </button>

                            </form>


                            <!-- REMOVE -->

                            <a
                                href="cart.php?remove=<?php echo $item['cart_id']; ?>"
                                class="remove-item"
                                title="Remove Item"
                                onclick="openRemoveModal(event, this.href)"
                            >
                                <i class="bi bi-trash3"></i>
                            </a>

                        </div>

                    <?php endforeach; ?>

                </div>


                <!-- =========================
                     SUMMARY
                ========================= -->

                <div class="cart-summary">

                    <h2>Order Summary</h2>

                    <div class="summary-row">

                        <span>Items</span>

                        <strong>
                            <?php echo count($cart_items); ?>
                        </strong>

                    </div>


                    <div class="summary-row">

                        <span>Total Quantity</span>

                        <strong>
                            <?php echo $total_quantity; ?>
                        </strong>

                    </div>


                    <div class="summary-divider"></div>


                    <div class="summary-total">

                        <span>Total</span>

                        <strong>
                            ₹<?php echo number_format($grand_total, 2); ?>
                        </strong>

                    </div>


                    <a
                        href="checkout.php"
                        class="checkout-btn"
                    >
                        Proceed to Checkout
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>


                    <a
                        href="menu.php"
                        class="continue-btn"
                    >
                        <i class="bi bi-arrow-left me-1"></i>
                        Continue Shopping
                    </a>

                </div>

            </div>


        <?php else: ?>


            <!-- =========================
                 EMPTY CART
            ========================= -->

            <div class="empty-cart">

                <div class="empty-cart-icon">

                    <i class="bi bi-bag-heart"></i>

                </div>

                <h2>Your Cart is Empty</h2>

                <p>
                    Looks like you haven't added anything delicious yet.
                </p>

                <a
                    href="menu.php"
                    class="menu-btn"
                >
                    <i class="bi bi-cup-hot me-1"></i>
                    Explore Our Menu
                </a>

            </div>

        <?php endif; ?>

    </div>

</div>


<!-- =========================
     CUSTOM REMOVE MODAL
========================= -->

<div
    class="remove-modal-overlay"
    id="removeModal"
    onclick="closeRemoveModal(event)"
>

    <div
        class="remove-modal"
        onclick="event.stopPropagation()"
    >

        <div class="remove-modal-icon">

            <i class="bi bi-trash3"></i>

        </div>

        <h2>Remove Item?</h2>

        <p>
            Are you sure you want to remove this item from your cart?
            This action cannot be undone.
        </p>


        <div class="remove-modal-buttons">

            <button
                type="button"
                class="modal-cancel"
                onclick="closeRemoveModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="modal-remove"
                onclick="confirmRemove()"
            >
                <i class="bi bi-trash3 me-1"></i>
                Yes, Remove
            </button>

        </div>

    </div>

</div>


<?php if ($cart_toast): ?>

    <div
        class="cart-toast <?php echo $cart_toast['type'] === 'error' ? 'error' : 'success'; ?>"
        id="cartToast"
    >

        <div class="toast-icon">

            <?php if ($cart_toast['type'] === 'error'): ?>

                <i class="bi bi-exclamation-circle-fill"></i>

            <?php else: ?>

                <i class="bi bi-check-circle-fill"></i>

            <?php endif; ?>

        </div>


        <div class="toast-content">

            <strong>
                <?php echo htmlspecialchars($cart_toast['title']); ?>
            </strong>

            <span>
                <?php echo htmlspecialchars($cart_toast['message']); ?>
            </span>

        </div>


        <button
            type="button"
            class="toast-close"
            onclick="closeCartToast()"
        >
            <i class="bi bi-x"></i>
        </button>

    </div>

<?php endif; ?>


<script>

/* =========================
   REMOVE CONFIRMATION
========================= */

let removeTargetUrl = '';

function openRemoveModal(event, url) {

    event.preventDefault();

    removeTargetUrl = url;

    const modal = document.getElementById('removeModal');

    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}


/* =========================
   CANCEL MODAL
========================= */

function closeRemoveModal(event) {

    if (event && event.target !== event.currentTarget) {
        return;
    }

    const modal = document.getElementById('removeModal');

    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    removeTargetUrl = '';
}


/* =========================
   CONFIRM REMOVE
========================= */

function confirmRemove() {

    if (removeTargetUrl !== '') {

        window.location.href = removeTargetUrl;

    }
}


/* =========================
   ESC KEY CLOSE
========================= */

document.addEventListener('keydown', function(event) {

    if (event.key === 'Escape') {

        const modal = document.getElementById('removeModal');

        if (modal && modal.classList.contains('show')) {

            modal.classList.remove('show');

            document.body.style.overflow = '';

            removeTargetUrl = '';

        }
    }

});


/* =========================
   TOAST CLOSE
========================= */

function closeCartToast() {

    const toast = document.getElementById('cartToast');

    if (toast) {

        toast.classList.add('hide');

        setTimeout(function() {

            toast.remove();

        }, 350);

    }

}


/* =========================
   AUTO HIDE TOAST
========================= */

setTimeout(function() {

    closeCartToast();

}, 3500);

</script>


<?php include 'includes/footer.php'; ?>