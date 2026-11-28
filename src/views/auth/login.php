<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLang(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Language::get('login_title_admin'); ?> - CPMS</title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* ... (Your existing login CSS styles remain unchanged) ... */
        body.login-page {
            background-color: var(--background-light);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: var(--font-en);
        }

        body[lang="kh"].login-page,
        body[lang="kh"].login-page label,
        body[lang="kh"].login-page input,
        body[lang="kh"].login-page .error-message,
        body[lang="kh"].login-page .back-to-site a,
        body[lang="kh"].login-page .register-link p,
        body[lang="kh"].login-page .register-link a {
            font-family: var(--font-kh);
        }

        .login-wrapper {
            max-width: 400px;
            width: 100%;
            padding: 20px;
            position: relative;
        }

        .login-lang-switcher {
            position: absolute;
            top: 20px;
            right: 40px;
            background: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .login-lang-switcher a {
            text-decoration: none;
            font-weight: 600;
            color: var(--text-muted);
            opacity: 0.7;
        }

        .login-lang-switcher a.active {
            color: var(--primary-color);
            opacity: 1;
        }

        .login-lang-switcher a[href*="switchLang/kh"] {
            font-family: var(--font-kh);
        }

        .login-box {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            margin-top: 50px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-logo h2 {
            font-family: var(--font-kh);
            font-size: 1.8rem;
            color: var(--text-dark);
            margin: 0;
            font-weight: 700;
        }

        .login-logo p {
            color: var(--text-muted);
            font-family: var(--font-en);
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 1rem;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(13, 94, 82, 0.2);
        }

        .btn-container {
            text-align: center;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 600;
            background: var(--primary-color);
            color: white;
        }

        body[lang="kh"] .btn-login {
            font-family: var(--font-kh);
            font-weight: 700;
        }

        .btn-login:hover {
            background-color: var(--primary-color-dark);
        }

        .error-message {
            color: #842029;
            background: #f8d7da;
            padding: 12px;
            border-radius: 5px;
            text-align: center;
            margin-bottom: 20px;
            border: 1px solid #f5c2c7;
        }

        .sub-link-container {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }

        .sub-link-container a {
            color: var(--text-muted);
            text-decoration: none;
        }

        .sub-link-container a:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        .register-link {
            margin-top: 15px;
        }

        .register-link a {
            color: var(--primary-color);
            font-weight: 600;
        }
    </style>
</head>

<body class="login-page" lang="<?php echo Language::getCurrentLang(); ?>">
    <div class="login-wrapper">

        <div class="login-lang-switcher">
            <!-- THE FIX IS HERE: Added URLROOT to create a full, absolute path -->
            <a href="<?php echo URLROOT; ?>/home/switchLang/kh" class="lang-link <?php echo (Language::getCurrentLang() === 'kh') ? 'active' : ''; ?>">ខ្មែរ</a>
            <span>|</span>
            <a href="<?php echo URLROOT; ?>/home/switchLang/en" class="lang-link <?php echo (Language::getCurrentLang() === 'en') ? 'active' : ''; ?>">EN</a>
        </div>

        <div class="login-box">
            <div class="login-logo">
                <h2><?php echo Language::get('site_title'); ?></h2>
                <p><?php echo Language::get('login_welcome_message'); ?></p>
            </div>

            <?php if (!empty($data['error'])): ?>
                <div class="error-message"><?php echo $data['error']; ?></div>
            <?php endif; ?>

            <?php flash('register_success'); // Display success message after registration 
            ?>

            <form action="<?php echo URLROOT; ?>/auth/attemptLogin" method="post">
                <div class="form-group">
                    <label for="username"><?php echo Language::get('login_label_username'); ?></label>
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($data['username']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="password"><?php echo Language::get('login_label_password'); ?></label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="btn-container">
                    <button type="submit" class="btn-login"><?php echo Language::get('login_button_text'); ?></button>
                </div>
            </form>
        </div>

        <div class="sub-link-container register-link">
            <p>មិនមានគណនីទេ? <a href="<?php echo URLROOT; ?>/auth/register">ចុះឈ្មោះនៅទីនេះ</a></p>
        </div>

        <div class="sub-link-container back-to-site">
            <a href="<?php echo URLROOT; ?>">← <?php echo Language::get('back_to_home'); ?></a>
        </div>
    </div>

    <script src="<?php echo URLROOT; ?>/assets/js/main.js"></script>
</body>

</html>