<?php
// admin/bookings.php - Approve or reject bookings and mark them as paid
$base = "../";
$page_title = "Bookings";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_admin($base);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $booking_id = (int)($_POST["booking_id"] ?? 0);
    $action     = $_POST["action"] ?? "";

    $booking = run_query($conn, "SELECT * FROM bookings WHERE id = ?", "i", [$booking_id])->get_result()->fetch_assoc();

    if ($booking) {
        if ($action == "approve" && $booking["status"] == "pending") {
            // Make sure the room is still free
            $room = run_query($conn, "SELECT status FROM rooms WHERE id = ?", "i", [$booking["room_id"]])->get_result()->fetch_assoc();
            if ($room["status"] == "available") {
                run_query($conn, "UPDATE bookings SET status = 'approved' WHERE id = ?", "i", [$booking_id]);
                run_query($conn, "UPDATE rooms SET status = 'booked' WHERE id = ?", "i", [$booking["room_id"]]);
                set_message("Booking approved. The room is now marked as booked.");
            } else {
                set_message("That room is already booked by someone else.", "error");
            }

        } elseif ($action == "reject" && $booking["status"] == "pending") {
            run_query($conn, "UPDATE bookings SET status = 'rejected' WHERE id = ?", "i", [$booking_id]);
            set_message("Booking rejected.");

        } elseif ($action == "paid" && $booking["status"] == "approved") {
            run_query($conn, "UPDATE bookings SET payment_status = 'paid' WHERE id = ?", "i", [$booking_id]);
            set_message("Booking marked as paid.");
        }
    }
    go_to("bookings.php");
}

$bookings = $conn->query(
    "SELECT b.*, u.full_name, u.phone, r.hostel_name, r.room_number
     FROM bookings b
     JOIN users u ON b.user_id = u.id
     JOIN rooms r ON b.room_id = r.id
     ORDER BY b.id DESC");

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/admin-menu.php"; ?>

    <section class="dashboard-content">
        <h1>Bookings</h1>

        <?php if ($bookings->num_rows == 0) { ?>
            <p>No bookings yet.</p>
        <?php } else { ?>
        <div class="table-wrapper">
        <table>
            <tr>
                <th>Student</th><th>Phone</th><th>Room</th><th>Move-in</th><th>Months</th>
                <th>Total</th><th>Status</th><th>Payment</th><th>Actions</th>
            </tr>
            <?php while ($b = $bookings->fetch_assoc()) { ?>
            <tr>
                <td><?php echo e($b["full_name"]); ?></td>
                <td><?php echo e($b["phone"]); ?></td>
                <td><?php echo e($b["hostel_name"]); ?> - <?php echo e($b["room_number"]); ?></td>
                <td><?php echo e($b["move_in_date"]); ?></td>
                <td><?php echo e($b["months"]); ?></td>
                <td><?php echo money($b["total_amount"]); ?></td>
                <td><span class="badge badge-<?php echo e($b["status"]); ?>"><?php echo e($b["status"]); ?></span></td>
                <td><span class="badge badge-<?php echo e($b["payment_status"]); ?>"><?php echo e($b["payment_status"]); ?></span></td>
                <td>
                    <?php if ($b["status"] == "pending") { ?>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="booking_id" value="<?php echo $b["id"]; ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="btn btn-small">Approve</button>
                        </form>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="booking_id" value="<?php echo $b["id"]; ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="btn btn-danger btn-small">Reject</button>
                        </form>
                    <?php } elseif ($b["status"] == "approved" && $b["payment_status"] == "unpaid") { ?>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="booking_id" value="<?php echo $b["id"]; ?>">
                            <input type="hidden" name="action" value="paid">
                            <button type="submit" class="btn btn-small">Mark Paid</button>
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
