<?php
// contact.php - Contact form (saves the message in the database)
$base = "";
$page_title = "Contact Us";
$page_css = "contact.css";
require_once "includes/functions.php";

$errors = [];
$full_name = $email = $phone = $subject = $message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $phone     = trim($_POST["phone"] ?? "");
    $subject   = trim($_POST["subject"] ?? "");
    $message   = trim($_POST["message"] ?? "");

    if ($full_name == "") { $errors[] = "Please enter your full name."; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "Please enter a valid email."; }
    if ($subject == "") { $errors[] = "Please choose a subject."; }
    if ($message == "") { $errors[] = "Please write a message."; }

    if (empty($errors)) {
        run_query($conn,
            "INSERT INTO messages (full_name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)",
            "sssss", [$full_name, $email, $phone, $subject, $message]);
        set_message("Thank you! Your message has been sent. We will get back to you.");
        go_to("contact.php");
    }
}

require_once "includes/header.php";
?>

<h1>Get In Touch</h1>
<p>Have questions, need assistance or want to learn more about our accommodation service?
   Fill in the form below and we will get back to you, or use our contact details to reach us directly.</p>

<?php show_errors($errors); ?>

<div class="form-box">
    <form action="contact.php" method="POST">
        <label for="full_name">Full Name</label>
        <input type="text" id="full_name" name="full_name" placeholder="Enter your full name"
               value="<?php echo e($full_name); ?>" required>

        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="Enter your email address"
               value="<?php echo e($email); ?>" required>

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number"
               value="<?php echo e($phone); ?>">

        <label for="subject">Subject</label>
        <select id="subject" name="subject" required>
            <option value="">Select a subject</option>
            <option value="Hostel Booking">Hostel Booking</option>
            <option value="Room Availability">Room Availability</option>
            <option value="Payment Enquiry">Payment Enquiry</option>
            <option value="Complaint">Complaint</option>
        </select>

        <label for="message">Your Message</label>
        <textarea id="message" name="message" rows="6" placeholder="Write your message here" required><?php echo e($message); ?></textarea>

        <br><br>
        <button type="submit" class="btn">Send Message</button>
        <button type="reset" class="btn btn-grey">Reset</button>
    </form>
</div>

<h2>Other Ways to Reach Us</h2>
<p>Prefer speaking to us directly? Use any of these channels.</p>

<div class="contact-container">
    <div class="contact-item">
        <h3>Our Office</h3>
        <p>Visit us at our physical office.</p>
        <p>Location: Kibabii Main</p>
    </div>
    <div class="contact-item">
        <h3>Call Us</h3>
        <p>Speak directly with our customer support team.</p>
        <p>Phone: +254755349135</p>
        <p>Phone: +254743664686</p>
    </div>
    <div class="contact-item">
        <h3>Email Us</h3>
        <p>Send us your questions and enquiries.</p>
        <p>Email: iconm696@gmail.com</p>
        <p>Email: jamesmwavua08@gmail.com</p>
    </div>
    <div class="contact-item">
        <h3>Working Hours</h3>
        <p>Monday - Friday: 8:00 AM - 5:00 PM</p>
        <p>Saturday: 8:00 AM - 1:00 PM</p>
        <p>Sunday: Closed</p>
    </div>
</div>

<p><a href="hostels.php" class="btn">Visit Our Hostels</a></p>

<?php require_once "includes/footer.php"; ?>
