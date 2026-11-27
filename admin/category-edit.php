<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$errors = [];


// ==================== GET CATEGORY ====================

$stmt = $conn->prepare("
    SELECT *
    FROM categories
    WHERE category_id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: categories.php");
    exit;
}

$category = $result->fetch_assoc();


// ==================== UPDATE CATEGORY ====================

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $category_name = sanitize($conn, $_POST['category_name']);
    $status = sanitize($conn, $_POST['status']);

    if (empty($category_name)) {
        $errors[] = "Category name is required.";
    }

    $image_name = $category['category_image'];

    // ==================== NEW IMAGE ====================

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


    // ==================== UPDATE DATABASE ====================

    if (empty($errors)) {

        $sql = "
            UPDATE categories
            SET
                category_name = ?,
                category_image = ?,
                status = ?
            WHERE category_id = ?
        ";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssi",
            $category_name,
            $image_name,
            $status,
            $id
        );

        $stmt->execute();

        $_SESSION['category_toast'] =
            'Category updated successfully.';

        header("Location: categories.php");
        exit;
    }
}


include '../includes/admin-header.php';
?>


<style>

/* ==================== PAGE ==================== */

.category-edit-page {
    width: 100%;
    min-height: calc(100vh - 100px);
}


/* ==================== HEADER ==================== */

.edit-header {
    text-align: center;
    margin-bottom: 22px;
}

.edit-title {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 30px;
    color: #4b2e1f;
}

.edit-subtitle {
    margin: 5px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    color: #8d7666;
}


/* ==================== ERROR ==================== */

.edit-error {
    width: 100%;
    max-width: 560px;
    margin: 0 auto 18px;
    background: #fdf0ef;
    border: 1px solid #f1d3d1;
    border-radius: 10px;
    padding: 12px 15px;
    color: #a84340;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
}

.edit-error ul {
    margin: 0;
    padding-left: 17px;
}


/* ==================== MAIN CARD ==================== */

.edit-card {
    width: 100%;
    max-width: 560px;
    margin: 0 auto;
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 17px;
    padding: 28px;
    box-shadow: 0 8px 25px rgba(75, 46, 31, 0.07);
}


/* ==================== CURRENT IMAGE ==================== */

.current-image-section {
    text-align: center;
    margin-bottom: 24px;
}

.current-image-label {
    display: block;
    margin-bottom: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: #765f50;
}

.current-category-image {
    width: 105px;
    height: 105px;
    object-fit: cover;
    border-radius: 14px;
    border: 1px solid #e4d6ca;
    padding: 3px;
    background: #fff;
    box-shadow: 0 5px 15px rgba(75, 46, 31, 0.08);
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
    box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.08);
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

.edit-buttons {
    display: flex;
    gap: 10px;
    margin-top: 25px;
}

.update-btn {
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

.update-btn:hover {
    background: #6f472d;
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 5px 12px rgba(139, 94, 60, 0.16);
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

.back-categories {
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

.back-categories i {
    font-size: 13px;
}

.back-categories:hover {
    background: #8b5e3c;
    border-color: #8b5e3c;
    color: #fff;

    transform: translateY(-1px);

    box-shadow:
        0 5px 12px rgba(139, 94, 60, 0.15);
}


/* ==================== RESPONSIVE ==================== */

@media (max-width: 600px) {

    .edit-title {
        font-size: 25px;
    }

    .edit-card {
        padding: 21px;
    }

    .edit-buttons {
        flex-direction: column;
    }

    .update-btn,
    .cancel-btn {
        width: 100%;
    }

}

</style>


<div class="category-edit-page">


    <!-- ==================== HEADER ==================== -->

    <div class="edit-header">

        <h2 class="edit-title">
            Edit Category
        </h2>

        <p class="edit-subtitle">
            Update category name, image and status.
        </p>

    </div>


    <!-- ==================== ERRORS ==================== -->

    <?php if (!empty($errors)): ?>

        <div class="edit-error">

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

    <div class="edit-card">

        <form
            method="POST"
            action="category-edit.php?id=<?php echo $id; ?>"
            enctype="multipart/form-data"
        >


            <!-- CURRENT IMAGE -->

            <div class="current-image-section">

                <span class="current-image-label">
                    Current Category Image
                </span>

                <img
                    src="<?php
                    echo !empty($category['category_image'])
                        ? '../uploads/menu-images/' . htmlspecialchars($category['category_image'])
                        : '../assets/images/no-image.png';
                    ?>"
                    class="current-category-image"
                    id="currentImage"
                    alt="Category Image"
                >

            </div>


            <!-- CATEGORY NAME -->

            <div class="form-group">

                <label class="form-label-custom">
                    Category Name
                </label>

                <input
                    type="text"
                    name="category_name"
                    class="form-control-custom"
                    value="<?php echo htmlspecialchars($category['category_name']); ?>"
                    placeholder="Enter category name"
                    required
                >

            </div>


            <!-- CATEGORY IMAGE -->

            <div class="form-group">

                <label class="form-label-custom">
                    Category Image
                </label>

                <input
                    type="file"
                    name="category_image"
                    class="form-control-custom file-input"
                    id="categoryImage"
                    accept=".jpg,.jpeg,.png"
                >

                <div class="file-note">
                    Leave blank to keep the current image. JPG and PNG only.
                </div>

            </div>


            <!-- STATUS -->

            <div class="form-group">

                <label class="form-label-custom">
                    Status
                </label>

                <select
                    name="status"
                    class="form-select-custom"
                >

                    <option
                        value="active"
                        <?php
                        echo $category['status'] == 'active'
                            ? 'selected'
                            : '';
                        ?>
                    >
                        Active
                    </option>

                    <option
                        value="inactive"
                        <?php
                        echo $category['status'] == 'inactive'
                            ? 'selected'
                            : '';
                        ?>
                    >
                        Inactive
                    </option>

                </select>

            </div>


            <!-- ==================== FORM BUTTONS ==================== -->

            <div class="edit-buttons">

                <button
                    type="submit"
                    class="update-btn"
                >

                    <i class="bi bi-check2-circle"></i>

                    Update Category

                </button>


                <a
                    href="categories.php"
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
        href="categories.php"
        class="back-categories"
    >

        <i class="bi bi-arrow-left"></i>

        Back to Categories

    </a>


</div>


<script>

document
    .getElementById("categoryImage")
    .addEventListener("change", function(event) {

        const file = event.target.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function(e) {

                document
                    .getElementById("currentImage")
                    .src = e.target.result;

            };

            reader.readAsDataURL(file);

        }

    });

</script>


<?php include '../includes/admin-footer.php'; ?>