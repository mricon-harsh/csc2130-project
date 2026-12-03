<?php
// admin/students.php - List of registered students
$base = "../";
$page_title = "Students";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_admin($base);

$students = $conn->query("SELECT * FROM users WHERE role = 'student' ORDER BY id DESC");

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/admin-menu.php"; ?>

    <section class="dashboard-content">
        <h1>Registered Students</h1>
        <div class="table-wrapper">
        <table>
            <tr><th>Name</th><th>Email</th><th>Phone</th><th>Registered</th></tr>
            <?php while ($s = $students->fetch_assoc()) { ?>
            <tr>
                <td><?php echo e($s["full_name"]); ?></td>
                <td><?php echo e($s["email"]); ?></td>
                <td><?php echo e($s["phone"]); ?></td>
                <td><?php echo e(substr($s["created_at"], 0, 10)); ?></td>
            </tr>
            <?php } ?>
        </table>
        </div>
    </section>
</div>

<?php require_once "../includes/footer.php"; ?>
