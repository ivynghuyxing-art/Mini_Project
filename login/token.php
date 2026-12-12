<?php
    include '../_base.php';
    $_title = 'reset Password';
    $_err = [];
    // ----------------------------------------------------------------------------

    $_db->query('DELETE FROM token WHERE expire < NOW()');

    $id = req('id');

    if (!is_exists($id, 'token', 'id')) {
        temp('message', 'Invalid token. Try again');
        redirect('/');
    }

    if (is_post()) {
        $password = req('password');
        $confirm  = req('confirm');

        if ($password == '') {
            $_err['password'] = 'Required';
        }
        else if (strlen($password) < 8 || strlen($password) > 20) {
            $_err['password'] = 'Between 8-20 characters';
        }
        else if (!preg_match('/[A-Z]/', $password)) {
        $_err['password'] = 'Must contain at least one uppercase letter';
        }
        else if (!preg_match('/[a-z]/', $password)) {
            $_err['password'] = 'Must contain at least one lowercase letter';
        }
        else if (!preg_match('/[0-9]/', $password)) {
            $_err['password'] = 'Must contain at least one number';
        }
        else if (!preg_match('/[!@#$%^&*()_+]/', $password)) {
            $_err['password'] = 'Must contain at least one special character';
        }


        if ($confirm == '') {
            $_err['confirm'] = 'Required';
        }
        else if (strlen($confirm) < 8 || strlen($confirm) > 20) {
            $_err['confirm'] = 'Between 8-20 characters';
        }
        else if ($confirm != $password) {
            $_err['confirm'] = 'Not matched';
        }
        else if (!preg_match('/[A-Z]/', $confirm)) {
            $_err['confirm'] = 'Must contain at least one uppercase letter';
        }
        else if (!preg_match('/[a-z]/', $confirm)) {
            $_err['confirm'] = 'Must contain at least one lowercase letter';
        }
        else if (!preg_match('/[0-9]/', $confirm)) {
            $_err['confirm'] = 'Must contain at least one number';
        }
        else if (!preg_match('/[!@#$%^&*()_+]/', $confirm)) {
            $_err['confirm'] = 'Must contain at least one special character';
        }
        
        if (!$_err) {
            $stm = $_db->prepare('
                UPDATE user
                SET password = SHA(?)
                WHERE user_id = (SELECT user_id FROM token WHERE id = ?)
            ');
            $stm->execute([$password, $id]);

            $stm = $_db->prepare('DELETE FROM token WHERE id = ?');
            $stm->execute([$id]);

            temp('message', 'Record updated');
            redirect('/login/login.php');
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
        <div class ="logo">
            <img src="/images/logo.png" alt="Logo">
        </div>
</header>
<main class="main-content">
    <div class="message_reset_password">
        <h1>Reset password</h1>
        <p>Resetting a new password</p>
    </div>
    
<form method="post" class="tokenForm">
    
    <label for="password">Password</label>
    <div class="password-wrapper">
        <?php html_password('password', ' placeholder="Enter new password "class="password_input" id="password"') ?>
        <a href="#" class="toggleBtn" data-target="#password"> 
                <img src="/images/toggle_password_off.png" id="eyeIcon" alt="Show Password">
        </a>
    </div>
    <div class="error_slot">
        <?php err('password') ?>
    </div>

    <label for="confirm">Confirm</label>
    <div class="password-wrapper">
        <?php html_password('confirm', ' placeholder="Confirm password " class="password_input" id="confirm"') ?>
        <a href="#" class="toggleBtn" data-target="#confirm"> 
                <img src="/images/toggle_password_off.png" id="eyeIcon" alt="Show Password">
        </a>
    </div>
    <div class="error_slot">
        <?php err('confirm') ?>
    </div>
    

    <div class="password_progress">
        <div id="percentage_password" class="pass-percentage"></div>
    </div>
    <p id="message_password"></p>
        

    <p class="pass_contain">Password must contain:</p>
        <ul class="password_icons" id="Condition_password">
            <li data-rule="length">Must contain at least 8 or 20 characters</li>
            <li data-rule="uppercase">Must contain at least one uppercase letter</li>
            <li data-rule="lowercase">Must contain at least one lowercase letter</li>
            <li data-rule="number">Must contain at least one number</li>
            <li data-rule="special">Must contain at least one special character (!@#$%^&*()_+)</li>
        </ul> 

    <section>
        <button type="submit">Submit</button>
        <button type="reset">Reset</button>
    </section>
</form>
</main>
<script>
    document.getElementById('password').addEventListener('input', evalPasswordStrength);
    evalPasswordStrength();
</script>

<?php
include '../_footer.php';

