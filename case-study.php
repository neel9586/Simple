<?php
// Initialize data and template scripts
$project_id = isset($_GET['project']) ? $_GET['project'] : 'laurum';

// Defined Project Data Set
$projects = [
    'laurum' => [
        'title' => "Royal Jewelles Branding",
        'subtitle' => "Designing a comprehensive visual identity system and bespoke luxury packaging templates for an international couture jeweler.",
        'img' => "assets/laurum.png",
        'role' => "Lead Brand Designer",
        'client' => "Vales & Co.",
        'services' => "Brand Identity, Custom Packaging, Stationery Design",
        'timeline' => "3 Months (Q1 2026)",
        
        'bg_title' => "Context & Aspirations",
        'bg_text' => "<p>L'Aurum is a boutique jewelry brand with storefronts in Paris and London. Their visual assets, however, lacked the spatial luxury and meticulous detail that customers associate with their physical salons. The goal was to establish a visual identity system that highlights custom gold foil vectors, classic serif layouts, and sleek hot-stamp boxes for high-end boutique collections.</p><p>We researched luxury branding touchpoints, highlighting that logo geometry, custom typography curves, and tactile print finishes are crucial for brand value retention.</p>",
        
        'challenge_title' => "The Spatial Challenge",
        'challenge_text' => "<p>The task was to replace a traditional logo grid with a rich brand architectural system. We balanced fine outlines with high-contrast lettering layouts, assuring readability across large stationery displays, jewelry box embossings, and gold-dust text layers.</p><p>To solve this, we mapped three core brand touchpoints: the primary logomark geometry, the luxury stationery system layout, and the hot foil printing vectors. This successfully maintained brand integrity across digital and physical dimensions.</p>",
        
        'wireframe_title' => "Identity Blueprints",
        'wireframes' => [
            ['title' => "Logo Geometry Grid", 'detail' => "Bespoke vector grid and curvature ratios for the primary logomark"],
            ['title' => "Packaging Stamping Panel", 'detail' => "Hot-stamping and embossing die layout templates"]
        ],
        
        'colors' => [
            ['hex' => "#080809", 'name' => "Onyx Shadow"],
            ['hex' => "#D4AF37", 'name' => "Antique Gold"],
            ['hex' => "#ECDCB9", 'name' => "Champagne"]
        ],
        
        'stats' => [
            ['num' => "100%", 'label' => "Brand Consistency Score"],
            ['num' => "15+", 'label' => "Packaging Deliverables"],
            ['num' => "PMS", 'label' => "Pantone Metallic Verified"]
        ],
        
        'prev_id' => "aether",
        'prev_name' => "NB Resort",
        'next_id' => "vanguard",
        'next_name' => "Finance Dashboard"
    ],
    'vanguard' => [
        'title' => "Finance Dashboard Editorial",
        'subtitle' => "Formatting financial statistics, historical memoirs, and complex charts into a high-end, premium coffee table edition.",
        'img' => "assets/vanguard.png",
        'role' => "Lead Editorial Designer",
        'client' => "Vanguard Press",
        'services' => "Book Layout, Cover Design, Font Curation",
        'timeline' => "5 Months (Q3-Q4 2025)",
        
        'bg_title' => "Simplifying High Values",
        'bg_text' => "<p>Vanguard Press requested a commemorative premium printed edition celebrating their private wealth history. Their legacy statistics were dense and unstructured, demanding an editorial designer to convert complex transcripts into beautiful coffee table layouts.</p><p>We structured the page elements, choosing custom serif type pairings and a strict asymmetric grid system to optimize visual balance across multi-page folds.</p>",
        
        'challenge_title' => "Typographic Geometry",
        'challenge_text' => "<p>Formatting complex charts within editorial pages requires strict grid discipline. We designed a modular grid framework, using thin gold rules to segment texts. Typografic hierarchies replace raw number tables, keeping pages elegant, legible, and balanced.</p><p>Varnish highlights and gold borders form a structural visual hierarchy, rewarding active study while keeping layouts spacious and classy.</p>",
        
        'wireframe_title' => "Editorial Blueprint Grids",
        'wireframes' => [
            ['title' => "Layout Baseline Grid", 'detail' => "Grid baseline systems and margins map for typography alignment"],
            ['title' => "Cover Foil Die vector", 'detail' => "Vector layout templates for debossing cover textures"]
        ],
        
        'colors' => [
            ['hex' => "#0d0d0e", 'name' => "Charcoal Navy"],
            ['hex' => "#bfa15f", 'name' => "Satin Gold"],
            ['hex' => "#8e8e93", 'name' => "Steel Secondary"]
        ],
        
        'stats' => [
            ['num' => "480", 'label' => "Pages Fully Formatted"],
            ['num' => "2", 'label' => "Custom Serif Typefaces"],
            ['num' => "100%", 'label' => "Press Registration Accuracy"]
        ],
        
        'prev_id' => "laurum",
        'prev_name' => "Royal Jewelles Branding",
        'next_id' => "aether",
        'next_name' => "NB Resort"
    ],
    'aether' => [
        'title' => "NB Resort Campaign Series",
        'subtitle' => "Developing a dramatic typographic poster campaign and fine advertising series to announce the launch of alpine residences.",
        'img' => "assets/aether.png",
        'role' => "Graphic Designer & Art Director",
        'client' => "Aether Group Ltd.",
        'services' => "Poster Sequences, Fine Typography, Art Direction",
        'timeline' => "4 Months (2025)",
        
        'bg_title' => "The campaign Experience",
        'bg_text' => "<p>Aether operates boutique Alpine chalets. The goal was to build an advertising poster campaign that feels as relaxing and editorial as checking into the resort. The launch campaign demanded visual consistency representing Alpine serenity.</p><p>We designed a high-contrast poster series, matching scenic visual photos of snowy peaks with elegant serif lettering overlays and thin frame grids to communicate spatial luxury.</p>",
        
        'challenge_title' => "Contrast and Print Polish",
        'challenge_text' => "<p>High-resolution posters require sharp legibility in varying sizes (from billboard scales to print catalogs). We established a grid structure using thin gold outline margins, ensuring the text layers stand out clearly from mountain backdrops.</p><p>This layout strategy, combined with high-contrast screen inks, ensures that the campaign retains luxury detail in both outdoor displays and print media.</p>",
        
        'wireframe_title' => "Composition Blueprints",
        'wireframes' => [
            ['title' => "Poster Layout Blueprint", 'detail' => "Typographic spacing, frame margins, and visual grid alignments"],
            ['title' => "Grid Grid Alignment Map", 'detail' => "Vector math alignments for billboard and canvas prints"]
        ],
        
        'colors' => [
            ['hex' => "#080809", 'name' => "Obsidian Onyx"],
            ['hex' => "#e5d5c0", 'name' => "Champagne Sand"],
            ['hex' => "#bfa15f", 'name' => "Muted Gold"]
        ],
        
        'stats' => [
            ['num' => "12", 'label' => "Unique Poster Layouts"],
            ['num' => "3", 'label' => "Campaign Sequences"],
            ['num' => "Nom", 'label' => "FWA Campaign Nomination"]
        ],
        
        'prev_id' => "vanguard",
        'prev_name' => "Finance Dashboard",
        'next_id' => "laurum",
        'next_name' => "Royal Jewelles Branding"
    ]
];

// Verify the project parameter or default
if (!array_key_exists($project_id, $projects)) {
    $project_id = 'laurum';
}

$p = $projects[$project_id];

// Display the header
include 'header.php';
?>

<!-- Case Study Hero -->
<section class="cs-hero">
    <div class="container" style="width: 100%;">
        <span class="section-label">Case Study</span>
        <h1 class="hero-headline" style="font-size: 4rem; margin-bottom: 1.5rem;"><?php echo htmlspecialchars($p['title']); ?></h1>
        <p class="hero-desc" style="max-width: 800px; margin-bottom: 0;"><?php echo htmlspecialchars($p['subtitle']); ?></p>

        <!-- Project Meta Details Grid -->
        <div class="cs-meta-grid">
            <div>
                <span class="cs-meta-label">My Role</span>
                <span class="cs-meta-val"><?php echo htmlspecialchars($p['role']); ?></span>
            </div>
            <div>
                <span class="cs-meta-label">Client</span>
                <span class="cs-meta-val"><?php echo htmlspecialchars($p['client']); ?></span>
            </div>
            <div>
                <span class="cs-meta-label">Services</span>
                <span class="cs-meta-val"><?php echo htmlspecialchars($p['services']); ?></span>
            </div>
            <div>
                <span class="cs-meta-label">Timeline</span>
                <span class="cs-meta-val"><?php echo htmlspecialchars($p['timeline']); ?></span>
            </div>
        </div>
    </div>
</section>

<!-- Banner visual -->
<div class="container">
    <img src="<?php echo htmlspecialchars($p['img']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?> Visual Showcase Banner" class="cs-banner-img">
</div>

<!-- Project Context block -->
<section class="container" style="padding-bottom: 0;">
    <div class="cs-content-block">
        <div class="cs-section-side">
            <span class="section-label">Background</span>
            <h3><?php echo htmlspecialchars($p['bg_title']); ?></h3>
        </div>
        <div class="cs-body-text">
            <?php echo $p['bg_text']; ?>
        </div>
    </div>
</section>

<!-- Project Challenges block -->
<section class="container" style="padding-top: 0; padding-bottom: 0;">
    <div class="cs-content-block">
        <div class="cs-section-side">
            <span class="section-label">Execution</span>
            <h3><?php echo htmlspecialchars($p['challenge_title']); ?></h3>
        </div>
        <div class="cs-body-text">
            <?php echo $p['challenge_text']; ?>
        </div>
    </div>
</section>

<!-- Creative Deliverables block -->
<section class="container" style="padding-top: 0; padding-bottom: 0;">
    <div class="cs-content-block">
        <div class="cs-section-side">
            <span class="section-label">Design Deliverables</span>
            <h3><?php echo htmlspecialchars($p['wireframe_title']); ?></h3>
        </div>
        <div>
            <!-- Custom Dynamic Blueprints Wireframes Grid -->
            <div class="cs-wireframes-grid">
                <?php foreach ($p['wireframes'] as $index => $wf): ?>
                    <div class="cs-wireframe-item">
                        <div class="cs-wf-schema">
                            <div class="cs-wf-line short"></div>
                            <div class="cs-wf-line"></div>
                            <div class="cs-wf-block"></div>
                            <div class="cs-wf-line half"></div>
                        </div>
                        <div class="cs-wf-title">
                            <span><?php echo htmlspecialchars($wf['title']); ?></span>
                            <span style="font-size: 0.6rem; color: var(--gold-muted);">BluePrint v<?php echo $index + 1; ?>.0</span>
                        </div>
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">
                            <?php echo htmlspecialchars($wf['detail']); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Color Swatches Palette -->
            <h4 style="margin-top: 4rem; margin-bottom: 1.5rem; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.2rem; color: var(--gold);">
                Design System Palette
            </h4>
            <div class="cs-design-palette">
                <?php foreach ($p['colors'] as $color): ?>
                    <div class="color-swatch-wrapper">
                        <div class="color-swatch" style="background-color: <?php echo $color['hex']; ?>;"></div>
                        <span class="color-hex" style="display: block; font-weight: 500;"><?php echo htmlspecialchars($color['hex']); ?></span>
                        <span style="font-size: 0.6rem; color: var(--text-dim); text-transform: uppercase;"><?php echo htmlspecialchars($color['name']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Stats Project outcomes block -->
<section class="container" style="padding-top: 0;">
    <div class="cs-content-block" style="border-bottom: 1px solid var(--border); padding-bottom: 8rem;">
        <div class="cs-section-side">
            <span class="section-label">Validation</span>
            <h3>Impact &amp;<br>Product Outcomes</h3>
        </div>
        <div>
            <p class="cs-body-text" style="margin-bottom: 2rem;">
                Through iterative grid composition, meticulous typographic styling to align with brand definitions, and precise print quality reviews, the finished layouts attained notable progress indicators:
            </p>
            
            <div class="statistics-row">
                <?php foreach ($p['stats'] as $s): ?>
                    <div class="stat-item">
                        <span class="stat-num"><?php echo htmlspecialchars($s['num']); ?></span>
                        <span class="stat-label"><?php echo htmlspecialchars($s['label']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Next Case studies navigaton links -->
<section class="container" style="border-left: 1px solid var(--border); border-right: 1px solid var(--border);">
    <div class="cs-footer-navigation">
        <div>
            <span class="cs-nav-label">Previous Case Study</span>
            <a href="case-study.php?project=<?php echo $p['prev_id']; ?>" class="cs-nav-project-name serif-txt">
                &larr; <?php echo htmlspecialchars($p['prev_name']); ?>
            </a>
        </div>
        
        <div style="text-align: right;">
            <span class="cs-nav-label">Next Case Study</span>
            <a href="case-study.php?project=<?php echo $p['next_id']; ?>" class="cs-nav-project-name serif-txt">
                <?php echo htmlspecialchars($p['next_name']); ?> &rarr;
            </a>
        </div>
    </div>
</section>

<?php
include 'footer.php';
?>
