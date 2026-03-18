<?php require_once 'functions.php'; includeHeader(); ?>
<link rel="stylesheet" href="style.css">
<section class="tips">
    <h2>Environmental Tips</h2>
    <p>Here are some practical ways you can help conserve the environment:</p>

    <?php
    // Array of tips
    $tips = [
        "Save water by turning off the tap while brushing your teeth.",
        "Unplug electronics when not in use to avoid phantom energy drain.",
        "Start a compost bin for kitchen scraps.",
        "Plant native trees and flowers to support local biodiversity.",
        "Avoid single‑use plastics – bring your own bags and containers.",
        "Use natural cleaning products like vinegar and baking soda.",
        "Support local farmers and buy seasonal produce.",
        "Opt for digital receipts and bills instead of paper.",
        "Repair items before replacing them.",
        "Participate in local clean‑up events."
    ];

    echo '<ul>';
    foreach ($tips as $tip) {
        echo '<li>' . htmlspecialchars($tip) . '</li>';
    }
    echo '</ul>';
    ?>
</section>

<?php includeFooter(); ?>