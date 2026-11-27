<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

// ---------- DELETE ITEM ----------
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM menu_items WHERE item_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['menu_toast'] = 'Menu item deleted successfully.';

    header("Location: menu-items.php");
    exit;
}

// ---------- TOGGLE AVAILABILITY ----------
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];

    $conn->query("
        UPDATE menu_items
        SET is_available = NOT is_available
        WHERE item_id = $id
    ");

    $_SESSION['menu_toast'] = 'Item availability updated successfully.';

    header("Location: menu-items.php");
    exit;
}

// ---------- GET MENU ITEMS ----------
$sql = "SELECT m.*, c.category_name
        FROM menu_items m
        LEFT JOIN categories c
        ON m.category_id = c.category_id
        ORDER BY m.item_id DESC";

$items = $conn->query($sql);

// ---------- COUNTS ----------
$totalItems = 0;
$availableItems = 0;
$unavailableItems = 0;

$countResult = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(is_available = 1) AS available,
        SUM(is_available = 0) AS unavailable
    FROM menu_items
");

if ($countResult) {
    $counts = $countResult->fetch_assoc();

    $totalItems = $counts['total'];
    $availableItems = $counts['available'];
    $unavailableItems = $counts['unavailable'];
}

include '../includes/admin-header.php';
?>

<style>

    /* =========================
       MENU PAGE
    ========================= */

    .menu-page {
        width: 100%;
    }

    /* =========================
       HEADER
    ========================= */

    .menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .menu-title {
        margin: 0;
        font-family: 'DM Serif Display', serif;
        font-size: 30px;
        color: #4b2e1f;
    }

    .menu-subtitle {
        margin: 5px 0 0;
        color: #8d7666;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
    }

    .add-item-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        background: #8b5e3c;
        color: #fff;
        border-radius: 9px;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .add-item-btn:hover {
        background: #6f472d;
        color: #fff;
        transform: translateY(-1px);
    }

    .add-item-btn i {
        font-size: 13px;
    }

    /* =========================
       STATS
    ========================= */

    .menu-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .menu-stat-card {
        background: #fff;
        border: 1px solid #eadfd5;
        border-radius: 14px;
        padding: 17px 19px;
        display: flex;
        align-items: center;
        gap: 13px;
        transition: 0.2s ease;
    }

    .menu-stat-card:hover {
        box-shadow: 0 7px 18px rgba(75, 46, 31, 0.08);
        border-color: #dcc8b8;
    }

    .menu-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .total-icon {
        background: #f5eadf;
        color: #8b5e3c;
    }

    .available-icon {
        background: #edf7ef;
        color: #4f8a5b;
    }

    .unavailable-icon {
        background: #f2f0ee;
        color: #80766f;
    }

    .menu-stat-label {
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        color: #967f70;
        margin-bottom: 2px;
    }

    .menu-stat-number {
        font-family: 'Poppins', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #4b2e1f;
    }

    /* =========================
       TABLE CARD
    ========================= */

    .menu-card {
        background: #fff;
        border: 1px solid #eadfd5;
        border-radius: 15px;
        overflow: hidden;
    }

    .menu-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #eee3da;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .menu-card-title {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: #4b2e1f;
    }

    .menu-count {
        background: #f8eee5;
        color: #8b5e3c;
        border-radius: 20px;
        padding: 5px 11px;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
    }

    .menu-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .menu-table {
        width: 100%;
        min-width: 1000px;
        margin: 0;
        border-collapse: collapse;
    }

    .menu-table thead th {
        background: #fcf8f4;
        color: #8b7464;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 13px 16px;
        border-bottom: 1px solid #eee3da;
        white-space: nowrap;
    }

    .menu-table tbody td {
        padding: 11px 16px;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: #665247;
        border-bottom: 1px solid #f1e9e2;
        vertical-align: middle;
        white-space: nowrap;
    }

    .menu-table tbody tr {
        transition: background 0.2s ease;
    }

    .menu-table tbody tr:hover {
        background: #fdf9f5;
    }

    .menu-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* =========================
       IMAGE
    ========================= */

    .menu-image {
        width: 62px;
        height: 62px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #eadfd5;
        display: block;
    }

    /* =========================
       NAME
    ========================= */

    .item-name {
        color: #4b2e1f;
        font-size: 14px;
        font-weight: 600;
    }

    .category-name {
        color: #77665b;
        font-size: 11px;
    }

    /* =========================
       PRICE
    ========================= */

    .item-price {
        color: #8b5e3c;
        font-size: 13px;
        font-weight: 700;
    }

    /* =========================
       TYPE
    ========================= */

    .food-type {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
    }

    .veg-type {
        background: #edf7ef;
        color: #4f8a5b;
    }

    .nonveg-type {
        background: #fdf0ef;
        color: #b94a48;
    }

    .food-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    /* =========================
       AVAILABLE
    ========================= */

    .availability-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 105px;
        padding: 8px 13px;
        border-radius: 20px;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .available-status {
        background: #edf7ef;
        color: #4f8a5b;
    }

    .available-status:hover {
        background: #4f8a5b;
        color: #fff;
    }

    .unavailable-status {
        background: #f2f0ee;
        color: #80766f;
    }

    .unavailable-status:hover {
        background: #80766f;
        color: #fff;
    }

    /* =========================
       ACTION BUTTONS
    ========================= */

    .menu-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .menu-action {
        height: 36px;
        padding: 0 12px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
        border: 1px solid transparent;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .menu-action i {
        font-size: 13px;
    }

    .edit-action {
        color: #8b5e3c;
        background: #f8eee5;
        border-color: #ead8c8;
    }

    .edit-action:hover {
        background: #8b5e3c;
        color: #fff;
    }

    .delete-action {
        color: #b94a48;
        background: #fdf0ef;
        border-color: #f1d3d1;
    }

    .delete-action:hover {
        background: #b94a48;
        color: #fff;
    }

    /* =========================
       BACK BUTTON
    ========================= */

    .back-dashboard {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 18px;
        padding: 9px 14px;
        border: 1px solid #dccfc5;
        border-radius: 9px;
        color: #6d5749;
        background: #fff;
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 600;
        transition: 0.2s ease;
    }

    .back-dashboard:hover {
        background: #f8eee5;
        color: #8b5e3c;
        border-color: #d5bda9;
    }

    /* =========================
       DELETE MODAL
    ========================= */

    .menu-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(46, 29, 20, 0.45);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        padding: 20px;
    }

    .menu-modal-overlay.show {
        display: flex;
    }

    .menu-modal {
        width: 100%;
        max-width: 400px;
        background: #fff;
        border-radius: 17px;
        padding: 28px;
        text-align: center;
        box-shadow: 0 20px 50px rgba(50, 30, 20, 0.2);
        animation: modalShow 0.2s ease;
    }

    @keyframes modalShow {
        from {
            opacity: 0;
            transform: scale(0.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .modal-icon {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: #fdf0ef;
        color: #b94a48;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 22px;
    }

    .modal-title {
        margin: 0 0 7px;
        font-family: 'DM Serif Display', serif;
        color: #4b2e1f;
        font-size: 23px;
    }

    .modal-text {
        margin: 0 0 22px;
        color: #806e62;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        line-height: 1.6;
    }

    .modal-buttons {
        display: flex;
        gap: 10px;
    }

    .modal-btn {
        flex: 1;
        height: 40px;
        border-radius: 9px;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .cancel-modal {
        background: #fff;
        color: #6d5749;
        border: 1px solid #d9ccc2;
    }

    .cancel-modal:hover {
        background: #f7f1ec;
    }

    .confirm-modal {
        background: #b94a48;
        color: #fff;
        border: 1px solid #b94a48;
    }

    .confirm-modal:hover {
        background: #9f3d3b;
    }

    /* =========================
       TOAST
    ========================= */

    .menu-toast {
        position: fixed;
        top: 85px;
        right: 25px;
        z-index: 10000;
        background: #fff;
        border: 1px solid #dfd1c6;
        border-left: 4px solid #8b5e3c;
        border-radius: 10px;
        padding: 12px 17px;
        min-width: 270px;
        box-shadow: 0 10px 30px rgba(55, 35, 24, 0.13);
        color: #5c473a;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        font-weight: 500;
        animation: toastIn 0.25s ease;
    }

    @keyframes toastIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 900px) {

        .menu-stats {
            grid-template-columns: 1fr;
        }

    }

    @media (max-width: 600px) {

        .menu-title {
            font-size: 25px;
        }

        .menu-header {
            align-items: flex-start;
            gap: 15px;
        }

        .add-item-btn {
            padding: 9px 12px;
        }

        .menu-card-header {
            padding: 14px;
        }

        .menu-modal {
            padding: 23px;
        }

    }

</style>


<div class="menu-page">

    <!-- =========================
         PAGE HEADER
    ========================= -->

    <div class="menu-header">

        <div>
            <h2 class="menu-title">Menu Items</h2>

            <p class="menu-subtitle">
                Manage your café menu, prices and item availability.
            </p>
        </div>

        <a href="menu-item-add.php" class="add-item-btn">
            <i class="bi bi-plus-lg"></i>
            Add Item
        </a>

    </div>


    <!-- =========================
         STATS
    ========================= -->

    <div class="menu-stats">

        <div class="menu-stat-card">

            <div class="menu-stat-icon total-icon">
                <i class="bi bi-grid-fill"></i>
            </div>

            <div>

                <div class="menu-stat-label">
                    TOTAL ITEMS
                </div>

                <div class="menu-stat-number">
                    <?php echo $totalItems; ?>
                </div>

            </div>

        </div>


        <div class="menu-stat-card">

            <div class="menu-stat-icon available-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <div>

                <div class="menu-stat-label">
                    AVAILABLE
                </div>

                <div class="menu-stat-number">
                    <?php echo $availableItems; ?>
                </div>

            </div>

        </div>


        <div class="menu-stat-card">

            <div class="menu-stat-icon unavailable-icon">
                <i class="bi bi-x-circle-fill"></i>
            </div>

            <div>

                <div class="menu-stat-label">
                    UNAVAILABLE
                </div>

                <div class="menu-stat-number">
                    <?php echo $unavailableItems; ?>
                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         MENU TABLE
    ========================= -->

    <div class="menu-card">

        <div class="menu-card-header">

            <h3 class="menu-card-title">
                All Menu Items
            </h3>

            <span class="menu-count">
                <?php echo $totalItems; ?> Items
            </span>

        </div>


        <div class="menu-table-wrap">

            <table class="menu-table">

                <thead>

                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Type</th>
                        <th>Available</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                    <?php if ($items && $items->num_rows > 0): ?>

                        <?php while ($item = $items->fetch_assoc()): ?>

                            <tr>

                                <!-- IMAGE -->

                                <td>

                                    <img
                                        src="<?php
                                        echo !empty($item['image'])
                                            ? '../uploads/menu-images/' . htmlspecialchars($item['image'])
                                            : '../assets/images/no-image.png';
                                        ?>"
                                        class="menu-image"
                                        alt="<?php echo htmlspecialchars($item['item_name']); ?>"
                                    >

                                </td>


                                <!-- NAME -->

                                <td>

                                    <div class="item-name">
                                        <?php echo htmlspecialchars($item['item_name']); ?>
                                    </div>

                                </td>


                                <!-- CATEGORY -->

                                <td>

                                    <div class="category-name">
                                        <?php
                                        echo htmlspecialchars(
                                            $item['category_name'] ?? 'N/A'
                                        );
                                        ?>
                                    </div>

                                </td>


                                <!-- PRICE -->

                                <td>

                                    <div class="item-price">
                                        <?php echo formatPrice($item['price']); ?>
                                    </div>

                                </td>


                                <!-- TYPE -->

                                <td>

                                    <?php if ($item['is_veg'] == 'veg'): ?>

                                        <span class="food-type veg-type">
                                            <span class="food-dot"></span>
                                            Veg
                                        </span>

                                    <?php else: ?>

                                        <span class="food-type nonveg-type">
                                            <span class="food-dot"></span>
                                            Non-Veg
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- AVAILABILITY -->

                                <td>

                                    <a
                                        href="menu-items.php?toggle=<?php echo $item['item_id']; ?>"
                                        class="availability-btn <?php
                                        echo $item['is_available']
                                            ? 'available-status'
                                            : 'unavailable-status';
                                        ?>"
                                    >

                                        <?php if ($item['is_available']): ?>

                                            <i class="bi bi-check-circle me-1"></i>
                                            Available

                                        <?php else: ?>

                                            <i class="bi bi-x-circle me-1"></i>
                                            Unavailable

                                        <?php endif; ?>

                                    </a>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <div class="menu-actions">

                                        <a
                                            href="menu-item-edit.php?id=<?php echo $item['item_id']; ?>"
                                            class="menu-action edit-action"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                            Edit
                                        </a>


                                        <button
                                            type="button"
                                            class="menu-action delete-action"
                                            onclick="openDeleteModal(<?php echo $item['item_id']; ?>)"
                                        >
                                            <i class="bi bi-trash3-fill"></i>
                                            Delete
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="7"
                                style="
                                    text-align:center;
                                    padding:40px;
                                    color:#8d7666;
                                "
                            >

                                <i
                                    class="bi bi-inbox"
                                    style="
                                        display:block;
                                        font-size:30px;
                                        margin-bottom:8px;
                                    "
                                ></i>

                                No menu items found.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <!-- BACK -->

    <a href="dashboard.php" class="back-dashboard">

        <i class="bi bi-arrow-left"></i>

        Back to Dashboard

    </a>

</div>


<!-- =========================
     DELETE MODAL
========================= -->

<div class="menu-modal-overlay" id="deleteModal">

    <div class="menu-modal">

        <div class="modal-icon">
            <i class="bi bi-trash3-fill"></i>
        </div>

        <h3 class="modal-title">
            Delete Menu Item
        </h3>

        <p class="modal-text">
            Are you sure you want to delete this menu item?
            This action cannot be undone.
        </p>

        <div class="modal-buttons">

            <button
                type="button"
                class="modal-btn cancel-modal"
                onclick="closeDeleteModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="modal-btn confirm-modal"
                onclick="confirmDelete()"
            >
                Delete
            </button>

        </div>

    </div>

</div>


<!-- =========================
     TOAST
========================= -->

<?php if (isset($_SESSION['menu_toast'])): ?>

    <div class="menu-toast" id="menuToast">

        <i class="bi bi-check-circle-fill"></i>

        <?php echo htmlspecialchars($_SESSION['menu_toast']); ?>

    </div>

    <?php unset($_SESSION['menu_toast']); ?>

<?php endif; ?>


<script>

let selectedItemId = null;


/* =========================
   OPEN DELETE MODAL
========================= */

function openDeleteModal(id) {

    selectedItemId = id;

    document
        .getElementById("deleteModal")
        .classList
        .add("show");

}


/* =========================
   CLOSE DELETE MODAL
========================= */

function closeDeleteModal() {

    selectedItemId = null;

    document
        .getElementById("deleteModal")
        .classList
        .remove("show");

}


/* =========================
   CONFIRM DELETE
========================= */

function confirmDelete() {

    if (selectedItemId) {

        window.location.href =
            "menu-items.php?delete=" + selectedItemId;

    }

}


/* =========================
   CLOSE WHEN CLICK OUTSIDE
========================= */

document
    .getElementById("deleteModal")
    .addEventListener("click", function(e) {

        if (e.target === this) {

            closeDeleteModal();

        }

    });


/* =========================
   TOAST AUTO HIDE
========================= */

setTimeout(function() {

    const toast =
        document.getElementById("menuToast");

    if (toast) {

        toast.style.opacity = "0";
        toast.style.transform =
            "translateX(20px)";

        setTimeout(function() {

            toast.remove();

        }, 300);

    }

}, 3000);

</script>


<?php include '../includes/admin-footer.php'; ?>