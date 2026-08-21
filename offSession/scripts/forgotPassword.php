<?php
$email = !empty($_POST['email']) ? trim($_POST['email']) : '';

function redirectToForgotPassword($base_url) {
    header('Location: '.$base_url.'/forgot-password');
    exit;
}

function sendResetCode($email, $db, $validator) {
    global $base_url;

    $validator->validateEmail($email);
    $errors = $validator->getErrorMessages();

    if (!empty($errors)) {
        $_SESSION['message_account'] = reset($errors);
        $_SESSION['good_bad_message'] = 'bad';
        redirectToForgotPassword($base_url);
    }

    $query = $db->prepare('SELECT id, email, first_name, last_name, active FROM flight_schools WHERE email = ? LIMIT 1');
    $query->execute(array($email));
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if (!$user || (int)$user['active'] !== 1) {
        $_SESSION['message_account'] = 'No active account was found for this email address';
        $_SESSION['good_bad_message'] = 'bad';
        unset($_SESSION['forgot_password_step']);
        unset($_SESSION['forgot_password_email']);
        redirectToForgotPassword($base_url);
    }

    $resetCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $hashedResetCode = md5($resetCode);
    $expiresAt = time() + 900;

    $update = $db->prepare('UPDATE flight_schools SET password_reset_code = ?, password_reset_expires = ? WHERE id = ?');
    $updateSuccessful = $update->execute(array($hashedResetCode, $expiresAt, $user['id']));

    if (!$updateSuccessful) {
        $_SESSION['message_account'] = 'Something went wrong while storing the reset code';
        $_SESSION['good_bad_message'] = 'bad';
        unset($_SESSION['forgot_password_step']);
        unset($_SESSION['forgot_password_email']);
        redirectToForgotPassword($base_url);
    }

    $mail = new PHPMailer;
    $mail->SetFrom('info@atc-comm.com', 'Info');
    $mail->AddAddress($user['email'], trim($user['first_name'].' '.$user['last_name']));
    $mail->IsHTML(true);
    $mail->Subject = 'ATC-COMM password reset code';
    $mail->Body = '<div style="background:white;border:1px solid #ededed;border-radius:5px;width:94%;padding:2%;margin-bottom:20px;"><h1>Password reset</h1><p>Dear '.$user['first_name'].' '.$user['last_name'].'</p><p>Use the code below to reset your password:</p><p style="font-size:32px;font-weight:bold;letter-spacing:6px;">'.$resetCode.'</p><p>This code is valid for 15 minutes.</p><p>Met vriendelijke groet,<br />Richard Meinders<br />ATC-Communication</p></div>';
    $mail->AltBody = 'Use this code to reset your password: '.$resetCode.'. This code is valid for 15 minutes.';

    if (!$mail->Send()) {
        error_log('Password reset mail could not be sent: ' . $mail->ErrorInfo);
        $_SESSION['message_account'] = 'The reset email could not be sent in this environment';
        $_SESSION['good_bad_message'] = 'bad';
        unset($_SESSION['forgot_password_step']);
        unset($_SESSION['forgot_password_email']);
        redirectToForgotPassword($base_url);
    }

    $_SESSION['forgot_password_step'] = 'verify';
    $_SESSION['forgot_password_email'] = $email;
    $_SESSION['message_account'] = 'A verification code has been sent to your email address';
    $_SESSION['good_bad_message'] = 'good';
    redirectToForgotPassword($base_url);
}

function resetPassword($email, $resetCode, $password, $password2, $db, $validator) {
    global $base_url;

    $validator->validateEmail($email);
    $validator->validatePassword($password, $password2);
    $errors = $validator->getErrorMessages();

    if (empty($resetCode)) {
        $errors['reset_code'] = 'Verification code may not be empty';
    }

    if (!empty($errors)) {
        $_SESSION['message_account'] = reset($errors);
        $_SESSION['good_bad_message'] = 'bad';
        $_SESSION['forgot_password_step'] = 'verify';
        $_SESSION['forgot_password_email'] = $email;
        redirectToForgotPassword($base_url);
    }

    $query = $db->prepare('SELECT id, password_reset_code, password_reset_expires FROM flight_schools WHERE email = ? AND active = 1 LIMIT 1');
    $query->execute(array($email));
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if (!$user || empty($user['password_reset_code']) || empty($user['password_reset_expires'])) {
        $_SESSION['message_account'] = 'The verification code is invalid or no longer available';
        $_SESSION['good_bad_message'] = 'bad';
        $_SESSION['forgot_password_step'] = 'verify';
        $_SESSION['forgot_password_email'] = $email;
        redirectToForgotPassword($base_url);
    }

    if ((int) $user['password_reset_expires'] < time()) {
        $_SESSION['message_account'] = 'The verification code has expired. Please request a new code';
        $_SESSION['good_bad_message'] = 'bad';
        $_SESSION['forgot_password_step'] = 'verify';
        $_SESSION['forgot_password_email'] = $email;
        redirectToForgotPassword($base_url);
    }

    if ($user['password_reset_code'] !== md5(trim($resetCode))) {
        $_SESSION['message_account'] = 'The verification code is invalid';
        $_SESSION['good_bad_message'] = 'bad';
        $_SESSION['forgot_password_step'] = 'verify';
        $_SESSION['forgot_password_email'] = $email;
        redirectToForgotPassword($base_url);
    }

    $update = $db->prepare('UPDATE flight_schools SET password = ?, password_reset_code = NULL, password_reset_expires = NULL WHERE id = ?');
    $updateSuccessful = $update->execute(array(md5($password), $user['id']));

    if (!$updateSuccessful) {
        $_SESSION['message_account'] = 'Something went wrong while saving the new password';
        $_SESSION['good_bad_message'] = 'bad';
        $_SESSION['forgot_password_step'] = 'verify';
        $_SESSION['forgot_password_email'] = $email;
        redirectToForgotPassword($base_url);
    }

    unset($_SESSION['forgot_password_step']);
    unset($_SESSION['forgot_password_email']);
    $_SESSION['message_account'] = 'Your password has been updated. You can now log in';
    $_SESSION['good_bad_message'] = 'good';
    header('Location: '.$base_url);
    exit;
}

$validator = new FormValidator($connect);

if (isset($_POST['send_reset_code'])) {
    sendResetCode($email, $connect, $validator);
}

if (isset($_POST['reset_password'])) {
    $resetCode = !empty($_POST['reset_code']) ? trim($_POST['reset_code']) : '';
    $password = !empty($_POST['password']) ? $_POST['password'] : '';
    $password2 = !empty($_POST['password2']) ? $_POST['password2'] : '';
    resetPassword($email, $resetCode, $password, $password2, $connect, $validator);
}
?>
