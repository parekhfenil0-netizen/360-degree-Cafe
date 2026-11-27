<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $code             = strtoupper(sanitize($conn, $_POST['code']));
    $discount_type    = sanitize($conn, $_POST['discount_type']);
    $discount_value   = (float)$_POST['discount_value'];
    $min_order_amount = (float)$_POST['min_order_amount'];
    $valid_from       = sanitize($conn, $_POST['valid_from']);
    $valid_to         = sanitize($conn, $_POST['valid_to']);

    if (empty($code)) {
        $errors[] = "Coupon code is required.";
    }

    if ($discount_value <= 0) {
        $errors[] = "Please enter a valid discount value.";
    }

    if ($discount_type == 'percentage' && $discount_value > 100) {
        $errors[] = "Percentage discount cannot be more than 100%.";
    }

    if ($min_order_amount < 0) {
        $errors[] = "Minimum order amount cannot be negative.";
    }

    if (empty($valid_from) || empty($valid_to)) {
        $errors[] = "Please select validity dates.";
    }

    if (!empty($valid_from) && !empty($valid_to) && strtotime($valid_to) < strtotime($valid_from)) {
        $errors[] = "Valid To date must be after Valid From date.";
    }

    if (empty($errors)) {

        $sql = "INSERT INTO coupons
                (code, discount_type, discount_value, min_order_amount, valid_from, valid_to, status)
                VALUES (?, ?, ?, ?, ?, ?, 'active')";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssddss",
            $code,
            $discount_type,
            $discount_value,
            $min_order_amount,
            $valid_from,
            $valid_to
        );

        if ($stmt->execute()) {

            $_SESSION['coupon_toast'] = 'Coupon added successfully.';

            header("Location: coupons.php");
            exit;

        } else {

            $errors[] = "Coupon code already exists. Try a different code.";
        }

        $stmt->close();
    }
}

include '../includes/admin-header.php';
?>

<style>

/* ==================== PAGE ==================== */

.coupon-add-page {
    width: 100%;
    min-height: calc(100vh - 100px);
}


/* ==================== HEADER ==================== */

.coupon-add-header {
    text-align: center;
    margin-bottom: 22px;
}

.coupon-add-header h1 {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    color: #4b2e1f;
}

.coupon-add-header p {
    margin: 6px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    color: #8d7b70;
}


/* ==================== CARD ==================== */

.coupon-add-card {
    width: 100%;
    max-width: 580px;
    margin: 0 auto;
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 17px;
    padding: 28px;
    box-shadow: 0 8px 25px rgba(75, 46, 31, 0.07);
    transition: 0.25s ease;
}

.coupon-add-card:hover {
    box-shadow: 0 12px 30px rgba(75, 46, 31, 0.10);
}


/* ==================== FORM GROUP ==================== */

.coupon-form-group {
    margin-bottom: 17px;
}

.coupon-form-label {
    display: block;
    margin-bottom: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: #5e493d;
}

.coupon-form-label span {
    color: #b94a48;
}


/* ==================== INPUT ==================== */

.coupon-input,
.coupon-select {
    width: 100%;
    height: 43px;
    padding: 0 13px;
    background: #fdfaf7;
    border: 1px solid #dfd2c8;
    border-radius: 9px;
    outline: none;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    color: #4b2e1f;
    transition: 0.2s ease;
}

.coupon-input::placeholder {
    color: #ad9d93;
}

.coupon-input:focus,
.coupon-select:focus {
    background: #fff;
    border-color: #a87957;
    box-shadow: 0 0 0 3px rgba(168, 121, 87, 0.10);
}


/* ==================== CODE INPUT ==================== */

.coupon-code-input {
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.7px;
}


/* ==================== ROW ==================== */

.coupon-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}


/* ==================== FIELD ICON ==================== */

.coupon-field-wrap {
    position: relative;
}

.coupon-field-wrap .coupon-input,
.coupon-field-wrap .coupon-select {
    padding-left: 38px;
}

.coupon-field-icon {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #9b765b;
    font-size: 13px;
    pointer-events: none;
    z-index: 2;
}


/* ==================== DISCOUNT PREVIEW ==================== */

.coupon-preview {
    margin: 4px 0 20px;
    padding: 15px;
    background: #fcf7f2;
    border: 1px solid #eadfd5;
    border-radius: 11px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.coupon-preview-icon {
    width: 40px;
    height: 40px;
    border-radius: 9px;
    background: #f2e5d8;
    color: #8b5e3c;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.coupon-preview-icon i {
    font-size: 17px;
}

.coupon-preview-text small {
    display: block;
    margin-bottom: 2px;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    color: #9b887d;
}

.coupon-preview-text strong {
    display: block;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    color: #5c4030;
}


/* ==================== ERROR ==================== */

.coupon-error {
    margin-bottom: 20px;
    padding: 13px 15px;
    background: #fdf0ef;
    border: 1px solid #f0d3d1;
    border-radius: 10px;
    color: #a84442;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
}

.coupon-error ul {
    margin: 0;
    padding-left: 18px;
}

.coupon-error li {
    margin: 3px 0;
}


/* ==================== BUTTONS ==================== */

.coupon-form-actions {
    display: flex;
    gap: 10px;
    margin-top: 23px;
}

.coupon-submit-btn,
.coupon-cancel-btn {
    height: 42px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s ease;
    cursor: pointer;
}

.coupon-submit-btn {
    flex: 1;
    border: 1px solid #8b5e3c;
    background: #8b5e3c;
    color: #fff;
}

.coupon-submit-btn:hover {
    background: #6f472d;
    border-color: #6f472d;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 7px 15px rgba(139, 94, 60, 0.20);
}

.coupon-cancel-btn {
    min-width: 105px;
    padding: 0 16px;
    border: 1px solid #dfd2c8;
    background: #f8f3ef;
    color: #735e51;
}

.coupon-cancel-btn:hover {
    background: #eee4dc;
    color: #5b463a;
    transform: translateY(-2px);
}


/* ==================== BACK BUTTON ==================== */

.back-coupons-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: fit-content;
    margin: 20px auto 0;
    padding: 10px 18px;
    background: #f8eee5;
    border: 1px solid #e5d2c1;
    border-radius: 9px;
    color: #8b5e3c;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    transition: 0.2s ease;
}

.back-coupons-btn:hover {
    background: #8b5e3c;
    border-color: #8b5e3c;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(139, 94, 60, 0.15);
}


/* ==================== RESPONSIVE ==================== */

@media (max-width: 650px) {

    .coupon-add-card {
        padding: 22px 18px;
    }

    .coupon-form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .coupon-form-actions {
        flex-direction: column;
    }

    .coupon-cancel-btn {
        width: 100%;
    }

}

</style>


<div class="coupon-add-page">

    <!-- ==================== HEADER ==================== -->

    <div class="coupon-add-header">

        <h1>Add Coupon</h1>

        <p>
            Create a new discount coupon for your café customers.
        </p>

    </div>


    <!-- ==================== CARD ==================== -->

    <div class="coupon-add-card">

        <!-- ==================== ERRORS ==================== -->

        <?php if (!empty($errors)): ?>

            <div class="coupon-error">

                <ul>

                    <?php foreach ($errors as $e): ?>

                        <li>
                            <?php echo htmlspecialchars($e); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <form method="POST" action="coupon-add.php">

            <!-- COUPON CODE -->

            <div class="coupon-form-group">

                <label class="coupon-form-label">
                    Coupon Code <span>*</span>
                </label>

                <div class="coupon-field-wrap">

                    <i class="bi bi-ticket-perforated-fill coupon-field-icon"></i>

                    <input
                        type="text"
                        name="code"
                        class="coupon-input coupon-code-input"
                        placeholder="e.g. WELCOME50"
                        value="<?php echo isset($_POST['code']) ? htmlspecialchars($_POST['code']) : ''; ?>"
                        maxlength="50"
                        required
                    >

                </div>

            </div>


            <!-- DISCOUNT TYPE + VALUE -->

            <div class="coupon-form-row">

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        Discount Type <span>*</span>
                    </label>

                    <div class="coupon-field-wrap">

                        <i class="bi bi-percent coupon-field-icon"></i>

                        <select
                            name="discount_type"
                            id="discountType"
                            class="coupon-select"
                        >

                            <option
                                value="flat"
                                <?php echo (isset($_POST['discount_type']) && $_POST['discount_type'] == 'flat') ? 'selected' : ''; ?>
                            >
                                Flat (₹)
                            </option>

                            <option
                                value="percentage"
                                <?php echo (isset($_POST['discount_type']) && $_POST['discount_type'] == 'percentage') ? 'selected' : ''; ?>
                            >
                                Percentage (%)
                            </option>

                        </select>

                    </div>

                </div>


                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        Discount Value <span>*</span>
                    </label>

                    <div class="coupon-field-wrap">

                        <i class="bi bi-tag-fill coupon-field-icon"></i>

                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            name="discount_value"
                            id="discountValue"
                            class="coupon-input"
                            placeholder="e.g. 50"
                            value="<?php echo isset($_POST['discount_value']) ? htmlspecialchars($_POST['discount_value']) : ''; ?>"
                            required
                        >

                    </div>

                </div>

            </div>


            <!-- MINIMUM ORDER -->

            <div class="coupon-form-group">

                <label class="coupon-form-label">
                    Minimum Order Amount (₹)
                </label>

                <div class="coupon-field-wrap">

                    <i class="bi bi-currency-rupee coupon-field-icon"></i>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="min_order_amount"
                        class="coupon-input"
                        placeholder="e.g. 500"
                        value="<?php echo isset($_POST['min_order_amount']) ? htmlspecialchars($_POST['min_order_amount']) : '0'; ?>"
                    >

                </div>

            </div>


            <!-- VALIDITY -->

            <div class="coupon-form-row">

                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        Valid From <span>*</span>
                    </label>

                    <div class="coupon-field-wrap">

                        <i class="bi bi-calendar-event coupon-field-icon"></i>

                        <input
                            type="date"
                            name="valid_from"
                            class="coupon-input"
                            value="<?php echo isset($_POST['valid_from']) ? htmlspecialchars($_POST['valid_from']) : ''; ?>"
                            required
                        >

                    </div>

                </div>


                <div class="coupon-form-group">

                    <label class="coupon-form-label">
                        Valid To <span>*</span>
                    </label>

                    <div class="coupon-field-wrap">

                        <i class="bi bi-calendar-check coupon-field-icon"></i>

                        <input
                            type="date"
                            name="valid_to"
                            class="coupon-input"
                            value="<?php echo isset($_POST['valid_to']) ? htmlspecialchars($_POST['valid_to']) : ''; ?>"
                            required
                        >

                    </div>

                </div>

            </div>


            <!-- PREVIEW -->

            <div class="coupon-preview">

                <div class="coupon-preview-icon">

                    <i class="bi bi-ticket-perforated-fill"></i>

                </div>

                <div class="coupon-preview-text">

                    <small>Coupon Preview</small>

                    <strong id="couponPreview">
                        Your coupon will appear here
                    </strong>

                </div>

            </div>


            <!-- BUTTONS -->

            <div class="coupon-form-actions">

                <button
                    type="submit"
                    class="coupon-submit-btn"
                >

                    <i class="bi bi-plus-lg"></i>

                    Add Coupon

                </button>


                <a
                    href="coupons.php"
                    class="coupon-cancel-btn"
                >

                    <i class="bi bi-x-lg"></i>

                    Cancel

                </a>

            </div>

        </form>

    </div>


    <!-- ==================== BACK ==================== -->

    <a
        href="coupons.php"
        class="back-coupons-btn"
    >

        <i class="bi bi-arrow-left"></i>

        Back to Coupons

    </a>

</div>


<script>

const couponCode = document.querySelector('.coupon-code-input');
const discountType = document.getElementById('discountType');
const discountValue = document.getElementById('discountValue');
const couponPreview = document.getElementById('couponPreview');


function updateCouponPreview() {

    const code = couponCode.value.trim().toUpperCase();
    const value = discountValue.value;
    const type = discountType.value;

    if (code === '') {

        couponPreview.textContent =
            'Your coupon will appear here';

        return;
    }

    if (value === '') {

        couponPreview.textContent =
            code;

        return;
    }

    if (type === 'percentage') {

        couponPreview.textContent =
            code + ' • ' + value + '% OFF';

    } else {

        couponPreview.textContent =
            code + ' • ₹' + value + ' OFF';
    }
}


couponCode.addEventListener('input', updateCouponPreview);
discountType.addEventListener('change', updateCouponPreview);
discountValue.addEventListener('input', updateCouponPreview);

updateCouponPreview();

</script>


<?php include '../includes/admin-footer.php'; ?>