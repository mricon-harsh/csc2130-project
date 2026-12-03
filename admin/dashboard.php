<?php
// admin/dashboard.php - Admin home page with totals
$base = "../";
$page_title = "Admin Dashboard";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_admin($base);

// Count things in the database
$students   = count_rows($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'student'");
$rooms      = count_rows($conn, "SELECT COUNT(*) AS total FROM rooms");
$available  = count_rows($conn, "SELECT COUNT(*) AS total FROM rooms WHERE status = 'available'");
$pending    = count_rows($conn, "SELECT COUNT(*) AS total FROM bookings WHERE status = 'pending'");
$complaints = count_rows($conn, "SELECT COUNT(*) AS total FROM complaints WHERE status = 'open'");
$messages   = count_rows($conn, "SELECT COUNT(*) AS total FROM messages");
$income     = count_rows($conn, "SELECT COALESCE(SUM(total_amount), 0) AS total FROM bookings WHERE payment_status = 'paid'");

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/admin-menu.php"; ?>

    <section class="dashboard-content">
        <h1>Admin Dashboard</h1>

        <div class="stats">
            <div class="stat-box"><h2><?php echo $students; ?></h2><p>Students</p></div>
            <div class="stat-box"><h2><?php echo $rooms; ?></h2><p>Total Rooms</p></div>
            <div class="stat-box"><h2><?php echo $available; ?></h2><p>Available Rooms</p></div>
            <div class="stat-box"><h2><?php echo $pending; ?></h2><p>Pending Bookings</p></div>
            <div class="stat-box"><h2><?php echo $complaints; ?></h2><p>Open Complaints</p></div>
            <div class="stat-box"><h2><?php echo $messages; ?></h2><p>Contact Messages</p></div>
            <div class="stat-box"><h2><?php echo money($income); ?></h2><p>Income (paid bookings)</p></div>
        </div>
    </section>
</div>

<?php require_once "../includes/footer.php"; ?>
