<?php
include 'config/db.php';
include 'includes/functions.php';
include 'includes/header.php';

// ---------- SELECTED CATEGORY ----------
$selected_category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// ---------- CATEGORIES FETCH ----------
$cat_sql = "SELECT * FROM categories WHERE status = 'active' ORDER BY category_name ASC";
$cat_result = $conn->query($cat_sql);

// ---------- MENU ITEMS FETCH ----------
if ($selected_category > 0) {
    $item_sql = "SELECT * FROM menu_items WHERE is_available = 1 AND category_id = ? ORDER BY item_name ASC";
    $stmt = $conn->prepare($item_sql);
    $stmt->bind_param("i", $selected_category);
    $stmt->execute();
    $item_result = $stmt->get_result();
} else {
    $item_sql = "SELECT * FROM menu_items WHERE is_available = 1 ORDER BY item_name ASC";
    $item_result = $conn->query($item_sql);
}

// ---------- SELECTED CATEGORY NAME ----------
$selected_category_name = "All Menu";

if ($selected_category > 0) {
    $name_sql = "SELECT category_name FROM categories WHERE category_id = ?";
    $name_stmt = $conn->prepare($name_sql);
    $name_stmt->bind_param("i", $selected_category);
    $name_stmt->execute();
    $name_result = $name_stmt->get_result();

    if ($name_result->num_rows > 0) {
        $name_row = $name_result->fetch_assoc();
        $selected_category_name = $name_row['category_name'];
    }
}
?>

<!-- ================= MENU PAGE ================= -->
<div class="menu-page">

    <!-- MOBILE CATEGORY BUTTON -->
    <div class="mobile-category-bar">
        <button class="menu-category-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#categoryOffcanvas">
            <i class="bi bi-list"></i>
            <span>Categories</span>
        </button>

        <div class="mobile-menu-title">
            <span>Our Menu</span>
        </div>
    </div>

    <!-- ================= MENU LAYOUT ================= -->
    <div class="menu-layout">

        <!-- ================= DESKTOP SIDEBAR ================= -->
        <aside class="menu-sidebar">

            <div class="sidebar-heading">
                <div class="sidebar-icon">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                </div>
                <div>
                    <h5>Menu Categories</h5>
                    <small>Choose your favourite</small>
                </div>
            </div>

            <div class="category-list">

                <!-- ALL -->
                <a href="menu.php"
                   class="category-link <?php echo $selected_category == 0 ? 'active' : ''; ?>">

                    <span class="category-left">
                        <span class="category-icon">
                            <i class="bi bi-grid-fill"></i>
                        </span>

                        <span>All Menu</span>
                    </span>

                    <i class="bi bi-chevron-right category-arrow"></i>
                </a>

                <?php
                $cat_result->data_seek(0);
                while ($cat = $cat_result->fetch_assoc()):
                ?>

                    <a href="menu.php?category=<?php echo $cat['category_id']; ?>"
                       class="category-link <?php echo $selected_category == $cat['category_id'] ? 'active' : ''; ?>">

                        <span class="category-left">

                            <span class="category-icon">
                                <i class="bi bi-cup-hot-fill"></i>
                            </span>

                            <span>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </span>

                        </span>

                        <i class="bi bi-chevron-right category-arrow"></i>

                    </a>

                <?php endwhile; ?>

            </div>

        </aside>


        <!-- ================= RIGHT MENU AREA ================= -->
        <main class="menu-content">

            <!-- MENU HEADER -->
            <div class="menu-content-header">

                <div>
                    <span class="menu-small-title">
                        360 Degree Cafe
                    </span>

                    <h1>
                        <?php echo htmlspecialchars($selected_category_name); ?>
                    </h1>

                    <p>
                        Freshly prepared favourites, made with love.
                    </p>
                </div>

                <div class="menu-count">
                    <i class="bi bi-stars"></i>

                    <?php
                    $total_items = $item_result ? $item_result->num_rows : 0;
                    ?>

                    <span>
                        <?php echo $total_items; ?> Items
                    </span>
                </div>

            </div>


            <!-- ================= ITEMS ================= -->
            <div class="menu-items-area">

                <?php if ($item_result && $item_result->num_rows > 0): ?>

                    <div class="menu-items-grid">

                        <?php while ($item = $item_result->fetch_assoc()): ?>

                            <div class="menu-item-card">

                                <!-- IMAGE -->
                                <div class="menu-item-image">

                                    <img
                                        src="<?php echo !empty($item['image']) ? 'uploads/menu-images/' . htmlspecialchars($item['image']) : 'assets/images/no-image.png'; ?>"
                                        alt="<?php echo htmlspecialchars($item['item_name']); ?>"
                                    >

                                    <!-- VEG / NON VEG -->
                                    <div class="food-type <?php echo $item['is_veg'] == 'veg' ? 'veg' : 'nonveg'; ?>">

                                        <span></span>

                                        <?php echo $item['is_veg'] == 'veg' ? 'Veg' : 'Non-Veg'; ?>

                                    </div>

                                </div>


                                <!-- CARD CONTENT -->
                                <div class="menu-item-body">

                                    <h3>
                                        <?php echo htmlspecialchars($item['item_name']); ?>
                                    </h3>

                                    <p class="menu-description">

                                        <?php
                                        $description = trim($item['description']);

                                        if (strlen($description) > 90) {
                                            echo htmlspecialchars(substr($description, 0, 90)) . '...';
                                        } else {
                                            echo htmlspecialchars($description);
                                        }
                                        ?>

                                    </p>


                                    <div class="menu-item-bottom">

                                        <div class="menu-price">
                                            <?php echo formatPrice($item['price']); ?>
                                        </div>

                                        <a
                                            href="item-details.php?id=<?php echo $item['item_id']; ?>"
                                            class="view-item-btn"
                                        >
                                            View
                                            <i class="bi bi-arrow-right"></i>
                                        </a>

                                    </div>

                                </div>

                            </div>

                        <?php endwhile; ?>

                    </div>

                <?php else: ?>

                    <div class="empty-menu">

                        <div class="empty-menu-icon">
                            <i class="bi bi-cup-hot"></i>
                        </div>

                        <h3>No items found</h3>

                        <p>
                            Sorry, there are no items available in this category right now.
                        </p>

                        <a href="menu.php" class="back-menu-btn">
                            <i class="bi bi-arrow-left"></i>
                            View All Menu
                        </a>

                    </div>

                <?php endif; ?>

            </div>

        </main>

    </div>

</div>


<!-- ================= MOBILE OFFCANVAS ================= -->
<div
    class="offcanvas offcanvas-start category-offcanvas"
    tabindex="-1"
    id="categoryOffcanvas"
    aria-labelledby="categoryOffcanvasLabel"
>

    <div class="offcanvas-header">

        <div class="offcanvas-title-area">

            <div class="offcanvas-logo">
                <i class="bi bi-cup-hot-fill"></i>
            </div>

            <div>
                <h5 id="categoryOffcanvasLabel">
                    Categories
                </h5>

                <small>
                    Choose your favourite
                </small>
            </div>

        </div>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
        ></button>

    </div>


    <div class="offcanvas-body">

        <a
            href="menu.php"
            class="category-link mobile-category-link <?php echo $selected_category == 0 ? 'active' : ''; ?>"
        >

            <span class="category-left">

                <span class="category-icon">
                    <i class="bi bi-grid-fill"></i>
                </span>

                <span>All Menu</span>

            </span>

            <i class="bi bi-chevron-right category-arrow"></i>

        </a>


        <?php
        $cat_result->data_seek(0);
        while ($cat = $cat_result->fetch_assoc()):
        ?>

            <a
                href="menu.php?category=<?php echo $cat['category_id']; ?>"
                class="category-link mobile-category-link <?php echo $selected_category == $cat['category_id'] ? 'active' : ''; ?>"
            >

                <span class="category-left">

                    <span class="category-icon">
                        <i class="bi bi-cup-hot-fill"></i>
                    </span>

                    <span>
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </span>

                </span>

                <i class="bi bi-chevron-right category-arrow"></i>

            </a>

        <?php endwhile; ?>

    </div>

</div>


<?php include 'includes/footer.php'; ?>