<?php
require_once 'functions.php';
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

includeHeader();
?>

<section class="dashboard">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>This is your exclusive dashboard. Here you can find additional tips and resources available only to logged‑in members.</p>

    <h3>Member‑only Tips</h3>
    <ul>
        <li>🌍 Join our monthly community clean‑up events.</li>
        <li>📘 Download the "Green Living Guide" PDF.</li>
        <li>💬 Participate in the forum discussions.</li>
        <li>🌱 Get discounts on eco‑friendly products.</li>
    </ul>
</section>

<?php includeFooter(); ?>