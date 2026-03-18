<?php require_once 'functions.php'; includeHeader(); ?>
<link rel="stylesheet" href="style.css">
<section class="contact">
    <h2>Contact Us</h2>
    <p>Have questions or suggestions? We'd love to hear from you!</p>

    <?php
    $success = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $message = $_POST['message'] ?? '';

        // Basic validation
        if (!empty($name) && !empty($email) && !empty($message)) {
            // Here you could add code to send an email or store the message.
            // For now, just display a success message.
            $success = 'Thank you for contacting us, ' . htmlspecialchars($name) . '! We’ll get back to you soon.';
        } else {
            $success = 'Please fill in all fields.';
        }
    }
    ?>

    <?php if ($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <form method="post" action="">
        <label for="name">Your Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Your Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button type="submit" class="btn">Send Message</button>
    </form>
</section>

<?php includeFooter(); ?>