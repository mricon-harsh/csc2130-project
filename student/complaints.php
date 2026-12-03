<?php
// student/complaints.php - Send a complaint and see your past complaints
$base = "../";
$page_title = "Complaints";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_student($base);

$user_id = $_SESSION["user_id"];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($subject == "") { $errors[] = "Please enter a subject."; }
    if ($message == "") { $errors[] = "Please describe the problem."; }

    if (empty($errors)) {
        run_query($conn, "INSERT INTO complaints (user_id, subject, message) VALUES (?, ?, ?)",
                  "iss", [$user_id, $subject, $message]);
        set_message("Complaint sent. The admin will look into it.");
        go_to("complaints.php");
    }
}

$complaints = run_query($conn, "SELECT * FROM complaints WHERE user_id = ? ORDER BY id DESC", "i", [$user_id])->get_result();

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/student-menu.php"; ?>

    <section class="dashboard-content">
        <h1>Complaints</h1>
        <?php show_errors($errors); ?>

        <div class="form-box">
            <h3>Submit a New Complaint</h3>
            <form action="complaints.php" method="POST">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" placeholder="e.g. Water problem" required>

                <label for="message">Describe the problem</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <br><br>
                <button type="submit" class="btn">Send Complaint</button>
            </form>
        </div>

        <h3>My Past Complaints</h3>
        <?php if ($complaints->num_rows == 0) { ?>
            <p>No complaints yet.</p>
        <?php } else { ?>
        <div class="table-wrapper">
        <table>
            <tr><th>Date</th><th>Subject</th><th>Message</th><th>Status</th></tr>
            <?php while ($c = $complaints->fetch_assoc()) { ?>
            <tr>
                <td><?php echo e(substr($c["created_at"], 0, 10)); ?></td>
                <td><?php echo e($c["subject"]); ?></td>
                <td><?php echo e($c["message"]); ?></td>
                <td><span class="badge badge-<?php echo e($c["status"]); ?>"><?php echo e($c["status"]); ?></span></td>
            </tr>
            <?php } ?>
        </table>
        </div>
        <?php } ?>
    </section>
</div>

<?php require_once "../includes/footer.php"; ?>
