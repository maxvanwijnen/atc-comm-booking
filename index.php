<?php
require_once('conf/defaults.php');
$session = 'on';

//print_r($_SESSION);

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_GET['page'])) {
	$_GET['page'] = '';
}
$_SESSION['inSession'] = (!empty($_SESSION['inSession'])) ? $_SESSION['inSession'] : '';
$_SESSION['message_account'] = (!empty($_SESSION['message_account'])) ? $_SESSION['message_account'] : '';
$_SESSION['good_bad_message'] = (!empty($_SESSION['good_bad_message'])) ? $_SESSION['good_bad_message'] : '';


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>ATC-COMM | Book your RT Exam</title>
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,700|Rubik:400,700&display=swap" rel="stylesheet">
	<link rel = "stylesheet" type = "text/css" href = "<?=$base_url?>/css/reset.css" />
	<link rel = "stylesheet" type = "text/css" href = "<?=$base_url?>/css/login.css" />
	<link rel = "stylesheet" type = "text/css" href = "<?=$base_url?>/css/main.css" />
	<link rel = "stylesheet" type = "text/css" href = "<?=$base_url?>/css/register.css" />
    <link rel = "stylesheet" type = "text/css" href = "<?=$base_url?>/css/portal.css" />
    <link rel = "stylesheet" type = "text/css" href = "<?=$base_url?>/css/account-settings.css" />
    

</head>
<body>

<?php
if (!empty($_SESSION['message_account'])) {
    echo '<div class="statusMessageBox '.$_SESSION['good_bad_message'].'">'.$_SESSION['message_account'].'</div>';
    unset($_SESSION['message_account']);
    unset($_SESSION['good_bad_message']);
}
if ($_SESSION['inSession'] == true) {
    $flightschool = new Flightschool($connect);
    $flightschool->setFlightSchoolId($_SESSION['userId']);
    $flightschool->setPropertiesFromDB();

	switch ($_GET['page']) {
    case '':
        include ('inSession/main.php');
        break;
    case 'book':
        include('inSession/main.php');
        break;
    case 'confirm':
        include('inSession/main.php');
        break;
    case 'bookings':
        include('inSession/main.php');
        break;
    case 'account':
        include('inSession/main.php');
        break;
    case 'logout':
        include('inSession/logout.php');
        break;
	}
    

}
else {
    switch ($_GET['page']) {
    case '':
        include ('offSession/loginForm.php');
        break;
    case 'login':
        include('offSession/login.php');
        break;
    case 'forgot-password':
        include('offSession/forgotPassword.php');
        break;
    case 'register':
            include('offSession/registerForm.php');
        break;
    case 'successful':
        include('offSession/successful.php');
        break;
    case 'activate':
        include('offSession/activate.php');
        break;
   
    }

	
}
?>
</body>
</html>