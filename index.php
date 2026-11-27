<?php
include 'config/db.php';
include 'includes/functions.php';
include 'includes/header.php';

$popular_sql = "SELECT * FROM menu_items 
                WHERE is_available = 1 
                ORDER BY item_id DESC 
                LIMIT 6";
$popular_result = $conn->query($popular_sql);

$cat_sql = "SELECT * FROM categories WHERE status = 'active' ORDER BY category_name ASC";
$cat_result = $conn->query($cat_sql);

$active_order = null;
$recent_orders = null;

if (isUserLoggedIn()) {

    $user_id = $_SESSION['user_id'];

    $active_sql = "SELECT o.*, 
                   (SELECT COUNT(*) FROM order_items oi WHERE oi.order_id = o.order_id) AS item_count
                   FROM orders o
                   WHERE o.user_id = ?
                   AND o.order_status IN ('pending','confirmed','preparing','ready','out_for_delivery')
                   ORDER BY o.order_id DESC
                   LIMIT 1";

    $active_stmt = $conn->prepare($active_sql);
    $active_stmt->bind_param("i", $user_id);
    $active_stmt->execute();
    $active_order_result = $active_stmt->get_result();

    if ($active_order_result->num_rows > 0) {
        $active_order = $active_order_result->fetch_assoc();
    }

    $recent_sql = "SELECT * FROM orders
                   WHERE user_id = ?
                   ORDER BY order_id DESC
                   LIMIT 4";

    $recent_stmt = $conn->prepare($recent_sql);
    $recent_stmt->bind_param("i", $user_id);
    $recent_stmt->execute();
    $recent_orders = $recent_stmt->get_result();
}
?>

<div class="home-page">

    <!-- HERO -->
    <section class="cafe-hero">

        <div class="hero-image"></div>
        <div class="hero-overlay"></div>

        <div class="hero-content">

            <span class="hero-small-title">
                WELCOME TO 360 DEGREE CAFE
            </span>

            <h1>
                Good Coffee.<br>
                Good Food.<br>
                <span>Good Moments.</span>
            </h1>

            <p>
                Freshly prepared food, handcrafted coffee and a cozy place
                made for your everyday moments.
            </p>

            <div class="hero-buttons">
                <a href="menu.php" class="hero-main-btn">
                    Explore Menu
                    <i class="bi bi-arrow-right"></i>
                </a>

                <a href="reservation.php" class="hero-outline-btn">
                    Reserve a Table
                </a>
            </div>

        </div>

        <div class="hero-bottom-info">

            <div>
                <i class="bi bi-cup-hot-fill"></i>
                <span>Freshly Brewed</span>
            </div>

            <div>
                <i class="bi bi-heart-fill"></i>
                <span>Made With Love</span>
            </div>

            <div>
                <i class="bi bi-stars"></i>
                <span>Premium Taste</span>
            </div>

        </div>

    </section>


    <!-- INTRO -->
    <section class="cafe-intro">

        <div class="intro-image">
            <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1000&q=85"
                 alt="Cafe">
            
            <div class="intro-image-label">
                <strong>360°</strong>
                <span>of great taste</span>
            </div>
        </div>

        <div class="intro-content">

            <span class="section-label">OUR STORY</span>

            <h2>
                A little place for
                <span>big moments.</span>
            </h2>

            <p>
                At 360 Degree Cafe, every cup and every plate is prepared
                with care. From your first morning coffee to an evening
                with friends, we create simple food and drinks that make
                your day better.
            </p>

            <p>
                Come for the coffee. Stay for the conversations.
            </p>

            <a href="about.php" class="text-arrow">
                Discover our story
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </section>


    <!-- CATEGORIES -->
    <section class="home-section categories-section">

        <div class="section-heading">

            <div>
                <span class="section-label">WHAT ARE YOU CRAVING?</span>
                <h2>Pick your favourite.</h2>
            </div>

            <a href="menu.php" class="view-all-link">
                View full menu
                <i class="bi bi-arrow-up-right"></i>
            </a>

        </div>


        <div class="category-showcase">

            <?php
            $category_count = 0;

            while ($cat = $cat_result->fetch_assoc()) {

                if ($category_count >= 6) {
                    break;
                }

                $category_count++;

                $category_image = '';

                if (isset($cat['category_image']) && !empty($cat['category_image'])) {
                    $category_image = $cat['category_image'];
                }
            ?>

                <a href="menu.php?category=<?php echo $cat['category_id']; ?>"
                   class="category-showcase-item">

                    <div class="category-picture">

                        <?php if (!empty($category_image)) { ?>

                            <img src="/360degree/uploads/menu-images/<?php echo htmlspecialchars($category_image); ?>"
                                 alt="<?php echo htmlspecialchars($cat['category_name']); ?>">

                        <?php } else { ?>

                            <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=800&q=80"
                                 alt="Cafe">

                        <?php } ?>

                        <div class="category-dark"></div>

                        <div class="category-text">

                            <span>EXPLORE</span>

                            <h3>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </h3>

                            <i class="bi bi-arrow-up-right"></i>

                        </div>

                    </div>

                </a>

            <?php } ?>

        </div>

    </section>


    <!-- POPULAR FOOD -->
    <section class="popular-section">

        <div class="popular-top">

            <div>
                <span class="section-label">FROM OUR KITCHEN</span>

                <h2>
                    Made fresh.<br>
                    <span>Served happy.</span>
                </h2>
            </div>

            <p>
                Discover some of the favourites our customers keep
                coming back for.
            </p>

        </div>


        <div class="food-showcase-list">

            <?php
            $food_index = 0;

            while ($item = $popular_result->fetch_assoc()) {

                $food_index++;

                $food_image = '';

                if (!empty($item['image'])) {
                    $food_image = "/360degree/uploads/menu-images/" . $item['image'];
                }
            ?>

                <div class="food-showcase-row">

                    <div class="food-number">
                        <?php echo str_pad($food_index, 2, '0', STR_PAD_LEFT); ?>
                    </div>


                    <div class="food-showcase-image">

                        <?php if (!empty($food_image)) { ?>

                            <img src="<?php echo htmlspecialchars($food_image); ?>"
                                 alt="<?php echo htmlspecialchars($item['item_name']); ?>">

                        <?php } else { ?>

                            <div class="food-no-image">
                                <i class="bi bi-cup-hot"></i>
                            </div>

                        <?php } ?>

                        <?php if ($food_index == 1) { ?>

                            <span class="popular-stamp">
                                CUSTOMER<br>FAVOURITE
                            </span>

                        <?php } ?>

                    </div>


                    <div class="food-showcase-info">

                        <div class="food-title-line">

                            <h3>
                                <?php echo htmlspecialchars($item['item_name']); ?>
                            </h3>

                            <span class="food-price">
                                ₹<?php echo number_format($item['price'], 2); ?>
                            </span>

                        </div>


                        <div class="food-description">

                            <?php
                            echo htmlspecialchars(
                                mb_strimwidth(
                                    $item['description'] ?? '',
                                    0,
                                    130,
                                    '...'
                                )
                            );
                            ?>

                        </div>


                        <div class="food-bottom">

                            <?php if ($item['is_veg'] == 'veg') { ?>

                                <span class="veg-mark">
                                    <i class="bi bi-circle-fill"></i>
                                    Veg
                                </span>

                            <?php } else { ?>

                                <span class="nonveg-mark">
                                    <i class="bi bi-circle-fill"></i>
                                    Non-Veg
                                </span>

                            <?php } ?>


                            <a href="item-details.php?id=<?php echo $item['item_id']; ?>"
                               class="food-view-btn">

                                View item
                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>


        <div class="menu-center-button">

            <a href="menu.php">
                Explore Everything
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>

    </section>


    <!-- HOW IT WORKS -->
    <section class="how-section">

        <div class="section-heading centered">

            <div>
                <span class="section-label">SIMPLE & EASY</span>
                <h2>From craving to table.</h2>
            </div>

        </div>


        <div class="steps-line">

            <div class="step-item">

                <div class="step-icon">
                    <span>01</span>
                    <i class="bi bi-menu-button-wide-fill"></i>
                </div>

                <h3>Choose your food</h3>

                <p>
                    Explore our menu and pick whatever makes
                    your taste buds happy.
                </p>

            </div>


            <div class="step-connector"></div>


            <div class="step-item">

                <div class="step-icon">
                    <span>02</span>
                    <i class="bi bi-bag-heart-fill"></i>
                </div>

                <h3>Place your order</h3>

                <p>
                    Add your favourites to cart and place
                    your order in just a few clicks.
                </p>

            </div>


            <div class="step-connector"></div>


            <div class="step-item">

                <div class="step-icon">
                    <span>03</span>
                    <i class="bi bi-emoji-smile-fill"></i>
                </div>

                <h3>Enjoy your meal</h3>

                <p>
                    Sit back, relax and enjoy freshly prepared
                    food from our kitchen.
                </p>

            </div>

        </div>

    </section>


    <!-- ACTIVE ORDER -->
    <?php if ($active_order) { ?>

        <section class="order-tracking-section">

            <div class="tracking-left">

                <span class="section-label">YOUR ORDER</span>

                <h2>
                    We're preparing<br>
                    something <span>delicious.</span>
                </h2>

                <p>
                    Order #<?php echo $active_order['order_id']; ?>
                    is currently
                    <strong>
                        <?php echo ucfirst(str_replace('_', ' ', $active_order['order_status'])); ?>
                    </strong>.
                </p>

                <a href="my-orders.php" class="tracking-button">
                    Track My Order
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>


            <div class="tracking-visual">

                <div class="coffee-circle">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>

                <div class="tracking-decoration one"></div>
                <div class="tracking-decoration two"></div>

            </div>

        </section>

    <?php } ?>


    <!-- RECENT ORDERS -->
    <?php if ($recent_orders && $recent_orders->num_rows > 0) { ?>

        <section class="recent-orders-section">

            <div class="section-heading">

                <div>
                    <span class="section-label">YOUR ACTIVITY</span>
                    <h2>Recent orders.</h2>
                </div>

                <a href="my-orders.php" class="view-all-link">
                    View all
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>


            <div class="recent-order-list">

                <?php while ($order = $recent_orders->fetch_assoc()) { ?>

                    <a href="my-orders.php" class="recent-order-item">

                        <div class="recent-order-left">

                            <div class="recent-order-icon">
                                <i class="bi bi-bag-heart-fill"></i>
                            </div>

                            <div>

                                <strong>
                                    Order #<?php echo $order['order_id']; ?>
                                </strong>

                            </div>

                        </div>


                        <div class="recent-order-middle">

                            ₹<?php echo number_format($order['total_amount'], 2); ?>

                        </div>


                        <div class="recent-order-status">

                            <?php echo ucfirst(str_replace('_', ' ', $order['order_status'])); ?>

                            <i class="bi bi-arrow-right"></i>

                        </div>

                    </a>

                <?php } ?>

            </div>

        </section>

    <?php } ?>


    <!-- FINAL CTA -->
    <section class="cafe-final-cta">

        <div class="cta-background"></div>

        <div class="cta-content">

            <span>YOUR TABLE IS WAITING</span>

            <h2>
                Make today<br>
                a little more <em>delicious.</em>
            </h2>

            <div class="cta-buttons">

                <a href="menu.php">
                    Order Something Good
                    <i class="bi bi-arrow-right"></i>
                </a>

                <a href="reservation.php" class="cta-light-btn">
                    Book a Table
                </a>

            </div>

        </div>

    </section>

</div>

<?php include 'includes/footer.php'; ?>