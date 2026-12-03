<?php
// register.php - Student registration
$base = "";
$page_title = "Register";
$page_css = "auth.css";
$page_js = "validation.js";
require_once "includes/functions.php";

if (is_logged_in()) {
    go_to_dashboard($base);
}

$errors = [];
$full_name = $email = $phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $phone     = trim($_POST["phone"] ?? "");
    $password  = $_POST["password"] ?? "";
    $confirm   = $_POST["confirm_password"] ?? "";

    // Check the form (PHP checks again even though JavaScript already checked)
    if ($full_name == "") { $errors[] = "Full name is required."; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "Enter a valid email address."; }
    if (strlen($password) < 6) { $errors[] = "Password must be at least 6 characters."; }
    if ($password != $confirm) { $errors[] = "Passwords do not match."; }

    // Is the email already used?
    if (empty($errors)) {
        $found = run_query($conn, "SELECT id FROM users WHERE email = ?", "s", [$email])->get_result();
        if ($found->num_rows > 0) {
            $errors[] = "That email is already registered.";
        }
    }

    // Save the new student. We never store the real password, only a hash.
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        run_query($conn,
            "INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, 'student')",
            "ssss", [$full_name, $email, $phone, $hashed]);

        set_message("Account created! You can now log in.");
        go_to("login.php");
    }
}

require_once "includes/header.php";
?>

<div class="auth-box form-box">
    <h1>Create Account</h1>
    <?php show_errors($errors); ?>
    <!-- Errors found by JavaScript appear here -->
    <div id="js-errors"></div>

    <form action="register.php" method="POST" id="register-form">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" value="<?php echo e($full_name); ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" value="<?php echo e($phone); ?>">

        <label for="password">Password (at least 6 characters)</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <br><br>
        <button type="submit" class="btn">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php require_once "includes/footer.php"; ?>
