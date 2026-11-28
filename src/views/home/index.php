<?php ob_start(); // Start output buffering 
?>

<div class="hero-section">
    <!-- Text is now called from the database for easy translation management -->
    <h1><?php echo Language::get('hero_title'); ?></h1>
    <p style="color: var(--text-muted); font-size: 1.2rem;"><?php echo Language::get('hero_subtitle'); ?></p>
</div>

<div class="pagoda-grid">
    <?php foreach ($data['pagodas'] as $pagoda): ?>
        <div class="pagoda-card">
            <!-- 
                IMAGE FIX:
                This now uses the FULL URL directly from the database.
                It will NOT be affected by the <base href> tag.
                This is the most reliable method for external links.
            -->
            <img src="<?php echo htmlspecialchars($pagoda['image_url']); ?>" alt="<?php echo htmlspecialchars($pagoda['name']); ?>">

            <div class="card-content">
                <h3>
                    <span class="name-kh"><?php echo htmlspecialchars($pagoda['name']); ?></span>
                </h3>
                <div class="province"><?php echo htmlspecialchars($pagoda['province_name']); ?></div>
                <p><?php echo htmlspecialchars($pagoda['description']); ?>...</p>
                <a href="pagoda/detail/<?php echo $pagoda['id']; ?>" class="btn">
                    <?php echo Language::get('view_details'); ?>
                </a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php
$content = ob_get_clean(); // Get content from buffer
include APPROOT . '/src/views/layouts/public.php'; // Include the layout
?>