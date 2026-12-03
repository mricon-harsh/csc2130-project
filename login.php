<?php
// login.php - Log in (students and admin use the same page)
$base = "";
$page_title = "Login";
$page_css = "auth.css";
require_once "includes/functions.php";

// Already logged in? Go to the dashboard.
if (is_logged_in()) {
    go_to_dashboard($base);
}

$errors = [];
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Find the user with this email
    $user = run_query($conn, "SELECT * FROM users WHERE email = ?", "s", [$email])->get_result()->fetch_assoc();

    // password_verify checks the typed password against the saved (hashed) one
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);               // safer session
        $_SESSION["user_id"] = $user["id"];        // remember who is logged in
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["role"] = $user["role"];
        go_to_dashboard($base);
    } else {
        $errors[] = "Wrong email or password.";
    }
}

require_once "includes/header.php";
?>

<div class="auth-box form-box">
    <h1>Login</h1>
    <?php show_errors($errors); ?>

    <form action="login.php" method="POST">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo e($email); ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <br><br>
        <button type="submit" class="btn">Login</button>
    </form>

    <p>No account yet? <a href="register.php">Register here</a></p>
</div>

<?php require_once "includes/footer.php"; ?>
