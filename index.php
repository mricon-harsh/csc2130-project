<?php
// index.php - Home page
$base = "";
$page_title = "Home";
$page_css = "home.css";
require_once "includes/functions.php";

// Get the 3 newest available rooms to show on the home page
$latest_rooms = run_query($conn, "SELECT * FROM rooms WHERE status = 'available' ORDER BY id DESC LIMIT 3")->get_result();

require_once "includes/header.php";
?>

<!-- Big banner at the top -->
<section class="hero">
    <h1>Welcome to NESTORA</h1>
    <p>Find Your Space. Make It Home.<br>
       Comfortable and pocket-friendly hostel rooms for students.</p>
    <a href="hostels.php" class="btn">Get Started</a>
</section>

<!-- Room types we offer -->
<h2 class="section-title">Our Room Types</h2>
<section class="services">
    <div class="service-box">
        <h3>Single Rooms</h3>
        <p>Private accommodation for one student.</p>
        <a href="hostels.php?room_type=single">View rooms</a>
    </div>
    <div class="service-box">
        <h3>Bedsitters</h3>
        <p>Self-contained room with sleeping and living space.</p>
        <a href="hostels.php?room_type=bedsitter">View rooms</a>
    </div>
    <div class="service-box">
        <h3>One Bedroom</h3>
        <p>Separate bedroom, living room and kitchen.</p>
        <a href="hostels.php?room_type=one-bedroom">View rooms</a>
    </div>
    <div class="service-box">
        <h3>Two Bedroom</h3>
        <p>Spacious home with two bedrooms.</p>
        <a href="hostels.php?room_type=two-bedroom">View rooms</a>
    </div>
</section>

<!-- Latest rooms from the database -->
<h2 class="section-title">Available Rooms</h2>
<div class="room-grid">
    <?php while ($room = $latest_rooms->fetch_assoc()) { ?>
        <?php include "includes/room-card.php"; ?>
    <?php } ?>
</div>
<p class="center"><a href="hostels.php" class="btn">Explore More Rooms</a></p>

<!-- How it works -->
<h2 class="section-title">How It Works</h2>
<section class="steps">
    <div class="step"><span>1</span><p>Create a free student account</p></div>
    <div class="step"><span>2</span><p>Search and choose a room</p></div>
    <div class="step"><span>3</span><p>Send your booking request</p></div>
    <div class="step"><span>4</span><p>Wait for the admin to approve it</p></div>
</section>

<?php require_once "includes/footer.php"; ?>
