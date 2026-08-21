<?php
if (isset($_GET['restart'])) {
    unset($_SESSION['forgot_password_step']);
    unset($_SESSION['forgot_password_email']);
    header('Location: '.$base_url.'/forgot-password');
    exit;
}

if (isset($_POST['send_reset_code']) || isset($_POST['reset_password'])) {
    require('offSession/scripts/forgotPassword.php');
}

$forgotPasswordStep = !empty($_SESSION['forgot_password_step']) ? $_SESSION['forgot_password_step'] : 'request';
$forgotPasswordEmail = !empty($_SESSION['forgot_password_email']) ? $_SESSION['forgot_password_email'] : '';

if ($forgotPasswordStep === 'verify' && empty($forgotPasswordEmail)) {
    $forgotPasswordStep = 'request';
}

$formEmail = !empty($_POST['email']) ? $_POST['email'] : $forgotPasswordEmail;
$formResetCode = !empty($_POST['reset_code']) ? $_POST['reset_code'] : '';
?>

<div class="loginWrapper">
    <div class="loginFormWrapper">
        <form action="<?=$base_url?>/forgot-password" method="POST">
            <h2>Forgot password</h2>
            <?php if ($forgotPasswordStep === 'verify') { ?>
                <div class="helperText">Enter the code sent to <strong><?=htmlspecialchars($forgotPasswordEmail)?></strong> and choose a new password.</div>
                <input type="hidden" name="email" value="<?=htmlspecialchars($forgotPasswordEmail)?>">
                <label>Verification code</label>
                <input type="text" name="reset_code" placeholder="Enter the 6-digit code" value="<?=htmlspecialchars($formResetCode)?>" required>
                <label>New password</label>
                <input type="password" name="password" placeholder="New password" required>
                <div class="password-requirements" id="forgotPasswordRequirements"></div>
                <label>Confirm new password</label>
                <input type="password" name="password2" placeholder="Type the new password again" required>
                <div class="password-match" id="forgotPasswordMatch"></div>
                <input type="submit" value="RESET PASSWORD" name="reset_password">
                <div class="secondaryActionText"><a href="<?=$base_url?>/forgot-password?restart=1">Send a new code</a></div>
            <?php } else { ?>
                <div class="helperText">Enter your email address. If it belongs to an active account, we will send you a verification code.</div>
                <label>Email</label>
                <input type="email" name="email" placeholder="me@example.com" value="<?=htmlspecialchars($formEmail)?>" required>
                <input type="submit" value="SEND CODE" name="send_reset_code">
            <?php } ?>
            <div class="backToLoginText"><a href="<?=$base_url?>">Back to login</a></div>
        </form>
        <div class="image">
        </div>
    </div>
</div>

<script>
	(function () {
		const form = document.querySelector('form[action="<?=$base_url?>/forgot-password"]');
		if (!form) return;

		const passwordInput = form.querySelector('input[name="password"]');
		const password2Input = form.querySelector('input[name="password2"]');
		const requirements = document.getElementById('forgotPasswordRequirements');
		const match = document.getElementById('forgotPasswordMatch');

		if (!passwordInput || !password2Input || !requirements || !match) {
			return;
		}

		function validatePasswordValue(password) {
			return {
				length: password.length >= 8,
				hasSpecial: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
			};
		}

		function renderValidation() {
			const passwordValue = passwordInput.value;
			const password2Value = password2Input.value;
			const validation = validatePasswordValue(passwordValue);
			const passwordsMatch = passwordValue !== '' && password2Value !== '' && passwordValue === password2Value;

			if (passwordValue) {
				requirements.innerHTML = `
					<div class="requirement ${validation.length ? 'valid' : 'invalid'}">${validation.length ? '✓' : '◦'} Minimum 8 characters</div>
					<div class="requirement ${validation.hasSpecial ? 'valid' : 'invalid'}">${validation.hasSpecial ? '✓' : '◦'} Minimum 1 special character (! @ $ ? etc.)</div>
				`;
			} else {
				requirements.innerHTML = '';
			}

			if (password2Value) {
				match.className = `password-match ${passwordsMatch ? 'valid' : 'invalid'}`;
				match.textContent = passwordsMatch ? '✓ Passwords match' : '◦ Passwords do not match';
			} else {
				match.className = 'password-match';
				match.textContent = '';
			}
		}

		passwordInput.addEventListener('input', renderValidation);
		password2Input.addEventListener('input', renderValidation);
		form.addEventListener('submit', function (e) {
			const validation = validatePasswordValue(passwordInput.value);
			if (!validation.length) {
				e.preventDefault();
				passwordInput.focus();
				return;
			}

			if (!validation.hasSpecial) {
				e.preventDefault();
				passwordInput.focus();
				return;
			}

			if (passwordInput.value !== password2Input.value) {
				e.preventDefault();
				password2Input.focus();
			}
		});
		renderValidation();
	})();
</script>
