<?php
// student/my-bookings.php - List of the student's bookings (and cancel)
$base = "../";
$page_title = "My Bookings";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_student($base);

$user_id = $_SESSION["user_id"];

// Cancel a booking (only pending ones, and only the student's own)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cancel_id"])) {
    run_query($conn,
        "UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'",
        "ii", [(int)$_POST["cancel_id"], $user_id]);
    set_message("Booking cancelled.");
    go_to("my-bookings.php");
}

// Get all bookings of this student together with room details
$bookings = run_query($conn,
    "SELECT b.*, r.hostel_name, r.room_number, r.room_type
     FROM bookings b JOIN rooms r ON b.room_id = r.id
     WHERE b.user_id = ? ORDER BY b.id DESC",
    "i", [$user_id])->get_result();

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/student-menu.php"; ?>

    <section class="dashboard-content">
        <h1>My Bookings</h1>

        <?php if ($bookings->num_rows == 0) { ?>
            <p>You have no bookings yet. <a href="../hostels.php">Find a room</a>.</p>
        <?php } else { ?>
        <div class="table-wrapper">
        <table>
            <tr>
                <th>Room</th><th>Move-in</th><th>Months</th><th>Total</th>
                <th>Status</th><th>Payment</th><th>Action</th>
            </tr>
            <?php while ($b = $bookings->fetch_assoc()) { ?>
            <tr>
                <td><?php echo e($b["hostel_name"]); ?> - <?php echo e($b["room_number"]); ?>
                    (<?php echo e(room_type_label($b["room_type"])); ?>)</td>
                <td><?php echo e($b["move_in_date"]); ?></td>
                <td><?php echo e($b["months"]); ?></td>
                <td><?php echo money($b["total_amount"]); ?></td>
                <td><span class="badge badge-<?php echo e($b["status"]); ?>"><?php echo e($b["status"]); ?></span></td>
                <td><span class="badge badge-<?php echo e($b["payment_status"]); ?>"><?php echo e($b["payment_status"]); ?></span></td>
                <td>
                    <?php if ($b["status"] == "pending") { ?>
                    <form method="POST" class="inline-form confirm-form" data-message="Cancel this booking?">
                        <input type="hidden" name="cancel_id" value="<?php echo $b["id"]; ?>">
                        <button type="submit" class="btn btn-danger btn-small">Cancel</button>
                    </form>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
        </div>
        <p class="note">Payment: after your booking is approved, pay the landlord/admin in person or by M-Pesa. The admin will mark it as paid.</p>
        <?php } ?>
    </section>
</div>

<?php require_once "../includes/footer.php"; ?>
