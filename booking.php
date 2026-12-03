<?php
// booking.php - A student books a room (booking.php?id=3)
$base = "";
$page_title = "Book a Room";
$page_css = "hostels.css";
$page_js = "booking.js";
require_once "includes/functions.php";

require_student($base);   // only logged-in students can book

// Find the room
$room_id = (int)($_GET["id"] ?? $_POST["room_id"] ?? 0);
$room = run_query($conn, "SELECT * FROM rooms WHERE id = ?", "i", [$room_id])->get_result()->fetch_assoc();

if (!$room || $room["status"] != "available") {
    set_message("Sorry, that room is not available.", "error");
    go_to("hostels.php");
}

$errors = [];

// When the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $move_in_date = $_POST["move_in_date"] ?? "";
    $months       = (int)($_POST["months"] ?? 0);

    if ($move_in_date == "" || $move_in_date < date("Y-m-d")) {
        $errors[] = "Choose a move-in date that is today or later.";
    }
    if ($months < 1 || $months > 12) {
        $errors[] = "Choose between 1 and 12 months.";
    }

    // Stop the same student sending two pending requests for one room
    $existing = run_query($conn,
        "SELECT id FROM bookings WHERE user_id = ? AND room_id = ? AND status = 'pending'",
        "ii", [$_SESSION["user_id"], $room_id])->get_result();
    if ($existing->num_rows > 0) {
        $errors[] = "You already have a pending request for this room.";
    }

    // Everything is fine: save the booking
    if (empty($errors)) {
        $total = $room["price"] * $months;
        run_query($conn,
            "INSERT INTO bookings (user_id, room_id, move_in_date, months, total_amount) VALUES (?, ?, ?, ?, ?)",
            "iisid", [$_SESSION["user_id"], $room_id, $move_in_date, $months, $total]);

        set_message("Booking request sent! Wait for the admin to approve it.");
        go_to("student/my-bookings.php");
    }
}

require_once "includes/header.php";
?>

<h1>Book This Room</h1>
<?php show_errors($errors); ?>

<div class="form-box">
    <h3><?php echo e($room["hostel_name"]); ?> - Room <?php echo e($room["room_number"]); ?>
        (<?php echo e(room_type_label($room["room_type"])); ?>)</h3>
    <p>Rent: <?php echo money($room["price"]); ?> per month</p>

    <!-- data-price lets booking.js work out the total -->
    <form action="booking.php" method="POST" id="booking-form" data-price="<?php echo $room["price"]; ?>">
        <input type="hidden" name="room_id" value="<?php echo $room["id"]; ?>">

        <label for="move_in_date">Move-in Date</label>
        <input type="date" id="move_in_date" name="move_in_date" required>

        <label for="months">Number of Months</label>
        <select id="months" name="months">
            <?php for ($i = 1; $i <= 12; $i++) { ?>
                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
            <?php } ?>
        </select>

        <p class="total-box">Total: <strong id="total-amount"><?php echo money($room["price"]); ?></strong></p>

        <button type="submit" class="btn">Send Booking Request</button>
        <a href="room-details.php?id=<?php echo $room["id"]; ?>" class="btn btn-grey">Cancel</a>
    </form>
</div>

<?php require_once "includes/footer.php"; ?>
