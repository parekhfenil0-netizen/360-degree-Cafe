<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

// ---------- DELETE CATEGORY ----------
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM categories WHERE category_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['category_toast'] = 'Category deleted successfully.';

    header("Location: categories.php");
    exit;
}


// ---------- TOGGLE STATUS ----------
if (isset($_GET['toggle'])) {

    $id = (int)$_GET['toggle'];

    $conn->query("
        UPDATE categories
        SET status = IF(status='active','inactive','active')
        WHERE category_id = $id
    ");

    $_SESSION['category_toast'] = 'Category status updated successfully.';

    header("Location: categories.php");
    exit;
}


// ---------- GET CATEGORIES ----------
$categories = $conn->query("
    SELECT *
    FROM categories
    ORDER BY category_id DESC
");


// ---------- COUNTS ----------
$totalCategories = 0;
$activeCategories = 0;
$inactiveCategories = 0;

$countResult = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'active') AS active,
        SUM(status = 'inactive') AS inactive
    FROM categories
");

if ($countResult) {

    $counts = $countResult->fetch_assoc();

    $totalCategories = $counts['total'];
    $activeCategories = $counts['active'];
    $inactiveCategories = $counts['inactive'];
}


include '../includes/admin-header.php';
?>

<style>

    /* =========================
       PAGE
    ========================= */

    .category-page {
        width: 100%;
    }


    /* =========================
       HEADER
    ========================= */

    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .category-title {
        margin: 0;
        font-family: 'DM Serif Display', serif;
        font-size: 30px;
        color: #4b2e1f;
    }

    .category-subtitle {
        margin: 5px 0 0;
        color: #8d7666;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
    }

    .add-category-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    .add-category-btn:hover {
        background: #6f472d;
        color: #fff;
        transform: translateY(-1px);
    }

    .add-category-btn i {
        font-size: 13px;
    }


    /* =========================
       STATS
    ========================= */

    .category-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .category-stat-card {
        background: #fff;
        border: 1px solid #eadfd5;
        border-radius: 14px;
        padding: 17px 19px;
        display: flex;
        align-items: center;
        gap: 13px;
        transition: 0.2s ease;
    }

    .category-stat-card:hover {
        box-shadow: 0 7px 18px rgba(75, 46, 31, 0.08);
        border-color: #dcc8b8;
    }

    .category-stat-icon {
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

    .active-icon {
        background: #edf7ef;
        color: #4f8a5b;
    }

    .inactive-icon {
        background: #f2f0ee;
        color: #80766f;
    }

    .category-stat-label {
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        color: #967f70;
        margin-bottom: 2px;
    }

    .category-stat-number {
        font-family: 'Poppins', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #4b2e1f;
    }


    /* =========================
       TABLE CARD
    ========================= */

    .category-card {
        background: #fff;
        border: 1px solid #eadfd5;
        border-radius: 15px;
        overflow: hidden;
    }

    .category-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #eee3da;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .category-card-title {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: #4b2e1f;
    }

    .category-count {
        background: #f8eee5;
        color: #8b5e3c;
        border-radius: 20px;
        padding: 5px 11px;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
    }

    .category-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
        margin: 0;
    }

    .category-table thead th {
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

    .category-table tbody td {
        padding: 11px 16px;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        color: #665247;
        border-bottom: 1px solid #f1e9e2;
        vertical-align: middle;
        white-space: nowrap;
    }

    .category-table tbody tr {
        transition: background 0.2s ease;
    }

    .category-table tbody tr:hover {
        background: #fdf9f5;
    }

    .category-table tbody tr:last-child td {
        border-bottom: none;
    }


    /* =========================
       IMAGE
    ========================= */

    .category-image {
        width: 62px;
        height: 62px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eadfd5;
        display: block;
    }


    /* =========================
       NAME
    ========================= */

    .category-name {
        color: #4b2e1f;
        font-size: 14px;
        font-weight: 600;
    }


    /* =========================
       STATUS
    ========================= */

    .category-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 105px;
        padding: 8px 13px;
        border-radius: 20px;
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
        text-decoration: none;
    }

    .active-status {
        background: #edf7ef;
        color: #4f8a5b;
    }

    .active-status:hover {
        background: #4f8a5b;
        color: #fff;
    }

    .inactive-status {
        background: #f2f0ee;
        color: #80766f;
    }

    .inactive-status:hover {
        background: #80766f;
        color: #fff;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }


    /* =========================
       ACTIONS
    ========================= */

    .category-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-action {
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

    .category-action i {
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
       BACK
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

    .category-modal-overlay {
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

    .category-modal-overlay.show {
        display: flex;
    }

    .category-modal {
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

    .category-toast {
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
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 900px) {

        .category-stats {
            grid-template-columns: 1fr;
        }

    }

    @media (max-width: 600px) {

        .category-title {
            font-size: 25px;
        }

        .category-header {
            align-items: flex-start;
            gap: 15px;
        }

        .category-card-header {
            padding: 14px;
        }

        .category-modal {
            padding: 23px;
        }

    }

</style>


<div class="category-page">

    <!-- HEADER -->

    <div class="category-header">

        <div>

            <h2 class="category-title">
                Categories
            </h2>

            <p class="category-subtitle">
                Manage your café food categories.
            </p>

        </div>

        <a href="category-add.php" class="add-category-btn">
            <i class="bi bi-plus-lg"></i>
            Add Category
        </a>

    </div>


    <!-- STATS -->

    <div class="category-stats">

        <div class="category-stat-card">

            <div class="category-stat-icon total-icon">
                <i class="bi bi-grid-fill"></i>
            </div>

            <div>

                <div class="category-stat-label">
                    TOTAL CATEGORIES
                </div>

                <div class="category-stat-number">
                    <?php echo $totalCategories; ?>
                </div>

            </div>

        </div>


        <div class="category-stat-card">

            <div class="category-stat-icon active-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <div>

                <div class="category-stat-label">
                    ACTIVE
                </div>

                <div class="category-stat-number">
                    <?php echo $activeCategories; ?>
                </div>

            </div>

        </div>


        <div class="category-stat-card">

            <div class="category-stat-icon inactive-icon">
                <i class="bi bi-x-circle-fill"></i>
            </div>

            <div>

                <div class="category-stat-label">
                    INACTIVE
                </div>

                <div class="category-stat-number">
                    <?php echo $inactiveCategories; ?>
                </div>

            </div>

        </div>

    </div>


    <!-- TABLE -->

    <div class="category-card">

        <div class="category-card-header">

            <h3 class="category-card-title">
                All Categories
            </h3>

            <span class="category-count">
                <?php echo $totalCategories; ?> Categories
            </span>

        </div>


        <div class="category-table-wrap">

            <table class="category-table">

                <thead>

                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>


                <tbody>

                    <?php if ($categories && $categories->num_rows > 0): ?>

                        <?php while ($category = $categories->fetch_assoc()): ?>

                            <tr>

                                <!-- IMAGE -->

                                <td>

                                    <img
                                        src="<?php
                                        echo !empty($category['category_image'])
                                            ? '../uploads/menu-images/' . htmlspecialchars($category['category_image'])
                                            : '../assets/images/no-image.png';
                                        ?>"
                                        class="category-image"
                                        alt="<?php echo htmlspecialchars($category['category_name']); ?>"
                                    >

                                </td>


                                <!-- NAME -->

                                <td>

                                    <div class="category-name">
                                        <?php echo htmlspecialchars($category['category_name']); ?>
                                    </div>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <a
                                        href="categories.php?toggle=<?php echo $category['category_id']; ?>"
                                        class="category-status <?php
                                        echo $category['status'] == 'active'
                                            ? 'active-status'
                                            : 'inactive-status';
                                        ?>"
                                    >

                                        <span class="status-dot"></span>

                                        <?php
                                        echo $category['status'] == 'active'
                                            ? 'Active'
                                            : 'Inactive';
                                        ?>

                                    </a>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <div class="category-actions">

                                        <!-- EDIT -->
                                        <a
                                            href="category-edit.php?id=<?php echo $category['category_id']; ?>"
                                            class="category-action edit-action"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                            Edit
                                        </a>


                                        <!-- DELETE -->
                                        <button
                                            type="button"
                                            class="category-action delete-action"
                                            onclick="openCategoryDeleteModal(<?php echo $category['category_id']; ?>)"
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
                                colspan="4"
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

                                No categories found.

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

<div
    class="category-modal-overlay"
    id="categoryDeleteModal"
>

    <div class="category-modal">

        <div class="modal-icon">

            <i class="bi bi-trash3-fill"></i>

        </div>

        <h3 class="modal-title">
            Delete Category
        </h3>

        <p class="modal-text">
            Are you sure you want to delete this category?
            This action cannot be undone.
        </p>

        <div class="modal-buttons">

            <button
                type="button"
                class="modal-btn cancel-modal"
                onclick="closeCategoryDeleteModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="modal-btn confirm-modal"
                onclick="confirmCategoryDelete()"
            >
                Delete
            </button>

        </div>

    </div>

</div>


<!-- =========================
     TOAST
========================= -->

<?php if (isset($_SESSION['category_toast'])): ?>

    <div
        class="category-toast"
        id="categoryToast"
    >

        <i class="bi bi-check-circle-fill"></i>

        <?php echo htmlspecialchars($_SESSION['category_toast']); ?>

    </div>

    <?php unset($_SESSION['category_toast']); ?>

<?php endif; ?>


<script>

let selectedCategoryId = null;


// ---------- OPEN MODAL ----------

function openCategoryDeleteModal(id) {

    selectedCategoryId = id;

    document
        .getElementById("categoryDeleteModal")
        .classList
        .add("show");
}


// ---------- CLOSE MODAL ----------

function closeCategoryDeleteModal() {

    selectedCategoryId = null;

    document
        .getElementById("categoryDeleteModal")
        .classList
        .remove("show");
}


// ---------- CONFIRM DELETE ----------

function confirmCategoryDelete() {

    if (selectedCategoryId) {

        window.location.href =
            "categories.php?delete=" + selectedCategoryId;

    }

}


// ---------- CLICK OUTSIDE ----------

document
    .getElementById("categoryDeleteModal")
    .addEventListener("click", function(e) {

        if (e.target === this) {

            closeCategoryDeleteModal();

        }

    });


// ---------- TOAST ----------

setTimeout(function() {

    const toast =
        document.getElementById("categoryToast");

    if (toast) {

        toast.style.opacity = "0";
        toast.style.transform = "translateX(20px)";
        toast.style.transition = "0.3s ease";

        setTimeout(function() {

            toast.remove();

        }, 300);

    }

}, 3000);

</script>


<?php include '../includes/admin-footer.php'; ?>