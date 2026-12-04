<?php
$page_title = "Home — The Peace-Led Climate-Friendly Sustainable Development Forum";
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section" style="background:#FFFFFF;">
    <div class="container">
        <h1 class="display-title hero-title" style="color:#000000; max-width:980px;">
            Year of the Horse — Inspiring Peace-Led, Faith- and Indigenous-Inspired, Climate-Friendly Regeneration Across All Systems, All Life and All Generations
        </h1>
        <p class="hero-lead" style="color:#000000; max-width:920px;">
            Exploring life’s intricate tapestry, each choice reveals regenerative pathways toward the exceptional — calling for innovation to imagine what does not yet exist, inquisitiveness to keep learning beyond the familiar, and bravery to step forward despite uncertainty. Through this spirit, challenges become teachers, horizons expand, and the journey itself becomes a deeply meaningful and richly satisfying voyage.
        </p>
        <img src="<?= BASE_URL ?>/assets/images/year-of-the-horse.webp" alt="Year of the Horse" style="width:100%; max-height:520px; object-fit:cover; display:block; margin:1.25rem 0; border:1px solid #E5E7EB;">
        <img src="<?= BASE_URL ?>/assets/images/pcsdf-logo.jpg" alt="The Peace-Led Climate-Friendly Sustainable Development Forum" style="display:block; width:min(420px, 100%); height:auto; background:#FFFFFF; margin:0.5rem 0 1.5rem 0;">
    </div>
</section>

<section class="section" style="background:#FFFFFF; padding-top:0;">
    <div class="container">
        <h2 class="section-title" style="color:#000000;">Governing Sustainability in an Era of Polycrisis</h2>
        <p style="color:#B91C1C; font-weight:700; max-width:860px;">A Peace-Led, Faith- and Indigenous-Inspired Constitutional Framework for the Future of Sustainable Development</p>

        <h3 style="color:#000000; margin-top:1.5rem;">Why Now: An Era of Polycrisis</h3>
        <p style="color:#000000; max-width:860px; line-height:1.7;">Humanity has entered an era of polycrisis, in which climate change, ecological breakdown, violent conflict, inequality, debt distress, pandemics, and technological disruption no longer unfold as separate shocks, but as reinforcing stresses on tightly coupled systems. Existing governance and finance architectures were never designed for this depth of interdependence and cascading risk.</p>

        <h3 style="color:#000000; margin-top:1.5rem;">Vision</h3>
        <p style="color:#000000; max-width:860px; line-height:1.7;">Peace-led stewardship that fosters the flourishing and regeneration of interconnected systems — human and non-human — across societies, ecosystems, planetary boundaries, the shared global commons, and outer space as part of our broader cosmic commons.</p>

        <h3 style="color:#000000; margin-top:1.5rem;">Mission</h3>
        <p style="color:#000000; max-width:860px; line-height:1.7;">The Peace-Led Climate-Friendly Sustainable Development Forum advances peace-led, faith- and Indigenous-inspired, climate-friendly, and regenerative approaches to sustainability and governance in response to the interconnected challenges of the global polycrisis.</p>
        <p style="color:#000000; max-width:860px; line-height:1.7;">Through dialogue, knowledge exchange, partnerships, policy innovation, and financial innovation, the Forum promotes systems thinking and international cooperation that strengthen resilience, regeneration, and stewardship across environmental, social, economic, governance, technological, cultural, digital, and ecological systems.</p>

        <div style="margin-top:2rem; border-top:3px solid #B91C1C; padding-top:1rem; color:#000000; line-height:1.6;">
            <?php foreach (CONTACT_ADDRESS_LINES as $line): ?>
                <?= htmlspecialchars($line) ?><br>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
