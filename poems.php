<?php
$page_title = "Poems";
require_once __DIR__ . '/includes/header.php';

$poems = getPoems();
?>

<!-- ==========================================================================
     POEMS
     ========================================================================== -->
<section class="section" style="padding: 2.75rem 0 1.5rem 0; background: #FFFFFF;">
    <div class="container text-center">
        <div style="margin-bottom: 1rem;">
            <span class="red-block-heading" style="font-size: 1.5rem; padding: 0.45rem 1.15rem;">
                Poems
            </span>
        </div>

        <!-- Official Inscription & Dedication -->
        <div style="background: #FEF2F2; border-left: 3px solid #B91C1C; padding: 1.5rem 1.85rem; max-width: 820px; margin: 1.25rem auto 0 auto; text-align: left; box-shadow: 0 1px 4px rgba(0,0,0,0.04);">
            <p style="font-size: 0.95rem; line-height: 1.75; color: #000000; font-style: italic; margin-bottom: 0.65rem;">
                “For the dreamers, the doers, and the gentle guardians of the Earth—for those who plant even when the soil is tired, who clean rivers others forget, and who believe that love can be policy. For every child who looks at the sky and wonders how blue it will be tomorrow, and every heart that still dares to keep the world green. This is for you—for choosing compassion as the true currency of development, and care as the architecture of progress.”
            </p>
            <div style="font-size: 0.825rem; font-weight: 800; color: #B91C1C;">
                — Chaitri (Chai) N. Hapugalle
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding: 1.5rem 0 3.5rem 0; background: #FAFAFA; border-top: 1px solid #E5E7EB;">
    <div class="container container-compact">
        <?php foreach ($poems as $poem): ?>
            <article style="background: #FFFFFF; border: 1px solid #E5E7EB; border-top: 3px solid #B91C1C; padding: 2.25rem 2rem; margin-bottom: 2.25rem; box-shadow: 0 2px 6px rgba(0,0,0,0.04);">
                <h2 style="font-size: 1.65rem; color: #000000; font-family: var(--font-display); font-weight: 800; margin-bottom: 0.35rem; line-height: 1.25;">
                    <?= htmlspecialchars($poem['title']) ?>
                </h2>

                <?php if (!empty($poem['author'])): ?>
                    <div style="font-size: 0.85rem; color: #B91C1C; font-weight: 800; margin-bottom: 1.5rem; letter-spacing: 0.02em;">
                        By <?= htmlspecialchars($poem['author']) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($poem['dedication'])): ?>
                    <div style="background: #F9FAFB; border-left: 2px solid #B91C1C; padding: 0.85rem 1.15rem; margin-bottom: 1.5rem; font-size: 0.88rem; line-height: 1.65; color: #000000; font-style: italic;">
                        <?= htmlspecialchars($poem['dedication']) ?>
                    </div>
                <?php endif; ?>

                <div style="font-size: 0.98rem; line-height: 1.95; color: #000000; white-space: pre-line; border-left: 3px solid #111827; padding-left: 1.75rem; font-family: 'Roboto', Georgia, serif;">
                    <?= htmlspecialchars($poem['content']) ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
