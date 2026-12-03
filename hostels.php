<?php
// hostels.php - List of rooms with a search filter
$base = "";
$page_title = "Hostels";
$page_css = "hostels.css";
require_once "includes/functions.php";

// 1. Read the filter values from the URL (the form uses method GET)
$room_type = $_GET["room_type"] ?? "";
$location  = trim($_GET["location"] ?? "");
$max_price = $_GET["max_price"] ?? "";

// 2. Build the query. We start simple and add a piece for each filter used.
$sql    = "SELECT * FROM rooms WHERE status = 'available'";
$types  = "";   // letters describing the values (s = text, d = decimal)
$values = [];   // the values themselves

if ($room_type != "") {
    $sql .= " AND room_type = ?";
    $types .= "s";
    $values[] = $room_type;
}
if ($location != "") {
    $sql .= " AND (location LIKE ? OR hostel_name LIKE ?)";
    $types .= "ss";
    $values[] = "%" . $location . "%";
    $values[] = "%" . $location . "%";
}
if ($max_price != "") {
    $sql .= " AND price <= ?";
    $types .= "d";
    $values[] = $max_price;
}
$sql .= " ORDER BY price ASC";

// 3. Run the query
$rooms = run_query($conn, $sql, $types, $values)->get_result();

require_once "includes/header.php";
?>

<h1>Rooms</h1>
<p>Choose from the rooms that are available right now.</p>

<!-- Filter form -->
<section class="room-filter form-box">
    <h2>Find Your Ideal Room</h2>
    <form action="hostels.php" method="GET">
        <div class="filter-row">
            <div>
                <label for="room_type">Room Type</label>
                <select id="room_type" name="room_type">
                    <option value="">All Room Types</option>
                    <option value="single"      <?php if ($room_type == "single")      echo "selected"; ?>>Single Room</option>
                    <option value="bedsitter"   <?php if ($room_type == "bedsitter")   echo "selected"; ?>>Bedsitter</option>
                    <option value="one-bedroom" <?php if ($room_type == "one-bedroom") echo "selected"; ?>>One Bedroom</option>
                    <option value="two-bedroom" <?php if ($room_type == "two-bedroom") echo "selected"; ?>>Two Bedroom</option>
                </select>
            </div>
            <div>
                <label for="location">Location or Hostel</label>
                <input type="text" id="location" name="location"
                       placeholder="e.g. Kibabii" value="<?php echo e($location); ?>">
            </div>
            <div>
                <label for="max_price">Maximum Monthly Rent (KES)</label>
                <input type="number" id="max_price" name="max_price"
                       placeholder="Your budget" min="3000" value="<?php echo e($max_price); ?>">
            </div>
        </div>
        <button type="submit" class="btn">Find Rooms</button>
        <a href="hostels.php" class="btn btn-grey">Clear</a>
    </form>
</section>

<!-- Results -->
<div class="room-grid">
    <?php if ($rooms->num_rows == 0) { ?>
        <p>No rooms match your search. Try changing the filters.</p>
    <?php } ?>

    <?php while ($room = $rooms->fetch_assoc()) { ?>
        <?php include "includes/room-card.php"; ?>
    <?php } ?>
</div>

<?php require_once "includes/footer.php"; ?>
