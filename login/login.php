
<?php
    include '../_base.php';
    $_title = 'Login';
    $message = temp('message');

    if (is_post()) {
        $email    = req('email');
        $password = req('password');

        $_err = [];

        // Validate: email
        if ($email == '') {
            $_err['email'] = 'Required';
        }
        else if (!is_email($email)) {
            $_err['email'] = 'Invalid email';
        }

        // Validate: password
        if ($password == '') {
            $_err['password'] = 'Required';
        }

        // Login
        
        // Login
        if (!$_err) {
            $stm = $_db->prepare('
                SELECT * FROM user
                WHERE email = ? AND password = SHA1(?)
            ');
            $stm->execute([$email, $password]);
            $u = $stm->fetch();

            if ($u) {

                // Check email verification
                if ($u->email_verified != 1 || $u->valid != 1) {

                    // Save verification session
                    $_SESSION['verify_user_id'] = $u->user_id;
                    $_SESSION['verify_email'] = $u->email;

                    temp('message', 'Please verify your email before logging in.');

                    redirect('/login/verify_email.php');
                }

                temp('message', 'Login successfully, Welcome ' . $u->username);

                // Clean user role
                $u->role = strtolower(trim($u->role));

                // Redirect based on user role
                $url = ($u->role === 'admin')
                    ? '/admin/dashboard.php'
                    : '/student/dashboard.php';

                login($u, $url);
                
            }
            else {
                $_err['password'] = 'Not matched';
            }
        }

    }
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $_title ?? 'Library Hub' ?></title>
    <link rel="shortcut icon" href="/images/favicon.png">
    <link rel="stylesheet" href="/css/app.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="/js/app.js"></script>
</head>

<header class="header">
    <div class="logo">
        <img src="/images/logo.png" alt="Logo">
    </div>
</header>


<main class="main-content login-page">
    <?php if($message):?>
        <div class = "success-message">
            <?= encode($message) ?>
        </div>
    <?php endif;?>  

<div class="login_layout">
    <div class="image-auth-card">
         <img src="/images/layout.png" alt="Story Vault">
    </div>

<div class="auth-card">
        <div class="message-login">
            <h1 class="auth-card__title">Welcome Back</h1>
            <p>Login account </p>
        </div>
    <form method="post" class="auth-form">


        <label for="email" class="sr-only">Email</label>
        <div>
            <?php html_text('email', 'placeholder="Email address" maxlength="100"') ?>
            <?php err('email') ?>
        </div>
        

        <label for="password" class="sr-only">Password</label>
        <div>
            <div class="password-wrapper">
            <?php html_password('password', 'placeholder="Password" maxlength="100" id="password"') ?>
            <a href="#" class="toggleBtn" data-target="#password"> 
                <img src="/images/toggle_password_off.png" id="eyeIcon" alt="Show Password">
            </a>

            </div>
        </div>

        <div class="error-slot">
            <?php err('password') ?>
        </div>

        <div>
            <a href="forget_pass.php" class="auth-link-forget">
                Forgot password?
            </a>
        </div>

        <button class="auth-btn-primary">Login</button>

        <p class="auth-footer-text">
            Don't have an account?
            <a href="register.php" class="auth-link">Sign Up</a>
        </p>

    </form>
</div>
</div>
</main>
<?php
    include '../_footer.php';
?>
