<?php ob_start(); // Start output buffering 
?>

<style>
    /* ... (CSS code from before) ... */
</style>

<div class="pagoda-detail-header">
    <!-- 
        IMAGE FIX:
        This also uses the FULL URL directly from the database, ensuring it always works.
    -->
    <img src="<?php echo htmlspecialchars($data['pagoda']['image_url']); ?>" alt="<?php echo htmlspecialchars($data['pagoda']['name_en']); ?>">

    <h1>
        <span class="name-kh"><?php echo htmlspecialchars($data['pagoda']['name_kh']); ?></span>
        <span class="name-en"><?php echo htmlspecialchars($data['pagoda']['name_en']); ?></span>
    </h1>
    <p class="pagoda-location">
        <strong><?php echo Language::get('location'); ?>:</strong> <?php echo htmlspecialchars($data['pagoda']['province_name']); ?>
    </p>
</div>

<div class="detail-grid">
    <div class="main-content">
        <h2><?php echo (Language::getCurrentLang() == 'kh') ? 'ប្រវត្តិ' : 'History'; ?></h2>
        <p class="pagoda-description"><?php echo nl2br(htmlspecialchars($data['pagoda']['history'])); ?></p>
    </div>

    <aside class="sidebar">
        <div class="sidebar-widget">
            <h3><?php echo (Language::getCurrentLang() == 'kh') ? 'ព័ត៌មានលម្អិត' : 'Details'; ?></h3>
            <ul class="info-list">
                <?php if (!empty($data['pagoda']['established_year']) && $data['pagoda']['established_year'] != '0000'): ?>
                    <li>
                        <span class="icon"><i class="fas fa-calendar-alt"></i></span>
                        <div>
                            <span class="label"><?php echo (Language::getCurrentLang() == 'kh') ? 'ឆ្នាំកសាង:' : 'Founded:'; ?></span>
                            <span><?php echo htmlspecialchars($data['pagoda']['established_year']); ?></span>
                        </div>
                    </li>
                <?php endif; ?>
                <?php
                $abbot_name_key = 'abbot_name_' . Language::getCurrentLang();
                if (!empty($data['pagoda'][$abbot_name_key])):
                ?>
                    <li>
                        <span class="icon"><i class="fas fa-user"></i></span>
                        <div>
                            <span class="label"><?php echo (Language::getCurrentLang() == 'kh') ? 'ព្រះចៅអធិការ:' : 'Abbot:'; ?></span>
                            <span><?php echo htmlspecialchars($data['pagoda'][$abbot_name_key]); ?></span>
                        </div>
                    </li>
                <?php endif; ?>
                <?php if (!empty($data['pagoda']['contact_phone'])): ?>
                    <li>
                        <span class="icon"><i class="fas fa-phone"></i></span>
                        <div>
                            <span class="label"><?php echo (Language::getCurrentLang() == 'kh') ? 'ទំនាក់ទំនង:' : 'Contact:'; ?></span>
                            <span><?php echo htmlspecialchars($data['pagoda']['contact_phone']); ?></span>
                        </div>
                    </li>
                <?php endif; ?>
                <?php if (!empty($data['pagoda']['facebook_url'])): ?>
                    <li>
                        <span class="icon"><i class="fab fa-facebook-f"></i></span>
                        <div>
                            <span class="label">Facebook:</span>
                            <span><a href="<?php echo htmlspecialchars($data['pagoda']['facebook_url']); ?>" target="_blank" rel="noopener noreferrer">Visit Page</a></span>
                        </div>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </aside>
</div>

<a href="<?php echo URLROOT; ?>" class="back-link" style="margin-top: 30px;">
    <i class="fas fa-arrow-left"></i> <?php echo Language::get('back_to_home'); ?>
</a>

<?php
$content = ob_get_clean();
include APPROOT . '/src/views/layouts/public.php';
?>