<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLang(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?php echo URLROOT; ?>/">
    <title><?php echo Language::get('admin_panel_title'); ?> - <?php echo $data['title'] ?? ''; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="admin-area" lang="<?php echo Language::getCurrentLang(); ?>">
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <h2><?php echo Language::get('admin_panel_title'); ?></h2>
            <ul>
                <li><a href="admin/dashboard"><?php echo Language::get('admin_menu_dashboard'); ?></a></li>
                <li><a href="admin/pagodas"><?php echo Language::get('admin_menu_manage_pagodas'); ?></a></li>
                <li><a href="#"><?php echo Language::get('admin_menu_manage_users'); ?></a></li>
                <hr style="border-color: #34495e; margin: 15px 0;">
                <li><a href=""><?php echo Language::get('admin_menu_view_site'); ?></a></li>
                <li><a href="auth/logout"><?php echo Language::get('admin_menu_logout'); ?></a></li>
            </ul>
        </aside>
        <main class="admin-content">
            <?php include APPROOT . '/src/views/partials/flash_message.php'; ?>
            <?php echo $content; ?>
        </main>
    </div>
</body>

</html>