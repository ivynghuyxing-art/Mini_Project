<?php 
include '../_base.php';
$_user = $_SESSION['user'] ?? null;

$_err =[];
auth(['member']);

if (is_post()) {
        $current = req('current');
        $password = req('password');
        $confirm  = req('confirm');

        if($current == ''){
            $_err['current'] = 'Required';
        }
        else if($current == $password){
            $_err['current'] = 'Current and new password cannot be same!';
        }
        else{
            $stm = $_db->prepare('SELECT COUNT(*) FROM user WHERE user_id =? AND password = SHA(?)');
            $stm->execute([$_user->user_id, $current]);
            if($stm->fetchColumn() == 0){
                $_err['current'] = 'Not matched';
            }
        }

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
                WHERE user_id = ?
            ');
            $stm->execute([$password, $_user->user_id]);

            temp('message', 'Record updated');
            redirect('/Student/profile.php');
        }
    }
include '../_head.php';
?>
<main class="maint-content">
    <div class="reset-password-member">
        <h2>Reset Password</h2>

        <p>Update your password to keep your account secure</p>
    </div>
<form method="post" class="update_pass_form">
    <label for="password">Current Password</label>
    <div class="password-wrapper">
        <?php html_password('current', 'class="password_input" id="current"') ?>
        <a href="#" class="toggleBtn" data-target="#current"> 
            <img src="/images/toggle_password_off.png" id="eyeIcon" alt="Show Password">
        </a>
    </div>

    <div class="error-slot">
        <?php err('current') ?>
    </div>

    <label for="password">Password</label>
    <div class="password-wrapper">
        <?php html_password('password', 'class="password_input" id="password"') ?>
        <a href="#" class="toggleBtn" data-target="#password"> 
            <img src="/images/toggle_password_off.png" id="eyeIcon" alt="Show Password">
        </a>

    </div>
    <div class="error-slot">
        <?php err('password') ?>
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

    <label for="confirm">Confirm</label>
    <div class="password-wrapper">
        <?php html_password('confirm', 'class="password_input" id="confirm"') ?>
        <a href="#" class="toggleBtn" data-target="#confirm"> 
            <img src="/images/toggle_password_off.png" id="eyeIcon" alt="Show Password">
        </a>
    </div>
    <div class="error-slot">
        <?php err('confirm') ?>
    </div>
    <div class="update_button_member">
        <section>
            <a href="/Student/profile.php">Cancel</a></button>
            <button type="submit">Submit</button>
            
        </section>
    </div>
</form> 

</main>

<script>
// ========================================
// Evaluate Password Strength
// ========================================
function evalPasswordStrength() {
    const strength = document.getElementById('password').value;
    const progress_bar = document.getElementById('percentage_password');
    const message = document.getElementById('message_password');

    let percentages = 0;

    if (strength.length >= 8 && strength.length <= 20) {
        percentages += 20;
    }

    if (/[!@#$%^&*()_+]/.test(strength)) {
        percentages += 20;
    }

    if (/[A-Z]/.test(strength)) {
        percentages += 20;
    }

    if (/[a-z]/.test(strength)) {
        percentages += 20;
    }

    if (/[0-9]/.test(strength)) {
        percentages += 20;
    }

    progress_bar.style.width = percentages + '%';

    if (percentages === 100) {
        progress_bar.style.background = 'green';
        message.style.color = 'green';
        message.textContent = 'The password is strong.';
    }
    else if (percentages >= 80) {
        progress_bar.style.background = 'lightgreen';
        message.style.color = 'lightgreen';
        message.textContent = 'The password is moderate.';
    }
    else if (percentages >= 60) {
        progress_bar.style.background = 'orange';
        message.style.color = 'orange';
        message.textContent = 'The password is weak.';
    }
    else if (percentages >= 20) {
        progress_bar.style.background = 'red';
        message.style.color = 'red';
        message.textContent = 'The password is very weak.';
    }
    else {
        progress_bar.style.background = 'white';
        message.style.color = 'black';
        message.textContent = '-';
    }

    const condition = {
        length: strength.length >= 8 && strength.length <= 20,
        uppercase: /[A-Z]/.test(strength),
        lowercase: /[a-z]/.test(strength),
        number: /[0-9]/.test(strength),
        special: /[!@#$%^&*()_+]/.test(strength)
    }

    document.querySelectorAll('#Condition_password li').forEach(function(li){
    li.classList.toggle('valid', condition[li.dataset.rule]);
});

}

document.getElementById('password').addEventListener('input', evalPasswordStrength);
evalPasswordStrength();


$(document).on('click', '.toggleBtn', function(e){
    e.preventDefault();

    const $Input = $($(this).data('target'));  
    const isHidden = $Input.attr('type') === 'password';

    $Input.attr('type', isHidden ? 'text' : 'password');

    $(this).find('#eyeIcon').attr('src',
        isHidden ? "/images/toggle_password.png" 
        : "/images/toggle_password_off.png"
    )


});
</script>

<?php
include '../_footer.php';



?>
