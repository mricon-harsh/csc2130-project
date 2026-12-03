<?php
// admin/messages.php - Messages sent from the Contact page
$base = "../";
$page_title = "Messages";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_admin($base);

$messages = $conn->query("SELECT * FROM messages ORDER BY id DESC");

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/admin-menu.php"; ?>

    <section class="dashboard-content">
        <h1>Contact Messages</h1>

        <?php if ($messages->num_rows == 0) { ?>
            <p>No messages yet.</p>
        <?php } else { ?>
        <div class="table-wrapper">
        <table>
            <tr><th>Date</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th></tr>
            <?php while ($m = $messages->fetch_assoc()) { ?>
            <tr>
                <td><?php echo e(substr($m["created_at"], 0, 10)); ?></td>
                <td><?php echo e($m["full_name"]); ?></td>
                <td><?php echo e($m["email"]); ?></td>
                <td><?php echo e($m["phone"]); ?></td>
                <td><?php echo e($m["subject"]); ?></td>
                <td><?php echo e($m["message"]); ?></td>
            </tr>
            <?php } ?>
        </table>
        </div>
        <?php } ?>
    </section>
</div>

<?php require_once "../includes/footer.php"; ?>
