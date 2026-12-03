<?php
// admin/rooms.php - Add, delete and change the status of rooms
$base = "../";
$page_title = "Manage Rooms";
$page_css = "dashboard.css";
require_once "../includes/functions.php";
require_admin($base);

$errors = [];
$allowed_types = ["single", "bedsitter", "one-bedroom", "two-bedroom"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ----- Delete a room -----
    if (isset($_POST["delete_id"])) {
        run_query($conn, "DELETE FROM rooms WHERE id = ?", "i", [(int)$_POST["delete_id"]]);
        set_message("Room deleted.");
        go_to("rooms.php");
    }

    // ----- Switch between available and booked -----
    if (isset($_POST["toggle_id"])) {
        run_query($conn,
            "UPDATE rooms SET status = IF(status = 'available', 'booked', 'available') WHERE id = ?",
            "i", [(int)$_POST["toggle_id"]]);
        set_message("Room status changed.");
        go_to("rooms.php");
    }

    // ----- Add a new room -----
    $hostel_name = trim($_POST["hostel_name"] ?? "");
    $room_number = trim($_POST["room_number"] ?? "");
    $room_type   = $_POST["room_type"] ?? "";
    $location    = trim($_POST["location"] ?? "");
    $price       = (float)($_POST["price"] ?? 0);
    $description = trim($_POST["description"] ?? "");

    if ($hostel_name == "" || $room_number == "" || $location == "") {
        $errors[] = "Hostel name, room number and location are required.";
    }
    if (!in_array($room_type, $allowed_types)) { $errors[] = "Choose a room type."; }
    if ($price <= 0) { $errors[] = "Enter a rent greater than 0."; }

    if (empty($errors)) {
        run_query($conn,
            "INSERT INTO rooms (hostel_name, room_number, room_type, location, price, description) VALUES (?, ?, ?, ?, ?, ?)",
            "ssssds", [$hostel_name, $room_number, $room_type, $location, $price, $description]);
        set_message("Room added.");
        go_to("rooms.php");
    }
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY id DESC");

require_once "../includes/header.php";
?>

<div class="dashboard">
    <?php require_once "../includes/admin-menu.php"; ?>

    <section class="dashboard-content">
        <h1>Manage Rooms</h1>
        <?php show_errors($errors); ?>

        <div class="form-box">
            <h3>Add a New Room</h3>
            <form action="rooms.php" method="POST">
                <label for="hostel_name">Hostel Name</label>
                <input type="text" id="hostel_name" name="hostel_name" required>

                <label for="room_number">Room Number</label>
                <input type="text" id="room_number" name="room_number" required>

                <label for="room_type">Room Type</label>
                <select id="room_type" name="room_type" required>
                    <option value="">Select type</option>
                    <option value="single">Single Room</option>
                    <option value="bedsitter">Bedsitter</option>
                    <option value="one-bedroom">One Bedroom</option>
                    <option value="two-bedroom">Two Bedroom</option>
                </select>

                <label for="location">Location</label>
                <input type="text" id="location" name="location" required>

                <label for="price">Monthly Rent (KES)</label>
                <input type="number" id="price" name="price" min="1" required>

                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3"></textarea>

                <br><br>
                <button type="submit" class="btn">Add Room</button>
            </form>
        </div>

        <h3>All Rooms</h3>
        <div class="table-wrapper">
        <table>
            <tr><th>Hostel</th><th>Room</th><th>Type</th><th>Location</th><th>Rent</th><th>Status</th><th>Actions</th></tr>
            <?php while ($r = $rooms->fetch_assoc()) { ?>
            <tr>
                <td><?php echo e($r["hostel_name"]); ?></td>
                <td><?php echo e($r["room_number"]); ?></td>
                <td><?php echo e(room_type_label($r["room_type"])); ?></td>
                <td><?php echo e($r["location"]); ?></td>
                <td><?php echo money($r["price"]); ?></td>
                <td><span class="badge badge-<?php echo e($r["status"]); ?>"><?php echo e($r["status"]); ?></span></td>
                <td>
                    <form method="POST" class="inline-form">
                        <input type="hidden" name="toggle_id" value="<?php echo $r["id"]; ?>">
                        <button type="submit" class="btn btn-grey btn-small">Change Status</button>
                    </form>
                    <form method="POST" class="inline-form confirm-form" data-message="Delete this room and its bookings?">
                        <input type="hidden" name="delete_id" value="<?php echo $r["id"]; ?>">
                        <button type="submit" class="btn btn-danger btn-small">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
        </div>
    </section>
</div>

<?php require_once "../includes/footer.php"; ?>
