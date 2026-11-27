<?php

include '../config/db.php';
include '../includes/functions.php';

requireAdminLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$errors = [];


// ==================== GET MENU ITEM ====================

$stmt = $conn->prepare("
    SELECT *
    FROM menu_items
    WHERE item_id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: menu-items.php");
    exit;
}

$item = $result->fetch_assoc();


// ==================== GET CATEGORIES ====================

$categories = $conn->query("
    SELECT *
    FROM categories
    WHERE status='active'
    ORDER BY category_name ASC
");


// ==================== UPDATE MENU ITEM ====================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $category_id = (int)$_POST['category_id'];
    $item_name = sanitize($conn, $_POST['item_name']);
    $description = sanitize($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $is_veg = sanitize($conn, $_POST['is_veg']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;


    if ($category_id <= 0) {
        $errors[] = "Please select a category.";
    }

    if (empty($item_name)) {
        $errors[] = "Item name is required.";
    }

    if ($price <= 0) {
        $errors[] = "Please enter a valid price.";
    }


    // ==================== IMAGE ====================

    $image_name = $item['image'];

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {

        $allowed = ['jpg', 'jpeg', 'png'];

        $ext = strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );

        if (in_array($ext, $allowed)) {

            $image_name = "item_" . time() . "." . $ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                '../uploads/menu-images/' . $image_name
            );

        } else {

            $errors[] = "Only JPG and PNG images are allowed.";

        }
    }


    // ==================== UPDATE DATABASE ====================

    if (empty($errors)) {

        $sql = "
            UPDATE menu_items
            SET
                category_id = ?,
                item_name = ?,
                description = ?,
                price = ?,
                image = ?,
                is_veg = ?,
                is_available = ?
            WHERE item_id = ?
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "issdssii",
            $category_id,
            $item_name,
            $description,
            $price,
            $image_name,
            $is_veg,
            $is_available,
            $id
        );

        $stmt->execute();

        $_SESSION['menu_toast'] =
            'Menu item updated successfully.';

        header("Location: menu-items.php");
        exit;
    }
}


include '../includes/admin-header.php';

?>

<style>

/* ==================== PAGE ==================== */

.menu-edit-page {
    width: 100%;
    min-height: calc(100vh - 100px);
}


/* ==================== HEADER ==================== */

.menu-edit-header {
    text-align: center;
    margin-bottom: 22px;
}

.menu-edit-title {
    margin: 0;

    font-family: 'DM Serif Display', serif;
    font-size: 30px;

    color: #4b2e1f;
}

.menu-edit-subtitle {
    margin: 5px 0 0;

    font-family: 'Poppins', sans-serif;
    font-size: 12px;

    color: #8d7666;
}


/* ==================== ERROR ==================== */

.menu-error {
    width: 100%;
    max-width: 580px;

    margin: 0 auto 18px;

    background: #fdf0ef;

    border: 1px solid #f1d3d1;

    border-radius: 10px;

    padding: 12px 15px;

    color: #a84340;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;
}

.menu-error ul {
    margin: 0;
    padding-left: 17px;
}


/* ==================== CARD ==================== */

.menu-edit-card {
    width: 100%;
    max-width: 580px;

    margin: 0 auto;

    background: #fff;

    border: 1px solid #eadfd5;

    border-radius: 17px;

    padding: 28px;

    box-shadow:
        0 8px 25px rgba(75, 46, 31, 0.07);
}


/* ==================== CURRENT IMAGE ==================== */

.current-image-section {
    text-align: center;

    margin-bottom: 23px;
}

.current-image-label {
    display: block;

    margin-bottom: 10px;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    font-weight: 600;

    color: #765f50;
}

.current-image {
    width: 105px;
    height: 105px;

    object-fit: cover;

    border-radius: 14px;

    border: 1px solid #e4d6ca;

    padding: 3px;

    background: #fff;

    box-shadow:
        0 5px 15px rgba(75, 46, 31, 0.08);
}


/* ==================== NEW IMAGE PREVIEW ==================== */

.new-image-preview {
    display: none;

    margin-top: 12px;

    text-align: left;
}

.new-image-preview.show {
    display: block;
}

.new-image-preview-label {
    display: block;

    margin-bottom: 7px;

    font-family: 'Poppins', sans-serif;

    font-size: 10px;

    font-weight: 600;

    color: #765f50;
}

.new-image-preview img {
    width: 75px;
    height: 75px;

    object-fit: cover;

    border-radius: 10px;

    border: 1px solid #eadfd6;

    box-shadow:
        0 4px 12px rgba(50, 30, 20, 0.08);
}


/* ==================== FORM ==================== */

.form-group {
    margin-bottom: 18px;
}

.form-label-custom {
    display: block;

    margin-bottom: 7px;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    font-weight: 600;

    color: #5d493c;
}

.form-control-custom,
.form-select-custom {
    width: 100%;
    height: 44px;

    padding: 0 13px;

    border: 1px solid #dfd1c6;

    border-radius: 9px;

    background: #fff;

    color: #5d493c;

    font-family: 'Poppins', sans-serif;

    font-size: 12px;

    outline: none;

    transition: 0.2s ease;

    box-sizing: border-box;
}

.form-control-custom:focus,
.form-select-custom:focus {
    border-color: #a87956;

    box-shadow:
        0 0 0 3px rgba(139, 94, 60, 0.08);
}


/* ==================== DESCRIPTION ==================== */

.description-input {
    height: 90px;

    padding-top: 11px;
    padding-bottom: 11px;

    resize: vertical;
}


/* ==================== TWO COLUMNS ==================== */

.form-row {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 14px;
}


/* ==================== FILE ==================== */

.file-input {
    height: auto;

    padding: 9px 11px;

    cursor: pointer;
}

.file-note {
    margin-top: 6px;

    font-family: 'Poppins', sans-serif;

    font-size: 9px;

    color: #9a8779;
}


/* ==================== AVAILABILITY ==================== */

.availability-box {
    display: flex;

    align-items: center;

    gap: 10px;

    padding: 12px 13px;

    background: #faf6f2;

    border: 1px solid #eee1d7;

    border-radius: 9px;
}

.availability-checkbox {
    width: 17px;
    height: 17px;

    accent-color: #8b5e3c;

    cursor: pointer;
}

.availability-text {
    display: flex;

    flex-direction: column;

    gap: 1px;
}

.availability-title {
    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    font-weight: 600;

    color: #5d493c;
}

.availability-subtitle {
    font-family: 'Poppins', sans-serif;

    font-size: 9px;

    color: #9a8779;
}


/* ==================== BUTTONS ==================== */

.menu-edit-buttons {
    display: flex;

    gap: 10px;

    margin-top: 25px;
}

.update-item-btn {
    flex: 1;

    height: 43px;

    border: none;

    border-radius: 9px;

    background: #8b5e3c;

    color: #fff;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.2s ease;
}

.update-item-btn i {
    font-size: 13px;
}

.update-item-btn:hover {
    background: #6f472d;

    color: #fff;

    transform: translateY(-1px);

    box-shadow:
        0 5px 12px rgba(139, 94, 60, 0.16);
}


.cancel-item-btn {
    flex: 1;

    height: 43px;

    border: 1px solid #d9ccc2;

    border-radius: 9px;

    background: #fff;

    color: #6d5749;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    text-decoration: none;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    font-weight: 600;

    transition: 0.2s ease;
}

.cancel-item-btn i {
    font-size: 13px;
}

.cancel-item-btn:hover {
    background: #f8eee5;

    color: #8b5e3c;

    border-color: #d5bda9;
}


/* ==================== BACK BUTTON ==================== */

.back-menu-btn {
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

.back-menu-btn i {
    font-size: 13px;
}

.back-menu-btn:hover {
    background: #8b5e3c;

    border-color: #8b5e3c;

    color: #fff;

    transform: translateY(-1px);

    box-shadow:
        0 5px 12px rgba(139, 94, 60, 0.15);
}


/* ==================== RESPONSIVE ==================== */

@media (max-width: 600px) {

    .menu-edit-title {
        font-size: 25px;
    }

    .menu-edit-card {
        padding: 21px;
    }

    .form-row {
        grid-template-columns: 1fr;

        gap: 0;
    }

    .menu-edit-buttons {
        flex-direction: column;
    }

    .update-item-btn,
    .cancel-item-btn {
        width: 100%;
    }

}

</style>


<div class="menu-edit-page">


    <!-- ==================== HEADER ==================== -->

    <div class="menu-edit-header">

        <h2 class="menu-edit-title">
            Edit Menu Item
        </h2>

        <p class="menu-edit-subtitle">
            Update menu item details, image and availability.
        </p>

    </div>


    <!-- ==================== ERRORS ==================== -->

    <?php if (!empty($errors)): ?>

        <div class="menu-error">

            <ul>

                <?php foreach ($errors as $e): ?>

                    <li>
                        <?php echo htmlspecialchars($e); ?>
                    </li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <!-- ==================== CARD ==================== -->

    <div class="menu-edit-card">


        <!-- CURRENT IMAGE -->

        <div class="current-image-section">

            <span class="current-image-label">
                Current Item Image
            </span>

            <img
                src="<?php
                echo !empty($item['image'])
                    ? '../uploads/menu-images/' . htmlspecialchars($item['image'])
                    : '../assets/images/no-image.png';
                ?>"
                class="current-image"
                id="currentImage"
                alt="Current Item Image"
            >

        </div>


        <!-- ==================== FORM ==================== -->

        <form
            method="POST"
            action="menu-item-edit.php?id=<?php echo $id; ?>"
            enctype="multipart/form-data"
        >


            <!-- CATEGORY -->

            <div class="form-group">

                <label class="form-label-custom">
                    Category
                </label>

                <select
                    name="category_id"
                    class="form-select-custom"
                    required
                >

                    <option value="">
                        Select category
                    </option>

                    <?php while ($cat = $categories->fetch_assoc()): ?>

                        <option
                            value="<?php echo $cat['category_id']; ?>"
                            <?php
                            echo $cat['category_id'] == $item['category_id']
                                ? 'selected'
                                : '';
                            ?>
                        >

                            <?php
                            echo htmlspecialchars(
                                $cat['category_name']
                            );
                            ?>

                        </option>

                    <?php endwhile; ?>

                </select>

            </div>


            <!-- ITEM NAME -->

            <div class="form-group">

                <label class="form-label-custom">
                    Item Name
                </label>

                <input
                    type="text"
                    name="item_name"
                    class="form-control-custom"
                    value="<?php
                    echo htmlspecialchars(
                        $item['item_name']
                    );
                    ?>"
                    placeholder="Enter item name"
                    required
                >

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label class="form-label-custom">
                    Description
                </label>

                <textarea
                    name="description"
                    class="form-control-custom description-input"
                    placeholder="Enter item description"
                ><?php
                echo htmlspecialchars(
                    $item['description']
                );
                ?></textarea>

            </div>


            <!-- PRICE + TYPE -->

            <div class="form-row">


                <!-- PRICE -->

                <div class="form-group">

                    <label class="form-label-custom">
                        Price (₹)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="1"
                        name="price"
                        class="form-control-custom"
                        value="<?php
                        echo htmlspecialchars(
                            $item['price']
                        );
                        ?>"
                        placeholder="Enter price"
                        required
                    >

                </div>


                <!-- TYPE -->

                <div class="form-group">

                    <label class="form-label-custom">
                        Type
                    </label>

                    <select
                        name="is_veg"
                        class="form-select-custom"
                    >

                        <option
                            value="veg"
                            <?php
                            echo $item['is_veg'] == 'veg'
                                ? 'selected'
                                : '';
                            ?>
                        >
                            Veg
                        </option>

                        <option
                            value="non-veg"
                            <?php
                            echo $item['is_veg'] == 'non-veg'
                                ? 'selected'
                                : '';
                            ?>
                        >
                            Non-Veg
                        </option>

                    </select>

                </div>

            </div>


            <!-- IMAGE -->

            <div class="form-group">

                <label class="form-label-custom">
                    Change Item Image
                </label>

                <input
                    type="file"
                    name="image"
                    id="itemImage"
                    class="form-control-custom file-input"
                    accept=".jpg,.jpeg,.png"
                >

                <div class="file-note">

                    Leave blank to keep the current image.
                    JPG, JPEG or PNG only.

                </div>


                <!-- NEW IMAGE PREVIEW -->

                <div
                    class="new-image-preview"
                    id="newImagePreview"
                >

                    <span class="new-image-preview-label">
                        New Image Preview
                    </span>

                    <img
                        src=""
                        id="previewImage"
                        alt="New Image Preview"
                    >

                </div>

            </div>


            <!-- AVAILABILITY -->

            <div class="form-group">

                <div class="availability-box">

                    <input
                        type="checkbox"
                        name="is_available"
                        id="avail"
                        class="availability-checkbox"
                        <?php
                        echo $item['is_available']
                            ? 'checked'
                            : '';
                        ?>
                    >

                    <label
                        for="avail"
                        class="availability-text"
                    >

                        <span class="availability-title">
                            Available
                        </span>

                        <span class="availability-subtitle">
                            Show this item as available on the menu
                        </span>

                    </label>

                </div>

            </div>


            <!-- ==================== BUTTONS ==================== -->

            <div class="menu-edit-buttons">


                <button
                    type="submit"
                    class="update-item-btn"
                >

                    <i class="bi bi-check2-circle"></i>

                    Update Item

                </button>


                <a
                    href="menu-items.php"
                    class="cancel-item-btn"
                >

                    <i class="bi bi-x-lg"></i>

                    Cancel

                </a>


            </div>


        </form>

    </div>


    <!-- ==================== BACK BUTTON ==================== -->

    <a
        href="menu-items.php"
        class="back-menu-btn"
    >

        <i class="bi bi-arrow-left"></i>

        Back to Menu Items

    </a>


</div>


<script>

// ==================== IMAGE PREVIEW ====================

const itemImage =
    document.getElementById('itemImage');

const newImagePreview =
    document.getElementById('newImagePreview');

const previewImage =
    document.getElementById('previewImage');


itemImage.addEventListener('change', function () {

    const file = this.files[0];


    if (!file) {

        newImagePreview.classList.remove('show');

        previewImage.src = '';

        return;
    }


    const allowedTypes = [
        'image/jpeg',
        'image/png'
    ];


    if (!allowedTypes.includes(file.type)) {

        newImagePreview.classList.remove('show');

        previewImage.src = '';

        return;
    }


    const reader = new FileReader();


    reader.onload = function (event) {

        previewImage.src = event.target.result;

        newImagePreview.classList.add('show');

    };


    reader.readAsDataURL(file);

});

</script>


<?php include '../includes/admin-footer.php'; ?>