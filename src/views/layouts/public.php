<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLang(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?php echo URLROOT; ?>/">
    <title><?php echo Language::get('site_title'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body lang="<?php echo Language::getCurrentLang(); ?>">
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <a href="" class="logo">
                    <span class="logo-kh">ប្រព័ន្ធគ្រប់គ្រងវត្តអារាម</span>
                    <span class="logo-en">Pagoda Management System</span>
                </a>
                <nav class="main-nav">
                    <a href=""><?php echo Language::get('home_menu'); ?></a>
                    <div class="lang-switcher">
                        <!-- THE FIX IS HERE: Added URLROOT to create a full, absolute path -->
                        <a href="<?php echo URLROOT; ?>/home/switchLang/kh" class="lang-link <?php echo (Language::getCurrentLang() === 'kh') ? 'active' : ''; ?>">ខ្មែរ</a>
                        <span>|</span>
                        <a href="<?php echo URLROOT; ?>/home/switchLang/en" class="lang-link <?php echo (Language::getCurrentLang() === 'en') ? 'active' : ''; ?>">EN</a>
                    </div>
                    <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-login">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </nav>
            </div>
        </div>
    </header>
    <main>
        <div class="container">
            <?php echo $content; ?>
        </div>
    </main>
    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo Language::get('copyright'); ?></p>
        </div>
    </footer>
    <script src="assets/js/main.js"></script>
</body>

</html>