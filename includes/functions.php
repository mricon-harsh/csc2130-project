<?php
// includes/functions.php
// Small helper functions used by many pages.
// Every page loads this file first.

// Start the session. A session remembers who is logged in.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect to the database ($conn becomes available everywhere)
require_once __DIR__ . "/db.php";


// ---------- DATABASE HELPER ----------
// Runs a query safely using a "prepared statement" (protects against SQL injection).
// $sql    = the query, with ? where values go
// $types  = one letter per value: s = text, i = whole number, d = decimal number
// $values = the values, in the same order as the ?
// Example: run_query($conn, "SELECT * FROM rooms WHERE id = ?", "i", [5]);
function run_query($conn, $sql, $types = "", $values = []) {
    $stmt = $conn->prepare($sql);
    if ($types != "") {
        $stmt->bind_param($types, ...$values);
    }
    $stmt->execute();
    return $stmt;
}

// Counts rows. The query must say "COUNT(*) AS total".
function count_rows($conn, $sql) {
    $row = $conn->query($sql)->fetch_assoc();
    return $row["total"];
}


// ---------- SAFE OUTPUT ----------
// Always wrap database text in e() before printing it on a page.
// It stops people from injecting harmful HTML/JavaScript.
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

// Shows a number as money, e.g. KES 5,000
function money($amount) {
    return "KES " . number_format($amount);
}


// ---------- REDIRECTS ----------
function go_to($url) {
    header("Location: " . $url);
    exit;
}

function go_to_dashboard($base) {
    if ($_SESSION["role"] === "admin") {
        go_to($base . "admin/dashboard.php");
    }
    go_to($base . "student/dashboard.php");
}


// ---------- LOGIN CHECKS ----------
function is_logged_in() {
    return isset($_SESSION["user_id"]);
}

// Put at the top of pages that need a logged-in user
function require_login($base) {
    if (!is_logged_in()) {
        set_message("Please log in first.", "error");
        go_to($base . "login.php");
    }
}

// Pages for students only
function require_student($base) {
    require_login($base);
    if ($_SESSION["role"] !== "student") {
        go_to($base . "index.php");
    }
}

// Pages for the admin only
function require_admin($base) {
    require_login($base);
    if ($_SESSION["role"] !== "admin") {
        go_to($base . "index.php");
    }
}


// ---------- MESSAGES (shown once after a redirect) ----------
function set_message($text, $type = "success") {
    $_SESSION["message"] = ["text" => $text, "type" => $type];
}

function show_message() {
    if (isset($_SESSION["message"])) {
        echo '<div class="alert alert-' . e($_SESSION["message"]["type"]) . '">'
           . e($_SESSION["message"]["text"]) . '</div>';
        unset($_SESSION["message"]);
    }
}

// Prints a list of form errors (an array of text)
function show_errors($errors) {
    if (!empty($errors)) {
        echo '<div class="alert alert-error"><ul>';
        foreach ($errors as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul></div>';
    }
}


// ---------- ROOMS ----------
// Turns "one-bedroom" into "One Bedroom"
function room_type_label($type) {
    $labels = [
        "single"      => "Single Room",
        "bedsitter"   => "Bedsitter",
        "one-bedroom" => "One Bedroom",
        "two-bedroom" => "Two Bedroom"
    ];
    return $labels[$type] ?? $type;
}

// Each room type has one picture: assets/images/rooms/<type>.jpg
// (the page adds $base in front of this path)
function room_image($type) {
    return "assets/images/rooms/" . $type . ".jpg";
}
