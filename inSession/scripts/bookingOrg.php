<?php


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

//require ('../conf/defaults.php');
//require ('../conf/db_connect.php');
//require ('../classes/event.class.php');


$requestedStartTime = $_POST['startTime'];
$requestedEndTime = $_POST['endTime'];

$candidates = array();

for ($i=1; $i <= $_POST['amountOfExams']; $i++) { 
	//if (empty($_POST['name_'.$i])) {
	//	break;
	//}
	$candidate = new Candidate($connect);
	$candidate->setName($_POST['name_'.$i]);
	$candidate->setDob($_POST['year_'.$i].'-'.$_POST['month_'.$i].'-'.$_POST['day_'.$i]);
	$candidate->setFlightSchoolId($flightschool->getFlightSchoolId());
	$candidate->insertToDB();

	$candidates[$i] = $candidate;

	if ($_POST['amountOfExams'] == 1) {
		if (!empty($_POST['name_extra'])) {
			$candidate = new Candidate($connect);
			$candidate->setName($_POST['name_extra']);
			$candidate->setDob($_POST['year_extra'].'-'.$_POST['month_extra'].'-'.$_POST['day_extra']);
			$candidate->setFlightSchoolId($flightschool->getFlightSchoolId());
			$candidate->insertToDB();

			$candidates[2] = $candidate;
		}
	}
	
}





$availabilityEvent = new Event($connect);
$availabilityEvent->setFromDBById($_POST['timeBlock']);

/*check if entire timeframe is booked, in that case update original booking*/
if ($requestedStartTime == $availabilityEvent->getStartEvent('timestamp') & $requestedEndTime == $availabilityEvent->getEndEvent('timestamp')) {
	$availabilityEvent->setTitle($flightschool->getName());
	$availabilityEvent->setCustomerId($_SESSION['userId']);
	$availabilityEvent->setType('reservation');
	$availabilityEvent->save();
}
/*otherwise create new availability blocks*/
else {

	/*Create new availabilityblock before new event*/
	if ($requestedStartTime > $availabilityEvent->getStartEvent('timestamp')) {
		$beforeEvent = new Event($connect);
		$beforeEvent->setTitle('Beschikbaar');
		$beforeEvent->setCustomerId(0);
		$beforeEvent->setType('available');
		$beforeEvent->setStartEvent($availabilityEvent->getStartEvent());
		$beforeEvent->setEndEvent(date('Y-m-d H:i', $requestedStartTime));
		$beforeEvent->insert();
	}
	/*Create new availabilityblock after new event*/
	if ($requestedEndTime < $availabilityEvent->getEndEvent('timestamp')) {
		$afterEvent = new Event($connect);
		$afterEvent->setTitle('Beschikbaar');
		$afterEvent->setCustomerId(0);
		$afterEvent->setType('available');
		$afterEvent->setStartEvent(date('Y-m-d H:i', $requestedEndTime));
		$afterEvent->setEndEvent($availabilityEvent->getEndEvent());
		$afterEvent->insert();
	}


	$availabilityEvent->setTitle($flightschool->getName());
	$availabilityEvent->setCustomerId($_SESSION['userId']);
	$availabilityEvent->setStartEvent(date('Y-m-d H:i', $requestedStartTime));
	$availabilityEvent->setEndEvent(date('Y-m-d H:i', $requestedEndTime));
	$availabilityEvent->setType('reservation');
	$availabilityEvent->save();

}


$_SESSION['last_booked']['start_time_timestamp'] = $requestedStartTime;
$_SESSION['last_booked']['end_time_timestamp'] = $requestedEndTime;

$_SESSION['last_booked']['start_time'] = date('Y-m-d H:i', $requestedStartTime);
$_SESSION['last_booked']['end_time'] = date('Y-m-d H:i', $requestedEndTime);


$bookedTimeSeconds = $requestedEndTime - $requestedStartTime;

$_SESSION['last_booked']['amount_exams'] = $bookedTimeSeconds/1800;

include('inSession/scripts/sendBookingConfirmation.php');

header('Location:'.$base_url.'/confirm');

?>
