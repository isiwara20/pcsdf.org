<?php
$page_title = "Latest About Us, Incorporation, Vision, Mission, Patrons, Board Members, Advisors & Entity Partners";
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
            Latest About Us, Incorporation’s, Vision, Mission, Patrons, Board Members, Advisors, and Entity Partners
        </h1>
    </div>
</section>

<!-- Incorporation -->
<section class="section" id="incorporation" style="padding: 1.5rem 0 2rem 0; background: #FFFFFF; border-top: 1px solid #E5E7EB;">
    <div class="container">
        <span class="red-block-heading">Incorporation</span>
        <p class="supporting-fact-text" style="max-width:900px; margin-top: 0.5rem;">The Peace-Led Climate-Friendly Sustainable Development Forum (PCSDF) is registered in Singapore as a Company Limited by Guarantee, incorporated on 24 December 2021.</p>
        <p class="supporting-fact-text" style="max-width:900px;">The Forum was established as a global platform and digital hub to foster dialogue, knowledge exchange, partnerships, and charitable initiatives advancing sustainable development and the United Nations Sustainable Development Goals (SDGs), alongside other international cooperation frameworks.</p>
        <p class="supporting-fact-text" style="max-width:900px;">From the beginning, PCSDF has brought together policymakers, researchers, civil society organizations, faith communities, Indigenous leaders, private sector actors, youth, and citizens committed to strengthening cooperation for sustainable and peaceful futures.</p>
        <p class="supporting-fact-text" style="max-width:900px; margin-bottom: 0;">Chaitri (Chai) N. Hapugalle, Founder and Director, post cancer surgery celebrated her birthday and the e-launch of the Peace-Led Climate-Friendly Sustainable Development Forum on 7 June 2022 at Keong Saik Road, Chinatown, Singapore &mdash; marking the beginning of the Forum’s journey.</p>
    </div>
</section>

<!-- Vision & Mission -->
<section class="section" style="padding: 1.5rem 0 2.5rem 0; background: #FAFAFA; border-top: 1px solid #E5E7EB; border-bottom: 1px solid #E5E7EB;">
    <div class="container">
        <div class="grid-2col" style="gap: 1.75rem;">
            <div class="shaded-box" id="vision">
                <span class="red-block-heading">Vision</span>
                <p class="supporting-fact-text" style="margin-top: 0.85rem;">
                    Peace-led stewardship that fosters the flourishing and regeneration of interconnected systems &mdash; human and non-human &mdash; across societies, ecosystems, planetary boundaries, the shared global commons, and outer space as part of our broader cosmic commons.
                </p>
                <p class="supporting-fact-text" style="margin-bottom: 0;">
                    The Forum envisions a peaceful and regenerative future in which human societies, biodiversity, ecosystems, and planetary systems flourish together, guided by peace, ethical stewardship, faith traditions, Indigenous wisdom, scientific knowledge, innovation, and respect for human dignity.
                </p>
            </div>
            <div class="shaded-box" id="mission">
                <span class="red-block-heading">Mission</span>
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

<!-- Evolution & Redefining Global Frameworks -->
<section class="section" style="padding: 2.25rem 0; background: #FFFFFF; border-bottom: 1px solid #E5E7EB;">
    <div class="container">
        <span class="red-block-heading">Evolution of the Forum</span>
        <p class="supporting-fact-text" style="max-width:900px; margin-top: 0.5rem;">Through engagement in global research, policy dialogue, and practical experiences across regions, PCSDF recognized that the world’s most pressing challenges are deeply interconnected.</p>
        <p class="supporting-fact-text" style="max-width:900px;">Issues such as climate change, biodiversity loss, ecological degradation, conflict, inequality, economic instability, and technological disruption interact across environmental, social, economic, governance, cultural, and technological systems. Together, these interconnected challenges are increasingly described as a global polycrisis.</p>
        <p class="supporting-fact-text" style="max-width:900px;">Recognizing this reality, the Forum’s work has gradually evolved beyond supporting existing development frameworks toward exploring integrated and systems-based approaches to sustainability and governance.</p>

        <div style="margin-top: 2rem;">
            <span class="red-block-heading">Redefining Global Frameworks for a Polycrisis</span>
            <p class="supporting-fact-text" style="max-width:900px; margin-top: 0.5rem;">The PCSDF acknowledges the historic importance of global frameworks such as the Brundtland Commission’s concept of sustainable development, the Universal Declaration of Human Rights, and the United Nations Sustainable Development Goals.</p>
            <p class="supporting-fact-text" style="max-width:900px;">These frameworks have advanced human dignity, development, and international cooperation. However, the accelerating realities of the global polycrisis call for redefining and expanding these frameworks to better reflect the interconnected nature of today’s challenges.</p>
            <p class="supporting-fact-text" style="max-width:900px;">The PCSDF, therefore, promotes dialogue on the evolution of sustainability and governance frameworks for a regenerative era, while continuing to support global cooperation and international frameworks such as the SDGs.</p>
            <p class="supporting-fact-text" style="max-width:900px; margin-bottom: 0;">This includes reflection on how foundational concepts like sustainable development and human rights may evolve to encompass responsibilities toward ecosystems, non-human life, planetary boundaries, the global commons, outer space, and future generations.</p>
        </div>
    </div>
</section>

<!-- Core Principles of the PCSDF Framework -->
<section class="section" style="padding: 2.25rem 0; background: #FAFAFA; border-bottom: 1px solid #E5E7EB;">
    <div class="container">
        <span class="red-block-heading">Core Principles of the PCSDF Framework</span>
        <p class="supporting-fact-text" style="max-width:900px; margin-top: 0.5rem;">The Peace-Led Climate-Friendly Sustainable Development Forum (PCSDF) is grounded in a peace-led, faith- and Indigenous-inspired constitutional governance approach designed for regenerative futures. Its core principles can be grouped into values, systems thinking, knowledge foundations, and regenerative practice.</p>

        <div class="grid-2col" style="gap: 1.5rem; margin-top: 1.25rem;">
            <div style="background:#FFFFFF; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.35rem;">
                <h3 style="color:#B91C1C; font-size:1.05rem; font-weight:800; margin-bottom:0.65rem;">Peace-led and rights-based values</h3>
                <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0; line-height:1.7;">
                    <li>Peace as a guiding orientation for governance, diplomacy, and development, rather than an after-effect of economic or climate policy.</li>
                    <li>Human dignity, justice, and international cooperation as core anchors, aligning climate and development action with human rights and responsibilities to present and future generations.</li>
                    <li>Protection of vulnerable and marginalized communities, ensuring that climate and sustainability responses uphold climate justice and equitable outcomes.</li>
                </ul>
            </div>

            <div style="background:#FFFFFF; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.35rem;">
                <h3 style="color:#B91C1C; font-size:1.05rem; font-weight:800; margin-bottom:0.65rem;">Integrated constitutional and systems thinking</h3>
                <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0; line-height:1.7;">
                    <li>Governance that recognizes environmental, social, economic, political, technological, legal, financial, and cultural systems as deeply interconnected and requiring integrated stewardship.</li>
                    <li>A constitutional, rules-based orientation that embeds sustainability, rights of nature, planetary boundaries, and the shared global and cosmic commons into long-term governance architectures.</li>
                    <li>Polycrisis awareness: understanding that overlapping crises &mdash; climate change, biodiversity loss, conflict, inequality, and technological disruption &mdash; must be addressed as a systemic whole, not as isolated issues.</li>
                </ul>
            </div>

            <div style="background:#FFFFFF; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.35rem;">
                <h3 style="color:#B91C1C; font-size:1.05rem; font-weight:800; margin-bottom:0.65rem;">Regenerative and ethical knowledge foundations</h3>
                <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0; line-height:1.7;">
                    <li>Integration of peace-led governance, faith traditions, and ethical values that emphasize compassion, stewardship, justice, and responsibility toward people, nature, and future generations.</li>
                    <li>Deep respect for Indigenous knowledge systems and biocultural diversity, recognizing the interdependence between cultural and ecological health and the rights and responsibilities of Indigenous peoples.</li>
                    <li>Commitment to scientific research and evidence-based approaches, linking environmental science, climate research, economics, and governance studies with ethical and Indigenous perspectives.</li>
                </ul>
            </div>

            <div style="background:#FFFFFF; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.35rem;">
                <h3 style="color:#B91C1C; font-size:1.05rem; font-weight:800; margin-bottom:0.65rem;">Regenerative sustainability pillars (operational core)</h3>
                <p class="supporting-fact-text" style="margin-bottom:0.5rem;">At the practical level, the PCSDF framework uses a set of regenerative pillars as a consistent continuum of action across sectors and scales.</p>
                <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0; line-height:1.65;">
                    <li><strong>Retention</strong> &ndash; keeping intact what still functions well in ecological and social systems.</li>
                    <li><strong>Conservation</strong> &ndash; proactively safeguarding critical ecosystems, cultures, and resources.</li>
                    <li><strong>Restoration</strong> &ndash; repairing and healing damaged environments and communities.</li>
                    <li><strong>Regeneration</strong> &ndash; enabling systems to regain vitality and self-renew, moving beyond “do less harm” to “restore and enrich.”</li>
                    <li><strong>Circularity</strong> &ndash; designing out waste and keeping materials, value, and benefits circulating in fair and sustainable ways.</li>
                    <li><strong>Mitigation</strong> &ndash; reducing drivers of harm, including emissions, pollution, and conflict risks.</li>
                    <li><strong>Adaptation</strong> &ndash; strengthening resilience to unfolding climate, ecological, and social impacts.</li>
                    <li><strong>Transformation</strong> &ndash; shifting institutions, norms, and systems toward peace-led, regenerative models.</li>
                    <li><strong>Climate justice</strong> &ndash; ensuring fair distribution of risks, burdens, and benefits, with priority for those most affected and least responsible for the crises.</li>
                </ul>
            </div>
        </div>

        <p class="supporting-fact-text" style="max-width:900px; margin-top: 1.25rem; margin-bottom: 0; font-weight: 600;">Together, these principles position the PCSDF framework as a peace-led constitutional operating system for regenerative futures, rather than a limited, target-based development checklist.</p>
    </div>
</section>

<!-- Governance: Patrons -->
<section class="section" id="patrons" style="padding: 2.75rem 0; background: #FFFFFF; border-bottom: 1px solid #E5E7EB;">
    <div class="container">
        <div class="section-intro">
            <span class="red-block-heading">Patrons</span>
            <h3 style="color:#000000; font-size:1.15rem; font-weight:800; margin:0.5rem 0;">Senior Advisors and Honorary Global Leaders</h3>
            <p class="supporting-fact-text section-intro-text">
                Patrons are highly distinguished global leaders and experts from multiple disciplines &mdash; including macroeconomics, international development, peacebuilding, climate and environmental governance, diplomacy, faith leadership, science, technology, and space-related fields &mdash; whose work and contributions have had significant global influence. They are honoured by the Forum for their exceptional leadership and contributions toward advancing peace-led, climate-friendly, and regenerative futures.
            </p>
            <p class="supporting-fact-text section-intro-text">
                As the Forum’s most senior advisors and honorary stewards, Patrons provide high-level strategic insight, intellectual guidance, and global perspective that strengthen the Forum’s vision, credibility, and partnerships. Their experience and influence help guide the Forum’s engagement with complex global challenges and emerging governance issues across interconnected systems.
            </p>
            <p class="supporting-fact-text section-intro-text">
                Patrons may contribute through thought leadership, strategic dialogue, mentorship of emerging leaders, and participation in selected global conversations and initiatives aligned with the Forum’s mission.
            </p>
            <p class="supporting-fact-text section-intro-text">
                Patrons serve in an honorary and advisory capacity and therefore do not carry fiduciary, legal, financial, operational, or audit responsibilities within the organization.
            </p>
            <p class="supporting-fact-text section-intro-text" style="margin-bottom:0;">
                Patrons are typically individuals with internationally recognized leadership, distinguished careers in global governance, diplomacy, academia, science, development, or public policy, and a strong reputation for integrity, wisdom, and service to the global public good.
            </p>
        </div>
        <div class="profile-grid">
            <?php foreach ($patrons_list as $p): ?>
                <?php pcsdf_person_card($p, 'title_role'); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Governance: Board of Directors -->
<section class="section" id="board" style="padding: 2.75rem 0; background: #FAFAFA; border-bottom: 1px solid #E5E7EB;">
    <div class="container">
        <div class="section-intro">
            <span class="red-block-heading">The Board of Directors</span>
            <h3 style="color:#000000; font-size:1.15rem; font-weight:800; margin:0.5rem 0;">Governance, Fiduciary Oversight, and Strategic Advisory</h3>
            <p class="supporting-fact-text section-intro-text">
                The Board of Directors holds the formal governance authority and fiduciary responsibility for the Forum. Board members also contribute strategic and professional advisory expertise, helping guide the organization’s long-term development.
            </p>

            <div class="grid-2col" style="gap:1.25rem; margin:1rem 0 1.5rem 0;">
                <div style="background:#FFFFFF; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.15rem;">
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">Role</h4>
                    <p class="supporting-fact-text" style="margin-bottom:0.75rem;">The Board ensures institutional governance, exercises fiduciary oversight, and provides strategic leadership.</p>
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">Responsibilities</h4>
                    <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0; line-height:1.65;">
                        <li>fiduciary stewardship of the organization’s resources</li>
                        <li>compliance with legal and regulatory requirements</li>
                        <li>approval of strategic direction and institutional policies</li>
                        <li>oversight of financial management, audit, and risk management</li>
                        <li>safeguarding the Forum’s mission and reputation</li>
                        <li>advising on strategy, partnerships, and institutional development</li>
                    </ul>
                </div>
                <div style="background:#FFFFFF; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.15rem;">
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">Qualifications</h4>
                    <p class="supporting-fact-text" style="margin-bottom:0.4rem;">Board members typically bring expertise in:</p>
                    <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0 0 0.75rem 0; line-height:1.65;">
                        <li>governance and institutional leadership</li>
                        <li>law, compliance, and regulatory frameworks</li>
                        <li>finance, accounting, or audit oversight</li>
                        <li>international policy and diplomacy</li>
                        <li>sustainable development and global cooperation</li>
                        <li>strategic management and partnerships</li>
                    </ul>
                    <p class="supporting-fact-text" style="margin-bottom:0; font-weight:600;">Board members therefore serve both as fiduciary governors and strategic advisors.</p>
                </div>
            </div>
        </div>
        <div class="profile-grid">
            <?php foreach ($board_members as $m): ?>
                <?php pcsdf_person_card($m, 'role'); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Governance: Advisors -->
<section class="section" id="advisors" style="padding: 2.75rem 0; background: #FFFFFF; border-bottom: 1px solid #E5E7EB;">
    <div class="container">
        <div class="section-intro">
            <span class="red-block-heading">Advisors</span>
            <h3 style="color:#000000; font-size:1.15rem; font-weight:800; margin:0.5rem 0;">Technical and Subject-Matter Experts</h3>
            <p class="supporting-fact-text section-intro-text">
                Advisors provide specialized knowledge and professional expertise supporting the Forum’s research, partnerships, and global initiatives. They typically serve in their personal professional capacity.
            </p>

            <div class="grid-2col" style="gap:1.25rem; margin:1rem 0 1.5rem 0;">
                <div style="background:#FAFAFA; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.15rem;">
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">Role</h4>
                    <p class="supporting-fact-text" style="margin-bottom:0.75rem;">Advisors strengthen the Forum’s technical, intellectual, and policy expertise.</p>
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">Responsibilities</h4>
                    <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0 0 0.75rem 0; line-height:1.65;">
                        <li>provide subject-matter expertise and technical guidance</li>
                        <li>contribute to research, publications, and knowledge products</li>
                        <li>participate in conferences, forums, and dialogues</li>
                        <li>advise on emerging global trends and policy issues</li>
                    </ul>
                    <p class="supporting-fact-text" style="margin-bottom:0; font-weight:600;">Advisors do not carry fiduciary or legal governance responsibilities.</p>
                </div>
                <div style="background:#FAFAFA; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.15rem;">
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">Qualifications</h4>
                    <p class="supporting-fact-text" style="margin-bottom:0.4rem;">Advisors typically demonstrate expertise in fields such as:</p>
                    <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0; line-height:1.65;">
                        <li>climate science and environmental systems</li>
                        <li>economics and sustainable finance</li>
                        <li>peacebuilding and conflict prevention</li>
                        <li>global health and development</li>
                        <li>law, policy, and international institutions</li>
                        <li>technology governance and emerging systems</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="profile-grid">
            <?php foreach ($advisors_list as $a): ?>
                <?php pcsdf_person_card($a, 'title_role'); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Entity Partners and Focal Points -->
<section class="section" id="partners" style="padding: 2.75rem 0; background: #FAFAFA;">
    <div class="container">
        <div class="section-intro">
            <span class="red-block-heading">Entity Partners and Focal Points</span>
            <h3 style="color:#000000; font-size:1.15rem; font-weight:800; margin:0.5rem 0;">Institutional Collaborators</h3>
            <p class="supporting-fact-text section-intro-text">
                Entity Partners are organizations, research institutions, companies, or networks that collaborate with the Forum to advance shared objectives. Each partner designates a Focal Point, who acts as the liaison between the organization and the Forum.
            </p>

            <div class="grid-2col" style="gap:1.25rem; margin:1rem 0 1.5rem 0;">
                <div style="background:#FFFFFF; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.15rem;">
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">Role</h4>
                    <p class="supporting-fact-text" style="margin-bottom:0.75rem;">Entity Partners amplify the Forum’s global network-of-networks approach, enabling collaboration across sectors and regions.</p>
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">Responsibilities</h4>
                    <ul class="supporting-fact-text" style="padding-left:1.25rem; margin:0; line-height:1.65;">
                        <li>collaborate on events, conferences, and dialogues</li>
                        <li>contribute knowledge, research, and innovation</li>
                        <li>support joint initiatives and partnerships</li>
                        <li>participate in knowledge exchange and policy discussions</li>
                    </ul>
                    <p class="supporting-fact-text" style="margin-top:0.75rem; margin-bottom:0;">Focal Points coordinate collaboration between the Forum and their respective organizations, ensuring effective communication, alignment, and follow-through.</p>
                </div>
                <div style="background:#FFFFFF; border:1px solid #E5E7EB; border-left:3px solid #B91C1C; padding:1.15rem;">
                    <h4 style="color:#B91C1C; font-size:0.95rem; font-weight:800; margin-bottom:0.4rem;">A Global Community of Leadership</h4>
                    <p class="supporting-fact-text">Together, Patrons, Board members, Advisors, and Entity Partners form a diverse global community of leadership and expertise dedicated to advancing peace-led, climate-friendly, and regenerative pathways for sustainable development.</p>
                    <p class="supporting-fact-text" style="margin-bottom:0;">Through cooperation across all systems, scales, and stakeholders, the Forum seeks to strengthen stewardship of our shared planet and future generations.</p>
                </div>
            </div>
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
