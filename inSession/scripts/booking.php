<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function getFlightRulesFromExamType($examType) {
	if (stripos($examType, 'IFR') !== false) {
		return 'IFR';
	}

	if (stripos($examType, 'VFR') !== false) {
		return 'VFR';
	}

	return null;
}


$isStudentAccount = ($flightschool->getAccountType() === 'student');


//print("<pre>".print_r($_POST,true)."</pre>");

$requestedStartTime = $_POST['startTime'];
$requestedEndTime = $_POST['endTime'];

$candidates = array();

// if eventype is reservation, only 1 appointment has to be inserted into the database
//  there is no need to deleted anyting as the appointment will be inserted next to the existing reservation
if ($_COOKIE['eventType'] == 'reservation') {
	
	// Get the existing event at this timeslot to inherit flight_rules_lock
	$query = "SELECT flight_rules_lock FROM events 
	          WHERE start_event = ? 
	          AND (type='available' OR type='reservation')
	          LIMIT 1";
	$existingEvent = $connect->prepare($query);
	$existingEvent->execute(array(date('Y-m-d H:i', $requestedStartTime)));
	$eventData = $existingEvent->fetch(PDO::FETCH_ASSOC);
	$flightRulesLock = $eventData['flight_rules_lock'] ?? null;

	$newReservation = new Event($connect);
	$newReservation->setTitle($flightschool->getName());
	$newReservation->setCustomerId($_SESSION['userId']);
	$newReservation->setStartEvent(date('Y-m-d H:i', $requestedStartTime));
	$newReservation->setEndEvent(date('Y-m-d H:i', $requestedEndTime));
	$newReservation->setType('reservation');
	$newReservation->setFlightRules(getFlightRulesFromExamType($_POST['examType'][1] ?? ''));
	$newReservation->setFlightRulesLock($flightRulesLock);
	$eventId = $newReservation->insert();

	$candidate = new Candidate($connect);
	$candidate->setFirstName($_POST['first_name'][1]);
	$candidate->setLastName($_POST['last_name'][1]);

	$candidate->setDob($_POST['dob'][1]);
	if (!empty($_POST['address'][1])) {
		$candidate->setAddress($_POST['address'][1]);
	}
	if (!empty($_POST['city'][1])) {
		$candidate->setCity($_POST['city'][1]);
	}
	if (!empty($_POST['countryLicReg'][1])) {
		$candidate->setCountryLicReg($_POST['countryLicReg'][1]);
	}
	$candidate->setFlightSchoolId($flightschool->getFlightSchoolId());
	$candidate->setEventId($eventId);
	if ($isStudentAccount && !empty($_POST['customerId'][1])) {
		$candidate->setId($_POST['customerId'][1]);
		$candidate->save();

		$flightschool->setAddress($_POST['address'][1]);
		$flightschool->setCountry($_POST['country'][1]);
		if (!empty($_POST['city'][1])) {
			$flightschool->setCity($_POST['city'][1]);
		}
		$flightschool->save();
	}
	else {
		$candidate->insertToDB();
	}
	$candidate->setStartTime($_POST['startTimeForCandidate'][1]);
	$candidate->setExamType($_POST['examType'][1]);

	$candidates[] = $candidate;


}
elseif ($_COOKIE['eventType'] == 'available') {


	// create object from existing availabilityBlock
	$availabilityEvent = new Event($connect);
	$availabilityEvent->setFromDBById($_POST['timeBlock']);




	//******************//
	
	//$availabilityTimes[1]['starttime'] = $availabilityEvent->getStartEvent('timestamp');
	//$availabilityTimes[1]['endtime'] = $availabilityEvent->getEndEvent('timestamp');

	

	// loop through all candidates
	/*for ($i=1; $i <= count($_POST['name']); $i++) { 
		echo $_POST['name'][$i].'<br>';

		$reservationTimes[$i]['starttime'] = $_POST['startTimeForCandidate'][$i];
		$reservationTimes[$i]['endtime'] = $_POST['startTimeForCandidate'][$i]+1800;
		

	}*/


	//print("<pre>".print_r($availabilityTimes,true)."</pre>");
	//print("<pre>".print_r($reservationTimes,true)."</pre>");



	//*******************//

	$lowestStartTime = min($_POST['startTimeForCandidate']);
	$highestEndTime = max($_POST['startTimeForCandidate'])+1800;
	// check if entire timeframe is booked, in that case remove the original availability
	if ($lowestStartTime == $availabilityEvent->getStartEvent('timestamp') & $highestEndTime == $availabilityEvent->getEndEvent('timestamp')) {
		//$availabilityEvent->setTitle($flightschool->getName());
		//$availabilityEvent->setCustomerId($_SESSION['userId']);
		//$availabilityEvent->setType('reservation');
		//$availabilityEvent->save();
		$availabilityEvent->remove();
		
	}
	/*otherwise create new availability blocks*/
	else {

		/*Create new availabilityblock before new event*/
		if ($lowestStartTime > $availabilityEvent->getStartEvent('timestamp')) {
			$beforeEvent = new Event($connect);
			$beforeEvent->setTitle('Beschikbaar');
			$beforeEvent->setCustomerId(0);
			$beforeEvent->setType('available');
			$beforeEvent->setFlightRules($availabilityEvent->getFlightRules());
			$beforeEvent->setFlightRulesLock($availabilityEvent->getFlightRules());
			$beforeEvent->setStartEvent($availabilityEvent->getStartEvent());
			$beforeEvent->setEndEvent(date('Y-m-d H:i', $lowestStartTime));
			$beforeEvent->insert();

		}
		/*Create new availabilityblock after new event*/
		if ($highestEndTime < $availabilityEvent->getEndEvent('timestamp')) {
			$afterEvent = new Event($connect);
			$afterEvent->setTitle('Beschikbaar');
			$afterEvent->setCustomerId(0);
			$afterEvent->setType('available');
			$afterEvent->setFlightRules($availabilityEvent->getFlightRules());
			$afterEvent->setFlightRulesLock($availabilityEvent->getFlightRules());
			$afterEvent->setStartEvent(date('Y-m-d H:i', $highestEndTime));
			$afterEvent->setEndEvent($availabilityEvent->getEndEvent());
			$afterEvent->insert();
		}
		$availabilityEvent->remove();

	}


	// loop through all candidates and insert the reservations

	for ($i=1; $i <= count($_POST['first_name']); $i++) { 
		

		//$reservationTimes[$i]['starttime'] = $_POST['startTimeForCandidate'][$i];
		//$reservationTimes[$i]['endtime'] = $_POST['startTimeForCandidate'][$i]+1800;


		if (!empty($_POST['first_name'][$i]) && !empty($_POST['last_name'][$i])) {
			$newReservation = new Event($connect);
			$newReservation->setTitle($flightschool->getName());
			$newReservation->setCustomerId($_SESSION['userId']);
			$newReservation->setStartEvent(date('Y-m-d H:i', $_POST['startTimeForCandidate'][$i]));
			$newReservation->setEndEvent(date('Y-m-d H:i', $_POST['startTimeForCandidate'][$i]+1800));
			$newReservation->setType('reservation');
			$newReservation->setFlightRules(getFlightRulesFromExamType($_POST['examType'][$i] ?? ''));
			$newReservation->setFlightRulesLock($availabilityEvent->getFlightRules());
			$eventId = $newReservation->insert();


			$candidate = new Candidate($connect);
			$candidate->setFirstName($_POST['first_name'][$i]);
			$candidate->setLastName($_POST['last_name'][$i]);
			$candidate->setDob($_POST['dob'][$i]);
			if (!empty($_POST['address'][$i])) {
				$candidate->setAddress($_POST['address'][$i]);
			}
			if (!empty($_POST['city'][$i])) {
				$candidate->setCity($_POST['city'][$i]);
			}
			if (!empty($_POST['countryLicReg'][$i])) {
				$candidate->setCountryLicReg($_POST['countryLicReg'][$i]);
			}
			$candidate->setFlightSchoolId($flightschool->getFlightSchoolId());
			$candidate->setEventId($eventId);
			if ($isStudentAccount && !empty($_POST['customerId'][$i])) {
				$candidate->setId($_POST['customerId'][$i]);
				$candidate->save();

				$flightschool->setAddress($_POST['address'][$i]);
				$flightschool->setCountry($_POST['country'][$i]);
				if (!empty($_POST['city'][$i])) {
					$flightschool->setCity($_POST['city'][$i]);
				}
				$flightschool->save();
			}
			else {
				$candidate->insertToDB();
			}
			$candidate->setStartTime($_POST['startTimeForCandidate'][$i]);
			$candidate->setExamType($_POST['examType'][$i]);

			$candidates[$i] = $candidate;

		}	


		
		

	}





}

include('inSession/scripts/sendBookingConfirmation.php');

header('Location:'.$base_url.'/confirm');




?>