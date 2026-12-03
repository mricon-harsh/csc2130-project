<?php
// admin/complaints.php - See student complaints and mark them as resolved
$base = "../";
$page_title = "Complaints";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_admin($base);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["resolve_id"])) {
    run_query($conn, "UPDATE complaints SET status = 'resolved' WHERE id = ?", "i", [(int)$_POST["resolve_id"]]);
    set_message("Complaint marked as resolved.");
    go_to("complaints.php");
}

$complaints = $conn->query(
    "SELECT c.*, u.full_name, u.phone
     FROM complaints c JOIN users u ON c.user_id = u.id
     ORDER BY c.id DESC");

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/admin-menu.php"; ?>

    <section class="dashboard-content">
        <h1>Student Complaints</h1>

        <?php if ($complaints->num_rows == 0) { ?>
            <p>No complaints yet.</p>
        <?php } else { ?>
        <div class="table-wrapper">
        <table>
            <tr><th>Date</th><th>Student</th><th>Phone</th><th>Subject</th><th>Message</th><th>Status</th><th>Action</th></tr>
            <?php while ($c = $complaints->fetch_assoc()) { ?>
            <tr>
                <td><?php echo e(substr($c["created_at"], 0, 10)); ?></td>
                <td><?php echo e($c["full_name"]); ?></td>
                <td><?php echo e($c["phone"]); ?></td>
                <td><?php echo e($c["subject"]); ?></td>
                <td><?php echo e($c["message"]); ?></td>
                <td><span class="badge badge-<?php echo e($c["status"]); ?>"><?php echo e($c["status"]); ?></span></td>
                <td>
                    <?php if ($c["status"] == "open") { ?>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="resolve_id" value="<?php echo $c["id"]; ?>">
                        <button type="submit" class="btn btn-small">Mark Resolved</button>
                    </form>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
        </div>
        <?php } ?>
    </section>
</div>

<?php require_once "../includes/footer.php"; ?>
