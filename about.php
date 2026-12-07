<?php
$page_title = "Latest About Us, Incorporation, Vision, Mission, Patrons, Board & Entity Partners";
require_once __DIR__ . '/includes/header.php';

$board_members = getBoardMembers();
$patrons_list = getPatrons();
$advisors_list = getAdvisors();
$entity_partners = getEntityPartners();

function pcsdf_asset_url(?string $path): string {
    if (empty($path)) {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return BASE_URL . '/' . ltrim($path, '/');
}

function pcsdf_person_card(array $person, string $role_key = 'role'): void {
    $name = $person['name'] ?? '';
    $role = $person[$role_key] ?? ($person['title_role'] ?? '');
    $bio = $person['bio'] ?? ($person['note'] ?? '');
    $image = pcsdf_asset_url($person['image'] ?? '');
    $linkedin = $person['linkedin'] ?? '';
    $website = $person['website'] ?? null;
    $entity = $person['entity'] ?? null;
    ?>
    <div class="profile-card">
        <?php if ($image): ?>
            <img class="profile-photo" src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
        <?php endif; ?>
        <h3 class="profile-name"><?= htmlspecialchars($name) ?></h3>
        <?php if ($role): ?>
            <div class="profile-role"><?= htmlspecialchars($role) ?></div>
        <?php endif; ?>
        <?php if ($entity): ?>
            <div class="profile-entity"><?= htmlspecialchars($entity) ?></div>
        <?php endif; ?>
        <?php if ($bio): ?>
            <p class="profile-bio"><?= htmlspecialchars($bio) ?></p>
        <?php endif; ?>
        <div class="profile-actions">
            <?php if ($linkedin): ?>
                <a href="<?= htmlspecialchars($linkedin) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">LinkedIn Profile &nearr;</a>
            <?php endif; ?>
            <?php if (!empty($website)): ?>
                <a href="<?= htmlspecialchars($website) ?>" target="_blank" rel="noopener noreferrer" class="profile-secondary-link">Website &nearr;</a>
            <?php endif; ?>
        </div>
    </div>
    <?php
}
?>

<section class="section" style="padding: 2.75rem 0 1.5rem 0; background: #FFFFFF;">
    <div class="container">
        <h1 style="font-size: 2.15rem; font-weight: 800; color: #000000; font-family: var(--font-display); line-height: 1.25; margin-bottom: 0.85rem;">
            Latest About Us, Incorporation, Vision, Mission and Core Objectives, Patrons, Board Members, Advisors, and Entity Partners
        </h1>
    </div>
</section>

<section class="section" id="incorporation" style="padding: 1.5rem 0 2rem 0; background: #FFFFFF; border-top: 1px solid #E5E7EB;">
    <div class="container">
        <h2 style="color:#000000; font-size:1.6rem; font-family: var(--font-display);">Incorporation</h2>
        <p style="color:#000000; max-width:900px; line-height:1.7;">The Peace-Led Climate-Friendly Sustainable Development Forum (PCSDF) is registered in Singapore as a Company Limited by Guarantee, incorporated on 24 December 2021.</p>
        <p style="color:#000000; max-width:900px; line-height:1.7;">The Forum was established as a global platform and digital hub to foster dialogue, knowledge exchange, partnerships, and charitable initiatives advancing sustainable development and the United Nations Sustainable Development Goals (SDGs), alongside other international cooperation frameworks.</p>
        <p style="color:#000000; max-width:900px; line-height:1.7;">From the beginning, PCSDF has brought together policymakers, researchers, civil society organizations, faith communities, Indigenous leaders, private sector actors, youth, and citizens committed to strengthening cooperation for sustainable and peaceful futures.</p>
    </div>
</section>

<section class="section" style="padding: 1.5rem 0 2.5rem 0; background: #FAFAFA; border-top: 1px solid #E5E7EB; border-bottom: 1px solid #E5E7EB;">
    <div class="container">
        <div class="grid-2col" style="gap: 1.75rem;">
            <div class="shaded-box" id="vision">
                <span class="red-block-heading">Our Vision</span>
                <p class="supporting-fact-text" style="margin-top: 0.85rem;">
                    Peace-led stewardship that fosters the flourishing and regeneration of interconnected systems &mdash; human and non-human &mdash; across societies, ecosystems, planetary boundaries, the shared global commons, and outer space as part of our broader cosmic commons.
                </p>
                <p class="supporting-fact-text" style="margin-bottom: 0;">
                    The Forum envisions a peaceful and regenerative future in which human societies, biodiversity, ecosystems, and planetary systems flourish together, guided by peace, ethical stewardship, faith traditions, Indigenous wisdom, scientific knowledge, innovation, and respect for human dignity.
                </p>
            </div>
            <div class="shaded-box" id="mission">
                <span class="red-block-heading">Mission and Core Objectives</span>
                <p class="supporting-fact-text" style="margin-top: 0.85rem;">
                    The Peace-Led Climate-Friendly Sustainable Development Forum advances peace-led, faith- and Indigenous-inspired, climate-friendly, and regenerative approaches to sustainability and governance in response to the interconnected challenges of the global polycrisis.
                </p>
                <p class="supporting-fact-text" style="margin-bottom: 0;">
                    Through dialogue, knowledge exchange, partnerships, policy innovation, and financial innovation, the Forum promotes systems thinking and international cooperation that strengthen resilience, regeneration, and stewardship across environmental, social, economic, governance, technological, cultural, digital, and ecological systems.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="board" style="padding: 2.75rem 0; background: #FFFFFF;">
    <div class="container">
        <div class="section-intro">
            <span class="red-block-heading">Board of Directors</span>
            <p class="supporting-fact-text section-intro-text">
                The Board of Directors holds the formal governance authority and fiduciary responsibility for the Forum. Board members also contribute strategic and professional advisory expertise, helping guide institutional direction while ensuring legal compliance, financial integrity, and alignment with PCSDF&rsquo;s peace-led mission.
            </p>
        </div>
        <div class="profile-grid">
            <?php foreach ($board_members as $m): ?>
                <?php pcsdf_person_card($m, 'role'); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="patrons" style="padding: 2.75rem 0; background: #FAFAFA; border-top: 1px solid #E5E7EB; border-bottom: 1px solid #E5E7EB;">
    <div class="container">
        <div class="section-intro">
            <span class="red-block-heading">Distinguished Patrons and Senior Advisors</span>
            <p class="supporting-fact-text section-intro-text">
                Patrons are highly distinguished global leaders and experts from multiple disciplines. As the Forum&rsquo;s most senior advisors and honorary stewards, they provide high-level strategic insight, intellectual guidance, and global perspective. Patrons serve in an honorary and advisory capacity and do not carry fiduciary, legal, financial, operational, or audit responsibilities.
            </p>
        </div>
        <div class="profile-grid">
            <?php foreach ($patrons_list as $p): ?>
                <?php pcsdf_person_card($p, 'title_role'); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="advisors" style="padding: 2.75rem 0; background: #FFFFFF; border-top: 1px solid #E5E7EB;">
    <div class="container">
        <div class="section-intro">
            <span class="red-block-heading">Advisors</span>
            <p class="supporting-fact-text section-intro-text">
                Advisors provide specialized knowledge and professional expertise supporting the Forum&rsquo;s research, partnerships, and global initiatives. They typically serve in their personal professional capacity and do not carry fiduciary or legal governance responsibilities.
            </p>
        </div>
        <div class="profile-grid">
            <?php foreach ($advisors_list as $a): ?>
                <?php pcsdf_person_card($a, 'title_role'); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" id="partners" style="padding: 2.75rem 0; background: #FAFAFA; border-top: 1px solid #E5E7EB;">
    <div class="container">
        <div class="section-intro">
            <span class="red-block-heading">Entity Partners, Focal Points and Advisors</span>
            <p class="supporting-fact-text section-intro-text">
                Entity Partners are organizations, research institutions, companies, or networks that collaborate with the Forum to advance shared objectives. Each partner designates a Focal Point who coordinates collaboration, communication, and follow-through across our global network-of-networks.
            </p>
        </div>

        <div class="partner-grid">
            <?php foreach ($entity_partners as $ent): ?>
                <?php
                    $logo = pcsdf_asset_url($ent['logo'] ?? '');
                    $linkedin = $ent['linkedin'] ?? '';
                ?>
                <div class="partner-card">
                    <div class="partner-logo-frame">
                        <?php if ($logo && is_file(__DIR__ . '/' . ltrim($ent['logo'], '/'))): ?>
                            <img class="partner-logo-img" src="<?= htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars($ent['name']) ?> logo" loading="lazy">
                        <?php else: ?>
                            <span class="partner-avatar-placeholder"><?= htmlspecialchars(mb_substr($ent['name'], 0, 1)) ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="partner-name"><?= htmlspecialchars($ent['name']) ?></h3>
                    <div class="partner-category"><?= htmlspecialchars($ent['category'] ?? '') ?></div>
                    <?php if (!empty($ent['description'])): ?>
                        <p class="partner-desc"><?= htmlspecialchars($ent['description']) ?></p>
                    <?php endif; ?>
                    <div class="focal-point-box">
                        <?php
                        $focal_img = pcsdf_asset_url($ent['focal_image'] ?? '');
                        if ($focal_img && !empty($ent['focal_image']) && is_file(__DIR__ . '/' . ltrim($ent['focal_image'], '/'))):
                        ?>
                            <img class="focal-point-photo" src="<?= htmlspecialchars($focal_img) ?>" alt="<?= htmlspecialchars($ent['focal_point'] ?? 'Focal point') ?>" loading="lazy">
                        <?php endif; ?>
                        <div>
                            <div class="focal-point-label">Designated Focal Point</div>
                            <div class="focal-point-name"><?= htmlspecialchars($ent['focal_point'] ?? '') ?></div>
                        </div>
                    </div>
                    <div class="profile-actions">
                        <?php if ($linkedin): ?>
                            <a href="<?= htmlspecialchars($linkedin) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">LinkedIn Profile &nearr;</a>
                        <?php endif; ?>
                        <a href="<?= BASE_URL ?>/contact.php?partner=<?= urlencode($ent['name']) ?>" class="profile-secondary-link">Partner With Us &rarr;</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
