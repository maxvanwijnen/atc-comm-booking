<?php
$base_url = 'http://192.168.68.133:8080';
session_start();

require_once('conf/db_connect.php');
require_once('modules/PHPMailer/class.phpmailer.php');
require_once('classes/formvalidator.class.php');
require_once('classes/flightschool.class.php');
require_once('classes/event.class.php');
require_once('classes/candidate.class.php');

?>