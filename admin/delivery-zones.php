<?php
include '../config/db.php';
include '../includes/functions.php';
requireAdminLogin();

// ---------- ADD NEW ZONE ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_zone'])) {

    $pincode = sanitize($conn, $_POST['pincode']);
    $area_name = sanitize($conn, $_POST['area_name']);
    $charge = (float)$_POST['delivery_charge'];

    $sql = "INSERT INTO delivery_zones (pincode, area_name, delivery_charge, status)
            VALUES (?, ?, ?, 'active')";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssd", $pincode, $area_name, $charge);

    if ($stmt->execute()) {
        $_SESSION['delivery_toast'] = 'Delivery zone added successfully.';
    } else {
        $_SESSION['delivery_toast'] = 'This pincode already exists in the list.';
    }

    header("Location: delivery-zones.php");
    exit;
}


// ---------- UPDATE ZONE ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_zone'])) {

    $zone_id = (int)$_POST['zone_id'];
    $area_name = sanitize($conn, $_POST['area_name']);
    $charge = (float)$_POST['delivery_charge'];

    $sql = "UPDATE delivery_zones
            SET area_name = ?, delivery_charge = ?
            WHERE zone_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdi", $area_name, $charge, $zone_id);
    $stmt->execute();

    $_SESSION['delivery_toast'] = 'Delivery zone updated successfully.';

    header("Location: delivery-zones.php");
    exit;
}


// ---------- DELETE ZONE ----------
if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM delivery_zones WHERE zone_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION['delivery_toast'] = 'Delivery zone deleted successfully.';

    header("Location: delivery-zones.php");
    exit;
}


// ---------- TOGGLE STATUS ----------
if (isset($_GET['toggle'])) {

    $id = (int)$_GET['toggle'];

    $conn->query(
        "UPDATE delivery_zones
         SET status = IF(status='active','inactive','active')
         WHERE zone_id = $id"
    );

    $_SESSION['delivery_toast'] = 'Delivery zone status updated.';

    header("Location: delivery-zones.php");
    exit;
}


// ---------- FETCH ZONES ----------
$zones = $conn->query(
    "SELECT * FROM delivery_zones
     ORDER BY delivery_charge ASC"
);


// ---------- STATS ----------
$total_zones = 0;
$active_zones = 0;
$inactive_zones = 0;
$free_zones = 0;

$zones_data = [];

while ($zone = $zones->fetch_assoc()) {

    $zones_data[] = $zone;

    $total_zones++;

    if ($zone['status'] == 'active') {
        $active_zones++;
    } else {
        $inactive_zones++;
    }

    if ((float)$zone['delivery_charge'] == 0) {
        $free_zones++;
    }
}


include '../includes/admin-header.php';
?>

<style>

/* ================= PAGE ================= */

.delivery-page {
    width: 100%;
}


/* ================= HEADER ================= */

.delivery-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
}

.delivery-heading {
    display: flex;
    align-items: center;
    gap: 14px;
}

.delivery-heading-icon {
    width: 48px;
    height: 48px;
    border-radius: 13px;
    background: #f8eee5;
    color: #8b5e3c;
    border: 1px solid #ead8c8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    transition: 0.25s ease;
}

.delivery-heading:hover .delivery-heading-icon {
    background: #8b5e3c;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(139, 94, 60, 0.22);
}

.delivery-title {
    margin: 0;
    font-family: 'DM Serif Display', serif;
    font-size: 28px;
    color: #4b2e1f;
}

.delivery-subtitle {
    margin: 3px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    color: #91837a;
}

.delivery-description {
    margin: 0 0 22px 62px;
    max-width: 850px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    line-height: 1.7;
    color: #8c7e75;
}


/* ================= STATS ================= */

.delivery-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.delivery-stat {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 14px;
    padding: 17px 18px;
    display: flex;
    align-items: center;
    gap: 13px;
    transition: 0.25s ease;
}

.delivery-stat:hover {
    transform: translateY(-4px);
    border-color: #d7c1af;
    box-shadow: 0 10px 25px rgba(75, 46, 31, 0.09);
}

.delivery-stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.delivery-stat-icon.total {
    background: #f8eee5;
    color: #8b5e3c;
}

.delivery-stat-icon.active {
    background: #edf7ef;
    color: #4d8a5c;
}

.delivery-stat-icon.free {
    background: #fff6df;
    color: #a47718;
}

.delivery-stat-icon.inactive {
    background: #fdf0ef;
    color: #b94a48;
}

.delivery-stat-label {
    margin: 0 0 3px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.45px;
    font-weight: 600;
    color: #93867d;
}

.delivery-stat-number {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: #4b2e1f;
}


/* ================= MAIN GRID ================= */

.delivery-grid {
    display: grid;
    grid-template-columns: 340px minmax(0, 1fr);
    gap: 20px;
    align-items: start;
}


/* ================= CARDS ================= */

.delivery-card {
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 17px;
    box-shadow: 0 7px 24px rgba(75, 46, 31, 0.055);
    overflow: hidden;
}

.delivery-card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #eee4dc;
}

.delivery-card-title {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #4b2e1f;
}

.delivery-card-subtitle {
    margin: 4px 0 0;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #978a81;
}

.delivery-form {
    padding: 20px;
}


/* ================= FORM ================= */

.delivery-label {
    display: block;
    margin-bottom: 7px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    color: #66574e;
}

.delivery-input {
    width: 100%;
    height: 39px;
    padding: 8px 11px;
    border: 1px solid #dfd2c8;
    border-radius: 8px;
    background: #fff;
    color: #51443c;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    outline: none;
    transition: 0.2s ease;
}

.delivery-input:focus {
    border-color: #a78367;
    box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.08);
}

.delivery-input:hover {
    border-color: #c7ad98;
}

.delivery-help {
    display: block;
    margin-top: 6px;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    color: #9b8d84;
}


/* ================= ADD BUTTON ================= */

.add-zone-btn {
    width: 100%;
    height: 40px;
    border: 1px solid #8b5e3c;
    border-radius: 9px;
    background: #8b5e3c;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    cursor: pointer;
    transition: 0.2s ease;
}

.add-zone-btn:hover {
    background: #70482f;
    border-color: #70482f;
    transform: translateY(-2px);
    box-shadow: 0 7px 15px rgba(139, 94, 60, 0.22);
}


/* ================= LIST HEADER ================= */

.zone-list-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.zone-count {
    background: #f8eee5;
    color: #8b5e3c;
    border: 1px solid #ead8c8;
    padding: 6px 10px;
    border-radius: 20px;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 600;
}


/* ================= TABLE ================= */

.zone-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.zone-table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
}

.zone-table thead th {
    background: #fcf8f4;
    padding: 14px 15px;
    border-bottom: 1px solid #eadfd5;
    color: #786b62;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.45px;
    white-space: nowrap;
}

.zone-table tbody td {
    padding: 13px 15px;
    border-bottom: 1px solid #f1e9e3;
    color: #5e5149;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    vertical-align: middle;
}

.zone-table tbody tr {
    transition: background 0.2s ease;
}

.zone-table tbody tr:hover {
    background: #fcf8f4;
}

.zone-table tbody tr:last-child td {
    border-bottom: none;
}


/* ================= PINCODE ================= */

.pincode-box {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #4b2e1f;
    font-weight: 700;
}

.pincode-box i {
    color: #a78367;
    font-size: 12px;
}


/* ================= INLINE INPUT ================= */

.inline-input {
    width: 100%;
    height: 35px;
    padding: 7px 9px;
    border: 1px solid #e1d5cc;
    border-radius: 7px;
    background: #fff;
    color: #5b4d44;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    outline: none;
    transition: 0.2s ease;
}

.inline-input:hover,
.inline-input:focus {
    border-color: #b99576;
    box-shadow: 0 0 0 3px rgba(139, 94, 60, 0.06);
}

.charge-input {
    width: 95px;
}


/* ================= STATUS ================= */

.zone-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    min-width: 92px;
    padding: 7px 10px;
    border-radius: 20px;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 700;
    transition: 0.2s ease;
}

.zone-status.active {
    color: #4d8a5c;
    background: #edf7ef;
    border: 1px solid #d8eadb;
}

.zone-status.inactive {
    color: #8b817a;
    background: #f3f1ef;
    border: 1px solid #e3ded9;
}

.zone-status.active:hover {
    background: #4d8a5c;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(77, 138, 92, 0.18);
}

.zone-status.inactive:hover {
    background: #8b817a;
    color: #fff;
    transform: translateY(-2px);
}


/* ================= ACTIONS ================= */

.zone-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.zone-action {
    height: 34px;
    padding: 0 10px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border: 1px solid transparent;
    font-family: 'Poppins', sans-serif;
    font-size: 9px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: 0.2s ease;
    white-space: nowrap;
}

.zone-action i {
    font-size: 12px;
}

.save-zone {
    color: #8b5e3c;
    background: #f8eee5;
    border-color: #ead8c8;
}

.save-zone:hover {
    color: #fff;
    background: #8b5e3c;
    border-color: #8b5e3c;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(139, 94, 60, 0.18);
}

.delete-zone {
    color: #b94a48;
    background: #fdf0ef;
    border-color: #f1d3d1;
}

.delete-zone:hover {
    color: #fff;
    background: #b94a48;
    border-color: #b94a48;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(185, 74, 72, 0.18);
}


/* ================= EMPTY ================= */

.empty-zone {
    padding: 55px 20px;
    text-align: center;
}

.empty-zone-icon {
    width: 58px;
    height: 58px;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: #f8eee5;
    color: #a78367;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.empty-zone-title {
    margin: 0 0 5px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: #4b2e1f;
}

.empty-zone-text {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    color: #978a81;
}


/* ================= TOAST ================= */

.delivery-toast {
    position: fixed;
    top: 85px;
    right: 25px;
    z-index: 9999;
    min-width: 285px;
    background: #fff;
    border: 1px solid #d8c9bd;
    border-left: 4px solid #8b5e3c;
    border-radius: 11px;
    padding: 13px 16px;
    box-shadow: 0 12px 30px rgba(75, 46, 31, 0.15);
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    color: #5b4b42;
    animation: deliveryToastIn 0.3s ease;
}

.delivery-toast i {
    color: #4d8a5c;
    font-size: 17px;
}

@keyframes deliveryToastIn {

    from {
        opacity: 0;
        transform: translateY(-10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }

}


/* ================= MODAL ================= */

.zone-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(45, 31, 22, 0.45);
    backdrop-filter: blur(4px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    padding: 20px;
}

.zone-modal-overlay.show {
    display: flex;
}

.zone-modal {
    width: 100%;
    max-width: 390px;
    background: #fff;
    border: 1px solid #eadfd5;
    border-radius: 17px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 20px 60px rgba(45, 31, 22, 0.22);
    animation: zoneModalIn 0.25s ease;
}

@keyframes zoneModalIn {

    from {
        opacity: 0;
        transform: translateY(12px) scale(0.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

}

.zone-modal-icon {
    width: 55px;
    height: 55px;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: #fdf0ef;
    color: #b94a48;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.zone-modal-title {
    margin: 0 0 6px;
    font-family: 'DM Serif Display', serif;
    font-size: 22px;
    color: #4b2e1f;
}

.zone-modal-text {
    margin: 0 auto 20px;
    max-width: 290px;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    line-height: 1.6;
    color: #8d8077;
}

.zone-modal-actions {
    display: flex;
    justify-content: center;
    gap: 9px;
}

.zone-modal-btn {
    height: 36px;
    padding: 0 15px;
    border-radius: 8px;
    border: 1px solid transparent;
    font-family: 'Poppins', sans-serif;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.cancel-zone-delete {
    background: #f8f4f1;
    border-color: #e5dcd5;
    color: #6d6057;
}

.cancel-zone-delete:hover {
    background: #ebe3dc;
}

.confirm-zone-delete {
    background: #b94a48;
    border-color: #b94a48;
    color: #fff;
}

.confirm-zone-delete:hover {
    background: #983c3a;
    border-color: #983c3a;
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(185, 74, 72, 0.2);
}


/* ================= RESPONSIVE ================= */

@media (max-width: 1100px) {

    .delivery-grid {
        grid-template-columns: 1fr;
    }

    .delivery-stats {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 700px) {

    .delivery-title {
        font-size: 24px;
    }

    .delivery-description {
        margin-left: 0;
    }

    .delivery-stats {
        grid-template-columns: 1fr;
    }

    .delivery-card-header {
        padding: 16px;
    }

    .delivery-form {
        padding: 16px;
    }

    .delivery-toast {
        left: 15px;
        right: 15px;
        min-width: auto;
    }

    .zone-modal-actions {
        flex-direction: column;
    }

    .zone-modal-btn {
        width: 100%;
    }

}

</style>


<div class="delivery-page">

    <!-- ================= HEADER ================= -->

    <div class="delivery-header">

        <div class="delivery-heading">

            <div class="delivery-heading-icon">
                <i class="bi bi-geo-alt-fill"></i>
            </div>

            <div>

                <h1 class="delivery-title">
                    Delivery Zones
                </h1>

                <p class="delivery-subtitle">
                    Manage pincodes and delivery charges
                </p>

            </div>

        </div>

    </div>


    <p class="delivery-description">
        Set delivery charges by pincode. Set the charge to ₹0 for free delivery
        in nearby areas. Pincodes that are not listed will use the default
        out-of-zone delivery fee during checkout.
    </p>


    <!-- ================= STATS ================= -->

    <div class="delivery-stats">

        <div class="delivery-stat">

            <div class="delivery-stat-icon total">
                <i class="bi bi-geo-alt-fill"></i>
            </div>

            <div>

                <p class="delivery-stat-label">
                    Total Zones
                </p>

                <p class="delivery-stat-number">
                    <?php echo $total_zones; ?>
                </p>

            </div>

        </div>


        <div class="delivery-stat">

            <div class="delivery-stat-icon active">
                <i class="bi bi-check-circle-fill"></i>
            </div>

            <div>

                <p class="delivery-stat-label">
                    Active Zones
                </p>

                <p class="delivery-stat-number">
                    <?php echo $active_zones; ?>
                </p>

            </div>

        </div>


        <div class="delivery-stat">

            <div class="delivery-stat-icon free">
                <i class="bi bi-gift-fill"></i>
            </div>

            <div>

                <p class="delivery-stat-label">
                    Free Delivery
                </p>

                <p class="delivery-stat-number">
                    <?php echo $free_zones; ?>
                </p>

            </div>

        </div>


        <div class="delivery-stat">

            <div class="delivery-stat-icon inactive">
                <i class="bi bi-pause-circle-fill"></i>
            </div>

            <div>

                <p class="delivery-stat-label">
                    Inactive Zones
                </p>

                <p class="delivery-stat-number">
                    <?php echo $inactive_zones; ?>
                </p>

            </div>

        </div>

    </div>


    <!-- ================= MAIN CONTENT ================= -->

    <div class="delivery-grid">


        <!-- ================= ADD ZONE ================= -->

        <div class="delivery-card">

            <div class="delivery-card-header">

                <h3 class="delivery-card-title">
                    Add Delivery Zone
                </h3>

                <p class="delivery-card-subtitle">
                    Add a new pincode and delivery charge
                </p>

            </div>


            <form
                method="POST"
                action="delivery-zones.php"
                class="delivery-form"
            >

                <div style="margin-bottom:17px;">

                    <label class="delivery-label">
                        Pincode
                    </label>

                    <input
                        type="text"
                        name="pincode"
                        class="delivery-input"
                        maxlength="10"
                        placeholder="Enter pincode"
                        required
                    >

                </div>


                <div style="margin-bottom:17px;">

                    <label class="delivery-label">
                        Area Name
                    </label>

                    <input
                        type="text"
                        name="area_name"
                        class="delivery-input"
                        placeholder="e.g. Near Cafe (0-2 km)"
                    >

                </div>


                <div style="margin-bottom:20px;">

                    <label class="delivery-label">
                        Delivery Charge (₹)
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="delivery_charge"
                        class="delivery-input"
                        value="0"
                        required
                    >

                    <small class="delivery-help">
                        Enter ₹0 for free delivery.
                    </small>

                </div>


                <button
                    type="submit"
                    name="add_zone"
                    class="add-zone-btn"
                >
                    <i class="bi bi-plus-lg"></i>
                    Add Delivery Zone
                </button>

            </form>

        </div>


        <!-- ================= ZONES LIST ================= -->

        <div class="delivery-card">

            <div class="delivery-card-header zone-list-header">

                <div>

                    <h3 class="delivery-card-title">
                        Delivery Zone List
                    </h3>

                    <p class="delivery-card-subtitle">
                        Update charges or activate/deactivate zones
                    </p>

                </div>

                <span class="zone-count">
                    <?php echo $total_zones; ?> Zones
                </span>

            </div>


            <div class="zone-table-wrap">

                <?php if ($total_zones > 0): ?>

                    <table class="zone-table">

                        <thead>

                            <tr>
                                <th>Pincode</th>
                                <th>Area</th>
                                <th>Charge</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($zones_data as $zone): ?>

                                <tr>

                                    <!-- PINCODE -->

                                    <td>

                                        <span class="pincode-box">

                                            <i class="bi bi-pin-map-fill"></i>

                                            <?php
                                            echo htmlspecialchars(
                                                $zone['pincode']
                                            );
                                            ?>

                                        </span>

                                    </td>


                                    <!-- AREA -->

                                    <td>

                                        <form
                                            method="POST"
                                            action="delivery-zones.php"
                                            style="display:flex;align-items:center;gap:7px;"
                                        >

                                            <input
                                                type="hidden"
                                                name="zone_id"
                                                value="<?php echo (int)$zone['zone_id']; ?>"
                                            >

                                            <input
                                                type="text"
                                                name="area_name"
                                                value="<?php echo htmlspecialchars($zone['area_name']); ?>"
                                                class="inline-input"
                                            >

                                    </td>


                                    <!-- CHARGE -->

                                    <td>

                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                name="delivery_charge"
                                                value="<?php echo htmlspecialchars($zone['delivery_charge']); ?>"
                                                class="inline-input charge-input"
                                            >

                                    </td>


                                    <!-- STATUS -->

                                    <td>

                                        <a
                                            href="delivery-zones.php?toggle=<?php echo (int)$zone['zone_id']; ?>"
                                            class="zone-status <?php echo $zone['status'] == 'active' ? 'active' : 'inactive'; ?>"
                                        >

                                            <i class="bi <?php echo $zone['status'] == 'active' ? 'bi-check-circle-fill' : 'bi-pause-circle-fill'; ?>"></i>

                                            <?php
                                            echo ucfirst(
                                                htmlspecialchars(
                                                    $zone['status']
                                                )
                                            );
                                            ?>

                                        </a>

                                    </td>


                                    <!-- ACTION -->

                                    <td>

                                        <div class="zone-actions">

                                            <button
                                                type="submit"
                                                name="update_zone"
                                                class="zone-action save-zone"
                                            >
                                                <i class="bi bi-check2"></i>
                                                Save
                                            </button>

                                            </form>


                                            <button
                                                type="button"
                                                class="zone-action delete-zone"
                                                onclick="openDeleteModal(
                                                    <?php echo (int)$zone['zone_id']; ?>
                                                )"
                                            >
                                                <i class="bi bi-trash3-fill"></i>
                                                Delete
                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                <?php else: ?>

                    <div class="empty-zone">

                        <div class="empty-zone-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <h3 class="empty-zone-title">
                            No Delivery Zones
                        </h3>

                        <p class="empty-zone-text">
                            Add your first delivery zone using the form.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- ================= DELETE MODAL ================= -->

<div
    class="zone-modal-overlay"
    id="zoneDeleteModal"
>

    <div class="zone-modal">

        <div class="zone-modal-icon">
            <i class="bi bi-trash3-fill"></i>
        </div>

        <h3 class="zone-modal-title">
            Delete Delivery Zone?
        </h3>

        <p class="zone-modal-text">
            Are you sure you want to delete this delivery zone?
            This action cannot be undone.
        </p>

        <div class="zone-modal-actions">

            <button
                type="button"
                class="zone-modal-btn cancel-zone-delete"
                onclick="closeDeleteModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="zone-modal-btn confirm-zone-delete"
                onclick="confirmDeleteZone()"
            >
                <i class="bi bi-trash3-fill"></i>
                Delete Zone
            </button>

        </div>

    </div>

</div>


<!-- ================= TOAST ================= -->

<?php if (isset($_SESSION['delivery_toast'])): ?>

    <div
        class="delivery-toast"
        id="deliveryToast"
    >

        <i class="bi bi-check-circle-fill"></i>

        <span>
            <?php
            echo htmlspecialchars(
                $_SESSION['delivery_toast']
            );
            ?>
        </span>

    </div>

<?php
unset($_SESSION['delivery_toast']);
endif;
?>


<script>

let deleteZoneId = null;


// ---------- OPEN MODAL ----------

function openDeleteModal(id) {

    deleteZoneId = id;

    document
        .getElementById('zoneDeleteModal')
        .classList.add('show');

}


// ---------- CLOSE MODAL ----------

function closeDeleteModal() {

    deleteZoneId = null;

    document
        .getElementById('zoneDeleteModal')
        .classList.remove('show');

}


// ---------- CONFIRM DELETE ----------

function confirmDeleteZone() {

    if (deleteZoneId !== null) {

        window.location.href =
            'delivery-zones.php?delete=' + deleteZoneId;

    }

}


// ---------- CLICK OUTSIDE MODAL ----------

document
    .getElementById('zoneDeleteModal')
    .addEventListener('click', function(e) {

        if (e.target === this) {
            closeDeleteModal();
        }

    });


// ---------- ESC KEY ----------

document.addEventListener('keydown', function(e) {

    if (e.key === 'Escape') {
        closeDeleteModal();
    }

});


// ---------- TOAST ----------

setTimeout(function() {

    const toast =
        document.getElementById('deliveryToast');

    if (toast) {

        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';
        toast.style.transition = '0.3s ease';

        setTimeout(function() {

            toast.remove();

        }, 300);

    }

}, 3000);

</script>


<?php include '../includes/admin-footer.php'; ?>