<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

$categories = $conn->query("SELECT * FROM categories WHERE status='active'");
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $category_id = (int)$_POST['category_id'];
    $item_name = sanitize($conn, $_POST['item_name']);
    $description = sanitize($conn, $_POST['description']);
    $price = (float)$_POST['price'];
    $is_veg = sanitize($conn, $_POST['is_veg']);

    if ($category_id <= 0) {
        $errors[] = "Please select a category.";
    }

    if (empty($item_name)) {
        $errors[] = "Item name is required.";
    }

    if ($price <= 0) {
        $errors[] = "Please enter a valid price.";
    }

    $image_name = null;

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

    if (empty($errors)) {

        $sql = "
            INSERT INTO menu_items
            (
                category_id,
                item_name,
                description,
                price,
                image,
                is_veg,
                is_available
            )
            VALUES (?, ?, ?, ?, ?, ?, 1)
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "issdss",
            $category_id,
            $item_name,
            $description,
            $price,
            $image_name,
            $is_veg
        );

        $stmt->execute();

        $_SESSION['menu_toast'] =
            'Menu item added successfully.';

        header("Location: menu-items.php");
        exit;
    }
}

include '../includes/admin-header.php';
?>

<style>

/* ==================== PAGE ==================== */

.menu-add-page {
    width: 100%;
    min-height: calc(100vh - 100px);
}


/* ==================== HEADER ==================== */

.menu-add-header {
    text-align: center;
    margin-bottom: 22px;
}

.menu-add-title {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    color: #4b2e1f;
}

.menu-add-subtitle {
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


/* ==================== MAIN CARD ==================== */

.menu-add-card {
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


/* ==================== IMAGE PREVIEW ==================== */

.image-preview-section {
    text-align: center;
    margin-bottom: 23px;
}

.image-preview-label {
    display: block;

    margin-bottom: 10px;

    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;

    color: #765f50;
}

.image-preview {
    width: 105px;
    height: 105px;

    object-fit: cover;

    border-radius: 14px;

    border: 1px solid #e4d6ca;

    padding: 3px;

    background: #fff;

    display: none;

    margin: 0 auto;

    box-shadow:
        0 5px 15px rgba(75, 46, 31, 0.08);
}

.image-placeholder {
    width: 105px;
    height: 105px;

    border-radius: 14px;

    border: 1px dashed #d8c7b9;

    background: #faf6f2;

    color: #aa9585;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 0 auto;

    font-size: 30px;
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


/* ==================== TEXTAREA ==================== */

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


/* ==================== FILE INPUT ==================== */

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


/* ==================== BUTTONS ==================== */

.menu-add-buttons {
    display: flex;

    gap: 10px;

    margin-top: 25px;
}

.add-item-btn {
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

.add-item-btn:hover {
    background: #6f472d;

    color: #fff;

    transform: translateY(-1px);

    box-shadow:
        0 5px 12px rgba(139, 94, 60, 0.16);
}

.cancel-btn {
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

.cancel-btn:hover {
    background: #f8eee5;

    color: #8b5e3c;

    border-color: #d5bda9;
}


/* ==================== BACK BUTTON ==================== */

.back-menu {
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

.back-menu i {
    font-size: 13px;
}

.back-menu:hover {
    background: #8b5e3c;

    border-color: #8b5e3c;

    color: #fff;

    transform: translateY(-1px);

    box-shadow:
        0 5px 12px rgba(139, 94, 60, 0.15);
}


/* ==================== RESPONSIVE ==================== */

@media (max-width: 600px) {

    .menu-add-title {
        font-size: 25px;
    }

    .menu-add-card {
        padding: 21px;
    }

    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .menu-add-buttons {
        flex-direction: column;
    }

    .add-item-btn,
    .cancel-btn {
        width: 100%;
    }

}

</style>


<div class="menu-add-page">


    <!-- ==================== HEADER ==================== -->

    <div class="menu-add-header">

        <h2 class="menu-add-title">
            Add Menu Item
        </h2>

        <p class="menu-add-subtitle">
            Add a new food or beverage item to your café menu.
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

    <div class="menu-add-card">

        <form
            method="POST"
            action="menu-item-add.php"
            enctype="multipart/form-data"
        >


            <!-- ==================== IMAGE PREVIEW ==================== -->

            <div class="image-preview-section">

                <span class="image-preview-label">
                    Item Image Preview
                </span>


                <div
                    class="image-placeholder"
                    id="imagePlaceholder"
                >
                    <i class="bi bi-image"></i>
                </div>


                <img
                    id="imagePreview"
                    class="image-preview"
                    alt="Image Preview"
                >

            </div>


            <!-- ==================== CATEGORY ==================== -->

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
                            if (
                                isset($_POST['category_id']) &&
                                $_POST['category_id'] == $cat['category_id']
                            ) {
                                echo 'selected';
                            }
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


            <!-- ==================== ITEM NAME ==================== -->

            <div class="form-group">

                <label class="form-label-custom">
                    Item Name
                </label>

                <input
                    type="text"
                    name="item_name"
                    class="form-control-custom"
                    value="<?php
                    echo isset($_POST['item_name'])
                        ? htmlspecialchars($_POST['item_name'])
                        : '';
                    ?>"
                    placeholder="Enter item name"
                    required
                >

            </div>


            <!-- ==================== DESCRIPTION ==================== -->

            <div class="form-group">

                <label class="form-label-custom">
                    Description
                </label>

                <textarea
                    name="description"
                    class="form-control-custom description-input"
                    placeholder="Enter item description"
                ><?php
                echo isset($_POST['description'])
                    ? htmlspecialchars($_POST['description'])
                    : '';
                ?></textarea>

            </div>


            <!-- ==================== PRICE + TYPE ==================== -->

            <div class="form-row">


                <!-- PRICE -->

                <div class="form-group">

                    <label class="form-label-custom">
                        Price (₹)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        class="form-control-custom"
                        value="<?php
                        echo isset($_POST['price'])
                            ? htmlspecialchars($_POST['price'])
                            : '';
                        ?>"
                        placeholder="Enter price"
                        min="1"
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
                            if (
                                !isset($_POST['is_veg']) ||
                                $_POST['is_veg'] == 'veg'
                            ) {
                                echo 'selected';
                            }
                            ?>
                        >
                            Veg
                        </option>

                        <option
                            value="non-veg"
                            <?php
                            if (
                                isset($_POST['is_veg']) &&
                                $_POST['is_veg'] == 'non-veg'
                            ) {
                                echo 'selected';
                            }
                            ?>
                        >
                            Non-Veg
                        </option>

                    </select>

                </div>

            </div>


            <!-- ==================== IMAGE ==================== -->

            <div class="form-group">

                <label class="form-label-custom">
                    Item Image
                </label>

                <input
                    type="file"
                    name="image"
                    id="itemImage"
                    class="form-control-custom file-input"
                    accept=".jpg,.jpeg,.png"
                >

                <div class="file-note">
                    JPG and PNG images are allowed.
                </div>

            </div>


            <!-- ==================== BUTTONS ==================== -->

            <div class="menu-add-buttons">

                <button
                    type="submit"
                    class="add-item-btn"
                >

                    <i class="bi bi-plus-circle"></i>

                    Add Menu Item

                </button>


                <a
                    href="menu-items.php"
                    class="cancel-btn"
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
        class="back-menu"
    >

        <i class="bi bi-arrow-left"></i>

        Back to Menu Items

    </a>


</div>


<script>

document
    .getElementById("itemImage")
    .addEventListener("change", function(event) {

        const file = event.target.files[0];

        const preview =
            document.getElementById("imagePreview");

        const placeholder =
            document.getElementById("imagePlaceholder");


        if (file) {

            const reader = new FileReader();

            reader.onload = function(e) {

                preview.src = e.target.result;

                preview.style.display = "block";

                placeholder.style.display = "none";

            };

            reader.readAsDataURL(file);

        } else {

            preview.src = "";

            preview.style.display = "none";

            placeholder.style.display = "flex";

        }

    });

</script>


<?php include '../includes/admin-footer.php'; ?>