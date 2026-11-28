<!DOCTYPE html>
<html lang="<?php echo Language::getCurrentLang(); ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>បង្កើតគណនីថ្មី - CPMS</title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/assets/css/style.css">

    <style>
        body.register-page {
            background-color: var(--background-light);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 0;
            font-family: var(--font-en);
        }

        body[lang="kh"].register-page,
        body[lang="kh"].register-page label,
        body[lang="kh"].register-page input {
            font-family: var(--font-kh);
        }

        .register-wrapper {
            max-width: 450px;
            width: 100%;
            padding: 20px;
        }

        .register-box {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
        }

        .register-logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .register-logo h2 {
            font-family: var(--font-kh);
            font-size: 1.8rem;
            color: var(--text-dark);
            margin: 0;
        }

        .register-logo p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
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

        .form-group .error {
            color: #dc3545;
            font-size: 0.85em;
            margin-top: 5px;
            display: block;
            font-weight: 500;
        }

        body[lang="kh"] .form-group .error {
            font-family: var(--font-kh);
        }

        .btn-register {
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

        body[lang="kh"] .btn-register {
            font-family: var(--font-kh);
            font-weight: 700;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
        }

        .login-link a {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body class="register-page" lang="<?php echo Language::getCurrentLang(); ?>">
    <div class="register-wrapper">
        <div class="register-box">
            <div class="register-logo">
                <h2>បង្កើតគណនីថ្មី</h2>
                <p>បង្កើតគណនីអ្នកគ្រប់គ្រងថ្មី</p>
            </div>

            <form action="<?php echo URLROOT; ?>/auth/attemptRegister" method="post">
                <div class="form-group">
                    <label for="full_name">ឈ្មោះពេញ</label>
                    <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($data['full_name']); ?>">
                    <span class="error"><?php echo $data['errors']['full_name'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="username">ឈ្មោះអ្នកប្រើប្រាស់</label>
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($data['username']); ?>">
                    <span class="error"><?php echo $data['errors']['username'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="email">អ៊ីមែល</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($data['email']); ?>">
                    <span class="error"><?php echo $data['errors']['email'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="password">ពាក្យសម្ងាត់</label>
                    <input type="password" name="password" id="password">
                    <span class="error"><?php echo $data['errors']['password'] ?? ''; ?></span>
                </div>
                <div class="form-group">
                    <label for="confirm_password">បញ្ជាក់ពាក្យសម្ងាត់</label>
                    <input type="password" name="confirm_password" id="confirm_password">
                    <span class="error"><?php echo $data['errors']['confirm_password'] ?? ''; ?></span>
                </div>

                <button type="submit" class="btn-register">ចុះឈ្មោះ</button>
            </form>
        </div>
        <div class="login-link">
            <p>មានគណនីរួចហើយ? <a href="<?php echo URLROOT; ?>/auth/login">ចូលប្រព័ន្ធនៅទីនេះ</a></p>
        </div>
    </div>
</body>

</html>