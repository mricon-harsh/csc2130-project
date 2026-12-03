<?php
// includes/room-card.php
// One room card. Used on the home page and the hostels page.
// Needs the variable $room (one row from the rooms table).
?>
<div class="room-card">
    <img src="<?php echo $base . room_image($room["room_type"]); ?>"
         alt="<?php echo e(room_type_label($room["room_type"])); ?>">
    <div class="room-card-body">
        <h3><?php echo e($room["hostel_name"]); ?> - Room <?php echo e($room["room_number"]); ?></h3>
        <p class="room-type"><?php echo e(room_type_label($room["room_type"])); ?></p>
        <p>Location: <?php echo e($room["location"]); ?></p>
        <p class="price"><?php echo money($room["price"]); ?> / month</p>
        <a href="<?php echo $base; ?>room-details.php?id=<?php echo $room["id"]; ?>" class="btn">View Details</a>
    </div>
</div>
