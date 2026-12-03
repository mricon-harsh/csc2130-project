<?php
// student/dashboard.php - Student home page
$base = "../";                       // we are inside a folder, so go one level up
$page_title = "Student Dashboard";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_student($base);

$user_id = $_SESSION["user_id"];

// Count this student's bookings by status
$pending  = count_rows($conn, "SELECT COUNT(*) AS total FROM bookings WHERE user_id = $user_id AND status = 'pending'");
$approved = count_rows($conn, "SELECT COUNT(*) AS total FROM bookings WHERE user_id = $user_id AND status = 'approved'");
$open     = count_rows($conn, "SELECT COUNT(*) AS total FROM complaints WHERE user_id = $user_id AND status = 'open'");

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/student-menu.php"; ?>

    <section class="dashboard-content">
        <h1>Welcome, <?php echo e($_SESSION["full_name"]); ?></h1>

        <div class="stats">
            <div class="stat-box"><h2><?php echo $pending; ?></h2><p>Pending Bookings</p></div>
            <div class="stat-box"><h2><?php echo $approved; ?></h2><p>Approved Bookings</p></div>
            <div class="stat-box"><h2><?php echo $open; ?></h2><p>Open Complaints</p></div>
        </div>

        <p><a href="../hostels.php" class="btn">Find a Room</a>
           <a href="my-bookings.php" class="btn btn-grey">View My Bookings</a></p>
    </section>
</div>

<?php require_once "../includes/footer.php"; ?>
