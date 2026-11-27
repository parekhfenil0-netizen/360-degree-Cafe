<?php

include '../config/db.php';
include '../includes/functions.php';

requireAdminLogin();

$errors = [];


// ==================== ADD CATEGORY ====================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $category_name = sanitize($conn, $_POST['category_name']);

    if (empty($category_name)) {
        $errors[] = "Category name is required.";
    }


    // ==================== IMAGE UPLOAD ====================

    $image_name = null;

    if (
        isset($_FILES['category_image']) &&
        $_FILES['category_image']['error'] == 0
    ) {

        $allowed = ['jpg', 'jpeg', 'png'];

        $ext = strtolower(
            pathinfo(
                $_FILES['category_image']['name'],
                PATHINFO_EXTENSION
            )
        );

        if (in_array($ext, $allowed)) {

            $image_name = "cat_" . time() . "." . $ext;

            move_uploaded_file(
                $_FILES['category_image']['tmp_name'],
                '../uploads/menu-images/' . $image_name
            );

        } else {

            $errors[] = "Only JPG and PNG images are allowed.";

        }
    }


    // ==================== INSERT CATEGORY ====================

    if (empty($errors)) {

        $sql = "
            INSERT INTO categories
            (category_name, category_image, status)
            VALUES (?, ?, 'active')
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ss",
            $category_name,
            $image_name
        );

        $stmt->execute();

        $_SESSION['category_toast'] =
            'Category added successfully.';

        header("Location: categories.php");
        exit;
    }
}


include '../includes/admin-header.php';

?>

<style>

/* ==================== PAGE ==================== */

.add-category-page {
    width: 100%;
    min-height: calc(100vh - 100px);
}


/* ==================== HEADER ==================== */

.add-category-header {
    text-align: center;
    margin-bottom: 22px;
}

.add-category-title {
    margin: 0;

    font-family: 'DM Serif Display', serif;
    font-size: 30px;

    color: #3f2b1f;
}

.add-category-subtitle {
    margin: 5px 0 0;

    font-family: 'Poppins', sans-serif;
    font-size: 12px;

    color: #8d786a;
}


/* ==================== FORM CARD ==================== */

.add-category-card {
    width: 100%;
    max-width: 560px;

    margin: 0 auto;

    background: #fff;

    border: 1px solid #eadfd5;

    border-radius: 17px;

    padding: 28px;

    box-shadow:
        0 8px 25px rgba(75, 46, 31, 0.07);
}


/* ==================== CARD TITLE ==================== */

.form-section-title {
    margin: 0 0 5px;

    font-family: 'Poppins', sans-serif;
    font-size: 17px;
    font-weight: 700;

    color: #3f2b1f;
}

.form-section-subtitle {
    margin: 0 0 22px;

    font-family: 'Poppins', sans-serif;
    font-size: 11px;

    color: #9a887c;
}


/* ==================== FORM GROUP ==================== */

.category-form-group {
    margin-bottom: 19px;
}

.category-form-label {
    display: block;

    margin-bottom: 7px;

    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;

    color: #55463d;
}

.required-star {
    color: #b94a48;
}


/* ==================== INPUT ==================== */

.category-form-control {
    width: 100%;
    height: 44px;

    padding: 0 13px;

    border: 1px solid #e5d9d0;

    border-radius: 9px;

    background: #fff;

    color: #3f2b1f;

    font-family: 'Poppins', sans-serif;
    font-size: 12px;

    outline: none;

    transition: 0.2s ease;

    box-sizing: border-box;
}

.category-form-control:focus {
    border-color: #b58a68;

    box-shadow:
        0 0 0 3px rgba(181, 138, 104, 0.10);
}


/* ==================== FILE INPUT ==================== */

.category-file-input {
    width: 100%;

    padding: 9px 11px;

    border: 1px solid #e5d9d0;

    border-radius: 9px;

    background: #fffaf7;

    color: #6f5c50;

    font-family: 'Poppins', sans-serif;
    font-size: 11px;

    cursor: pointer;

    box-sizing: border-box;
}

.category-file-input:focus {
    outline: none;

    border-color: #b58a68;

    box-shadow:
        0 0 0 3px rgba(181, 138, 104, 0.10);
}


/* ==================== IMAGE NOTE ==================== */

.image-note {
    margin-top: 6px;

    font-family: 'Poppins', sans-serif;
    font-size: 10px;

    color: #9a887c;
}


/* ==================== IMAGE PREVIEW ==================== */

.category-image-preview {
    display: none;

    margin-top: 12px;
}

.category-image-preview.show {
    display: block;
}

.category-image-preview img {
    width: 90px;
    height: 90px;

    object-fit: cover;

    border-radius: 11px;

    border: 1px solid #eadfd6;

    box-shadow:
        0 5px 15px rgba(50, 30, 20, 0.08);
}


/* ==================== ERROR ==================== */

.category-error-box {
    background: #fdf0ef;

    border: 1px solid #f1d3d1;

    border-radius: 10px;

    padding: 12px 15px;

    margin-bottom: 20px;
}

.category-error-box ul {
    margin: 0;

    padding-left: 18px;
}

.category-error-box li {
    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    color: #a33e3b;

    margin: 3px 0;
}


/* ==================== FORM BUTTONS ==================== */

.category-form-buttons {
    display: flex;

    align-items: center;

    gap: 10px;

    margin-top: 25px;

    padding-top: 20px;

    border-top: 1px solid #eee3da;
}


/* ==================== ADD BUTTON ==================== */

.add-submit-btn {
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

.add-submit-btn i {
    font-size: 13px;
}

.add-submit-btn:hover {
    background: #70472c;

    color: #fff;

    transform: translateY(-1px);

    box-shadow:
        0 5px 12px rgba(139, 94, 60, 0.16);
}


/* ==================== CANCEL BUTTON ==================== */

.cancel-submit-btn {
    flex: 1;

    height: 43px;

    border-radius: 9px;

    background: #fff;

    border: 1px solid #d9ccc2;

    color: #6f5c50;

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

.cancel-submit-btn i {
    font-size: 13px;
}

.cancel-submit-btn:hover {
    background: #f8eee5;

    border-color: #d5bda9;

    color: #8b5e3c;
}


/* ==================== BACK BUTTON ==================== */

.back-category-btn {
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

.back-category-btn i {
    font-size: 13px;
}

.back-category-btn:hover {
    background: #8b5e3c;

    border-color: #8b5e3c;

    color: #fff;

    transform: translateY(-1px);

    box-shadow:
        0 5px 12px rgba(139, 94, 60, 0.15);
}


/* ==================== RESPONSIVE ==================== */

@media (max-width: 600px) {

    .add-category-title {
        font-size: 25px;
    }

    .add-category-card {
        padding: 21px;
    }

    .category-form-buttons {
        flex-direction: column;
    }

    .add-submit-btn,
    .cancel-submit-btn {
        width: 100%;
    }

}

</style>


<div class="add-category-page">


    <!-- ==================== HEADER ==================== -->

    <div class="add-category-header">

        <h1 class="add-category-title">
            Add Category
        </h1>

        <p class="add-category-subtitle">
            Create a new category for your café menu
        </p>

    </div>


    <!-- ==================== FORM CARD ==================== -->

    <div class="add-category-card">


        <h3 class="form-section-title">
            Category Details
        </h3>

        <p class="form-section-subtitle">
            Enter the category name and upload an optional image.
        </p>


        <!-- ==================== ERRORS ==================== -->

        <?php if (!empty($errors)): ?>

            <div class="category-error-box">

                <ul>

                    <?php foreach ($errors as $e): ?>

                        <li>
                            <?php echo htmlspecialchars($e); ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <!-- ==================== FORM ==================== -->

        <form
            method="POST"
            action="category-add.php"
            enctype="multipart/form-data"
        >


            <!-- ==================== CATEGORY NAME ==================== -->

            <div class="category-form-group">

                <label
                    for="category_name"
                    class="category-form-label"
                >

                    Category Name

                    <span class="required-star">
                        *
                    </span>

                </label>


                <input
                    type="text"
                    id="category_name"
                    name="category_name"
                    class="category-form-control"
                    placeholder="Enter category name"
                    value="<?php
                    echo isset($_POST['category_name'])
                        ? htmlspecialchars($_POST['category_name'])
                        : '';
                    ?>"
                    required
                >

            </div>


            <!-- ==================== CATEGORY IMAGE ==================== -->

            <div class="category-form-group">

                <label
                    for="category_image"
                    class="category-form-label"
                >

                    Category Image

                </label>


                <input
                    type="file"
                    id="category_image"
                    name="category_image"
                    class="category-file-input"
                    accept=".jpg,.jpeg,.png"
                >


                <div class="image-note">

                    <i class="bi bi-info-circle"></i>

                    JPG, JPEG or PNG only.

                </div>


                <!-- IMAGE PREVIEW -->

                <div
                    class="category-image-preview"
                    id="imagePreview"
                >

                    <img
                        id="previewImage"
                        src=""
                        alt="Category Preview"
                    >

                </div>

            </div>


            <!-- ==================== BUTTONS ==================== -->

            <div class="category-form-buttons">


                <button
                    type="submit"
                    class="add-submit-btn"
                >

                    <i class="bi bi-plus-lg"></i>

                    Add Category

                </button>


                <a
                    href="categories.php"
                    class="cancel-submit-btn"
                >

                    <i class="bi bi-x-lg"></i>

                    Cancel

                </a>


            </div>


        </form>

    </div>


    <!-- ==================== BACK TO CATEGORIES ==================== -->

    <a
        href="categories.php"
        class="back-category-btn"
    >

        <i class="bi bi-arrow-left"></i>

        Back to Categories

    </a>


</div>


<script>

// ==================== IMAGE PREVIEW ====================

const categoryImage =
    document.getElementById('category_image');

const imagePreview =
    document.getElementById('imagePreview');

const previewImage =
    document.getElementById('previewImage');


categoryImage.addEventListener('change', function () {

    const file = this.files[0];


    if (!file) {

        imagePreview.classList.remove('show');

        previewImage.src = '';

        return;
    }


    const allowedTypes = [
        'image/jpeg',
        'image/png'
    ];


    if (!allowedTypes.includes(file.type)) {

        imagePreview.classList.remove('show');

        previewImage.src = '';

        return;
    }


    const reader = new FileReader();


    reader.onload = function (event) {

        previewImage.src = event.target.result;

        imagePreview.classList.add('show');

    };


    reader.readAsDataURL(file);

});

</script>


<?php include '../includes/admin-footer.php'; ?>