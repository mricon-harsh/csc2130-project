<?php
// room-details.php - Full details of one room (room-details.php?id=3)
$base = "";
$page_title = "Room Details";
$page_css = "hostels.css";
require_once "includes/functions.php";

$room_id = (int)($_GET["id"] ?? 0);
$room = run_query($conn, "SELECT * FROM rooms WHERE id = ?", "i", [$room_id])->get_result()->fetch_assoc();

// If the room does not exist, go back to the list
if (!$room) {
    set_message("Room not found.", "error");
    go_to("hostels.php");
}

require_once "includes/header.php";
?>

<div class="room-details">
    <img src="<?php echo room_image($room["room_type"]); ?>"
         alt="<?php echo e(room_type_label($room["room_type"])); ?>">

    <div class="room-info">
        <h1><?php echo e($room["hostel_name"]); ?> - Room <?php echo e($room["room_number"]); ?></h1>
        <p class="room-type"><?php echo e(room_type_label($room["room_type"])); ?></p>
        <p><strong>Location:</strong> <?php echo e($room["location"]); ?></p>
        <p class="price"><?php echo money($room["price"]); ?> / month</p>
        <p><strong>Status:</strong>
            <span class="badge badge-<?php echo e($room["status"]); ?>"><?php echo e($room["status"]); ?></span>
        </p>
        <p><?php echo e($room["description"]); ?></p>

        <?php if ($room["status"] == "available") { ?>
            <a href="booking.php?id=<?php echo $room["id"]; ?>" class="btn">Book This Room</a>
        <?php } else { ?>
            <p>This room is already booked.</p>
        <?php } ?>
        <a href="hostels.php" class="btn btn-grey">Back to Rooms</a>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
