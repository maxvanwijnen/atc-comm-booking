<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once('../../classes/flightschool.class.php');
//require_once('../../conf/defaults.php');
require_once('../../conf/db_connect.php');


print_r($_POST);

echo 'asdad<br><br><br><br><br>';



$flightschool = new Flightschool($connect);
$flightschool->setFlightSchoolId($_POST['id']);
$flightschool->setName($_POST['name']);
$flightschool->setPhone($_POST['phone']);
$flightschool->setCountry($_POST['country']);
$flightschool->setCity($_POST['city']);
$flightschool->setAddress($_POST['address']);
$flightschool->setEmail($_POST['email']);
$flightschool->setFirstName($_POST['firstname']);
$flightschool->setLastName($_POST['lastname']);
$flightschool->setActive(1);

$flightschool->save();

$_SESSION['save_success'] = true;

//print_r($_SESSION);
header('Location:'.$base_url.'/account');





 ?>