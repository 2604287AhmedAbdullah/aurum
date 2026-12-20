<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';

$teamMembers = [
    [
        'name' => 'Amina Qureshi',
        'role' => 'Founder & Creative Director',
        'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80'
    ],
    [
        'name' => 'Daniel Mercer',
        'role' => 'Master Goldsmith',
        'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=500&q=80'
    ],
    [
        'name' => 'Elena Vance',
        'role' => 'Lead Gemologist (GIA)',
        'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=500&q=80'
    ],
    [
        'name' => 'Tariq Mahmood',
        'role' => 'Bespoke CAD Designer',
        'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=500&q=80'
    ],
    [
        'name' => 'Clara Lindholm',
        'role' => 'Head of Client Experience',
        'photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=500&q=80'
    ],
    [
        'name' => 'Hassan Raza',
        'role' => 'Operations & Quality Lead',
        'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=500&q=80'
    ],
];
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h1>Our Story</h1>
            <p>Craftsmanship rooted in heritage, transparency, and modern elegance.</p>
        </div>

        <div class="form-card" style="margin-bottom:2.2rem;">
            <h2>From a Single Bench to a Fine Jewelry House</h2>
            <p style="margin-top:0.8rem; color:#5a544c;">
                Aurum Fine Jewelry began in 2016 as a small family-run goldsmithing bench dedicated to restoring antique signet rings and bridal heirlooms.
                Listening closely to our clients, we noticed a gap between mass-produced fast fashion and inaccessible luxury boutiques.
                Today, our six-person atelier designs, casts, and hand-polishes every piece in-house using recycled 14k, 18k, and 22k gold alongside traceable gemstones.
            </p>
        </div>

        <div class="grid-2" style="margin-bottom:3rem;">
            <div class="form-card">
                <span class="card-meta">Our Purpose</span>
                <h2 style="margin-bottom:0.6rem;">Mission</h2>
                <p style="color:#5a544c;">
                    To craft lasting, ethically sourced fine jewelry at transparent prices while upholding traditional bench-craftsmanship and personalized service for every client.
                </p>
            </div>
            <div class="form-card">
                <span class="card-meta">Looking Ahead</span>
                <h2 style="margin-bottom:0.6rem;">Vision</h2>
                <p style="color:#5a544c;">
                    To become the most trusted independent jewelry studio for modern heirlooms—where sustainable metals, responsible gem sourcing, and timeless design meet.
                </p>
            </div>
        </div>

        <div class="section-header">
            <h2>Meet Our 6-Member Team</h2>
            <p>The artisans, gemologists, and specialists behind every Aurum creation.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($teamMembers as $member): ?>
                <article class="card team-card">
                    <img src="<?= e($member['photo']) ?>" alt="<?= e($member['name']) ?>" <?= fallbackImgAttr() ?>>
                    <div class="card-body">
                        <h3 class="card-title"><?= e($member['name']) ?></h3>
                        <p class="card-meta" style="margin-bottom:0;"><?= e($member['role']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
