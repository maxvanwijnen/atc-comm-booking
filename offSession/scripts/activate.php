<?php
$flightschool = new Flightschool($connect);
$flightschool->setFlightSchoolId($_GET['sub']);
$flightschool->setPropertiesFromDB();
if($flightschool->activate($_GET['cat'])){
	header('Location:'.$base_url);
}
else {
	header('Location:'.$base_url);
}


?>