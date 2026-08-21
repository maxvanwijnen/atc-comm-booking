<?php

error_reporting(1); // Turn off all error reporting

#$connect = new PDO('mysql:host=localhost;dbname=mwwebdev_atc', 'mwwebdev', 'h0YcRTb1rSf7');
$connect = new PDO(
    'mysql:host=localhost;dbname=mwwebdev_atc;charset=utf8mb4',
    'mwwebdev',
    'h0YcRTb1rSf7',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false
    ]
);
$connect->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
// Set SQL mode to match production environment
$connect->exec("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");

$data = array();

$query = "SELECT * FROM events WHERE type='available' ORDER BY id";
$statement = $connect->prepare($query);
$statement->execute();
$result = $statement->fetchAll();

$query = "SELECT start_event,end_event, count(*)
			 FROM events 
			 WHERE type='available' 
    		OR type='reservation' 
			GROUP BY start_event HAVING 
    COUNT(*) < 2
			AND start_event > NOW()
			 ORDER BY id";


//$query = "SELECT start_event,end_event FROM events WHERE type='reservation' AND start_event like '%2021-07-24%' AND start_event != (select start_event from events where )ORDER BY id";
$statement = $connect->prepare($query);
$statement->execute();
//$reservation_timeslots = $statement->fetchAll(PDO::FETCH_ASSOC);
$reservation_timeslots = $statement->fetchAll();
//print_r($result);
//echo '<br>--------------<br>';
//print_r($reservation_timeslots);

$result = $reservation_timeslots;


$availableYears = array();

foreach($result as $row)
{
 $data[] = array(
  'id'   => $row["id"],
  'title'   => $row["title"],
  'start'   => $row["start_event"],
  'end'   => $row["end_event"]
 );

// $datetime is something like: 2014-01-31 13:05:59
$time = strtotime($row["start_event"]);
$year = date("Y", $time);

if (!in_array($year, $availableYears)) {
	$availableYears[] = $year;
}



// $myFormatForView is something like: 01/31/14 1:05 PM

 
}


$yearOptions = '';
foreach ($availableYears as $key => $value) {
	$yearOptions .= '<option id="'.$row['id'].'" value="'.$value.'">'.$value.'</option>';
}

?>
<?php
// Using centralized $base_url from conf/defaults.php

$accountType = $flightschool->getAccountType();
$isStudentAccount = ($accountType === 'student');
$studentCandidate = array(
	'customerId' => '',
	'first_name' => '',
	'last_name' => '',
	'dob' => '',
	'address' => $flightschool->getAddress(),
	'city' => $flightschool->getCity(),
	'country' => $flightschool->getCountry(),
	'countryLicReg' => ''
);

if ($isStudentAccount) {
	$studentCandidateQuery = $connect->prepare('SELECT id, first_name, last_name, dob, address, city, country_lic_reg FROM flight_school_customers WHERE flight_school_id = ? ORDER BY id ASC LIMIT 1');
	$studentCandidateQuery->execute(array($flightschool->getFlightSchoolId()));
	$studentCandidateFromDb = $studentCandidateQuery->fetch(PDO::FETCH_ASSOC);

	if ($studentCandidateFromDb) {
		$studentCandidate['customerId'] = $studentCandidateFromDb['id'];
		$studentCandidate['first_name'] = $studentCandidateFromDb['first_name'];
		$studentCandidate['last_name'] = $studentCandidateFromDb['last_name'];
		if (!empty($studentCandidateFromDb['dob'])) {
			$studentCandidate['dob'] = date('Y-m-d', strtotime($studentCandidateFromDb['dob']));
		}
		if (!empty($studentCandidateFromDb['address'])) {
			$studentCandidate['address'] = $studentCandidateFromDb['address'];
		}
		if (!empty($studentCandidateFromDb['city'])) {
			$studentCandidate['city'] = $studentCandidateFromDb['city'];
		}
		if (!empty($studentCandidateFromDb['country_lic_reg'])) {
			$studentCandidate['countryLicReg'] = $studentCandidateFromDb['country_lic_reg'];
		}
	}
}

$errorLabels = array();
//after book button press, validate candidate form
if (!empty($_POST['book']) AND $_GET['page'] == 'book') {

	// check the filled candidate forms except for the last  one.
	// because that one is optional
	// therefore -1
	if ($isStudentAccount) {
		$canditesFormsToCheck = 1;
	}
	else {
		$canditesFormsToCheck = $_POST['amountOfExams'] - 1;
	}

	//loop through the candidate forms
	for ($i=1; $i <= $canditesFormsToCheck; $i++) { 
		//echo 'lala';
		if (empty($_POST['first_name'][$i])) {
			$errorLabels['first_name'][$i] = 'First name may not be empty';
		}
		if (empty($_POST['last_name'][$i])) {
			$errorLabels['last_name'][$i] = 'Last name may not be empty';
		}
		if (empty($_POST['dob'][$i])) {
			$errorLabels['dob'][$i] = 'Date of birth may not be empty';
		}
		if ($isStudentAccount && empty($_POST['countryLicReg'][$i])) {
			$errorLabels['countryLicReg'][$i] = 'Country of license registration may not be empty';
		}
		if ($isStudentAccount && empty($_POST['country'][$i])) {
			$errorLabels['country'][$i] = 'Country may not be empty';
		}
		if ($isStudentAccount && empty($_POST['address'][$i])) {
			$errorLabels['address'][$i] = 'Address may not be empty';
		}
		if ($isStudentAccount && empty($_POST['city'][$i])) {
			$errorLabels['city'][$i] = 'City may not be empty';
		}
		
	}
}

if (!empty($_POST['book']) AND $_GET['sub'] != 1 AND empty($errorLabels)) {
	include('inSession/scripts/booking.php');
}




?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>ATC-COMM | Book your RT Exam</title>
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,700|Rubik:400,700&display=swap" rel="stylesheet">
	<link rel = "stylesheet" type = "text/css" href = "css/reset.css" />
	<link rel = "stylesheet" type = "text/css" href = "css/login.css" />
	<link rel = "stylesheet" type = "text/css" href = "css/main.css" />
	<link rel = "stylesheet" type = "text/css" href = "css/form.css" />
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<meta name='viewport'
      content='width=device-width, initial-scale=1.0, maximum-scale=1.0' />
	<script>
	$(document).ready(function(){
	    var isStudentAccount = <?= $isStudentAccount ? 'true' : 'false' ?>;

	    function isBookingSelectionComplete() {
	        var hasFlightRules = $('#flightRulesFilter').val() !== '';
	        var hasYear = $('#year').val() !== '';
	        var hasMonth = $('#month').val() !== '';
	        var hasDay = $('#day').val() !== '';
	        var hasStartTime = $('#startTime').val() !== '';
	        var hasEndTime = isStudentAccount ? $('#studentEndTime').val() !== '' : $('#exams').val() !== '';

	        return hasFlightRules && hasYear && hasMonth && hasDay && hasStartTime && hasEndTime;
	    }

	    function updateNextButtonState() {
	        $('#bookingNextButton').prop('disabled', !isBookingSelectionComplete());
	    }

	    function formatEndTimeFromStartLabel(startLabel) {
	        if (!startLabel || startLabel.indexOf(':') === -1) {
	            return 'Select start time first';
	        }

	        var timeParts = startLabel.split(':');
	        var hours = parseInt(timeParts[0], 10);
	        var minutes = parseInt(timeParts[1], 10);
	        var totalMinutes = (hours * 60) + minutes + 30;

	        hours = Math.floor(totalMinutes / 60) % 24;
	        minutes = totalMinutes % 60;

	        return String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0');
	    }

	    function resetEndTimeField() {
	        if (isStudentAccount) {
	            $('#studentEndTime').val('');
	            $('#studentEndTimeDisplay').text('Select start time first');
	        } else {
	            $('#exams').html('<option value="">Select day first</option>');
	        }
	    }

	    function resetBookingFields(yearOptionsHtml) {
	        $('#year').html(yearOptionsHtml || '<option value="">Select flight rules first</option>');
	        $('#month').html('<option value="">Select year first</option>');
	        $('#day').html('<option value="">Select month first</option>');
	        $('#startTime').html('<option value="">Select day first</option>');
	        resetEndTimeField();
	    }

	    $('#flightRulesFilter').on('change', function(){
	        var flightRules = $(this).val();
	        resetBookingFields();
	        updateNextButtonState();
	        if(flightRules){
	            $.ajax({
	                type:'POST',
	                url:'<?=$base_url?>/inSession/ajaxData.php',
	                data:'step=0&flight_rules='+flightRules,
	                success:function(html){
	                    $('#year').html(html);
	                    updateNextButtonState();
	                }
	            });
	        }
	    });

	    if ($('#flightRulesFilter').val()) {
	        $('#flightRulesFilter').trigger('change');
	    }

	    $('#year').on('change', function(){
	        var yearId = $(this).val();
	        var flightRules = $('#flightRulesFilter').val();
	        if(yearId && flightRules){
	            $.ajax({
	                type:'POST',
	                url:'<?=$base_url?>/inSession/ajaxData.php',
	                data:'step=1&year_id='+yearId+'&flight_rules='+flightRules,
	                success:function(html){
	                    $('#month').html(html);
	                    $('#day').html('<option value="">Select month first</option>'); 
	                    $('#startTime').html('<option value="">Select day first</option>');
	                    resetEndTimeField();
	                    updateNextButtonState();
	                }
	            }); 
	        }else{
	            $('#month').html('<option value="">Select year first</option>');
	            $('#day').html('<option value="">Select month first</option>'); 
	            $('#startTime').html('<option value="">Select day first</option>');
	            resetEndTimeField();
	            updateNextButtonState();
	        }
	    });
	    
	    $('#month').on('change', function(){
	        var monthId = $(this).val();
	        var yearId = $('#year').val();
	        var flightRules = $('#flightRulesFilter').val();
	        //console.log(yearId);
	        if(monthId && flightRules){
	            $.ajax({
	                type:'POST',
	                url:'<?=$base_url?>/inSession/ajaxData.php',
	                data:'step=2&month_id='+monthId+'&year_id='+yearId+'&flight_rules='+flightRules,
	                success:function(html){
	                    $('#day').html(html);
	                    $('#startTime').html('<option value="">Select day first</option>');
	                    resetEndTimeField();
	                    updateNextButtonState();
	                }
	            }); 
	        }else{
	            $('#day').html('<option value="">Select month first</option>'); 
	            $('#startTime').html('<option value="">Select day first</option>');
	            resetEndTimeField();
	            updateNextButtonState();
	        }
	    });
	    $('#day').on('change', function(){
	        var eventId = $(this).val();
	        //var yearId = $('#year').val();
	        //console.log(yearId);
	        if(eventId){
	            $.ajax({
	                type:'POST',
	                url:'<?=$base_url?>/inSession/ajaxData.php',
	                data:'step=3&event_id='+eventId,
	                success:function(html){
	                    $('#startTime').html(html);
	                    resetEndTimeField();
	                    updateNextButtonState();
	                }
	            }); 
	        }else{
	            $('#startTime').html('<option value="">Select day first</option>'); 
	            resetEndTimeField();
	            updateNextButtonState();
	        }
	    });
	    $('#startTime').on('change', function(){
	        var startTimeId = $(this).val();
	        var eventId = $('#day').val();
	        //console.log(yearId);
	        if(startTimeId){
	            if (isStudentAccount) {
	                var endTime = parseInt(startTimeId, 10) + 1800;
	                var startTimeLabel = $('#startTime option:selected').text();
	                $('#studentEndTime').val(endTime);
	                $('#studentEndTimeDisplay').text(formatEndTimeFromStartLabel(startTimeLabel));
	                updateNextButtonState();
	            } else {
	                $.ajax({
	                    type:'POST',
	                    url:'<?=$base_url?>/inSession/ajaxData.php',
	                    data:'step=4&start_time_id='+startTimeId+'&event_id='+eventId,
	                    success:function(html){
	                        $('#exams').html(html);
	                        updateNextButtonState();
	                    }
	                }); 
	            }
	        }else{
	            resetEndTimeField();
	            updateNextButtonState();
	        }
	    });

	    $('#exams').on('change', function(){
	        updateNextButtonState();
	    });

	    $('#bookingSelectionForm').on('submit', function(e){
	        if (!isBookingSelectionComplete()) {
	            e.preventDefault();
	        }
	    });

	    updateNextButtonState();
	});
	</script>
</head>
<body>
		<?php
		if (empty($_GET['sub']) AND empty($errorLabels)) {
		?>
		<div class="formWrapper">
			<div class="bookingFormWrapper">
				<form id="bookingSelectionForm" action="<?=$base_url?>/book/1" method="POST">
					<h2>Book your RT exams</h2>
					<label>Flight rules</label>
					<select id="flightRulesFilter" name="flightRulesFilter">
						<option value="">Select IFR or VFR</option>
						<option value="IFR" <?= (($_POST['flightRulesFilter'] ?? '') == 'IFR') ? 'selected' : '' ?>>IFR</option>
						<option value="VFR" <?= (($_POST['flightRulesFilter'] ?? '') == 'VFR') ? 'selected' : '' ?>>VFR</option>
					</select>
					<label>Year</label>
					<select id="year" name="year">
						<option value="">Select flight rules first</option>
					</select>
					<label>Month</label>
					<select id="month" nam="month">
					</select>
					<label>Day & Timeframe</label>
					<select id="day" name="timeBlock">
					</select>
					<label>Start time</label>
					<select id="startTime" name="startTime">
					</select>
					<label>End time</label>
					<?php if ($isStudentAccount) { ?>
					<div id="studentEndTimeDisplay">Select start time first</div>
					<input type="hidden" id="studentEndTime" name="endTime" value="">
					<?php } else { ?>
					<select id="exams" name="endTime">
					</select>
					<?php } ?>
					<input type="submit" id="bookingNextButton" name="next" value="next" disabled>
				</form>
				<div>
				</div>
			</div>
		</div>
		<?php

		}
		//2e pagina, candidaat gegevens
		else if($_GET['sub'] == 1 OR $_GET['page'] == 'book') {
		

		$bookedTimeSeconds = $_POST['endTime'] - $_POST['startTime'];
		$amount_of_exams = $bookedTimeSeconds/1800;

		//check if selected timeframe was an availabilty block or a reservation
		//if reservation -> only 1 candidate can be booked
		//if availbalityblock -> still room for multiple candidates


		if($_COOKIE['eventType'] == 'reservation'){
			$amount_of_exams = 1;
		}
		else {
			
			$amount_of_exams = $amount_of_exams * 2;
		}

		if ($isStudentAccount) {
			$amount_of_exams = 1;
			$_POST['endTime'] = $_POST['startTime'] + 1800;
		}

		$selectedBookingDate = date('Y-m-d', $_POST['startTime']);
		$selectedBookingRange = date('H:i', $_POST['startTime']).' - '.date('H:i', $_POST['endTime']);
		$selectedFlightRulesFilter = isset($_POST['flightRulesFilter']) ? $_POST['flightRulesFilter'] : '';
		$defaultExamType = ($selectedFlightRulesFilter == 'IFR') ? 'IFR RT' : 'VFR RT';

		// Fetch flight_rules_lock for the selected availability block
		$selectedEventId = isset($_POST['timeBlock']) ? intval($_POST['timeBlock']) : 0;
		$eventFlightRules = 'IFR/VFR';
		if ($selectedEventId > 0) {
			$eventQuery = $connect->prepare("SELECT flight_rules_lock FROM events WHERE id = ?");
			$eventQuery->execute(array($selectedEventId));
			$eventData = $eventQuery->fetch(PDO::FETCH_ASSOC);
			if ($eventData && !empty($eventData['flight_rules_lock'])) {
				$eventFlightRules = $eventData['flight_rules_lock'];
			}
		}

		// Render exam type select based on event flight_rules
		function renderExamTypeSelect($name, $flightRules, $selectedValue = '') {
			$options = array();
			if ($flightRules == 'IFR/VFR' || $flightRules == 'VFR') {
				$options['VFR RT'] = 'VFR RT';
			}
			if ($flightRules == 'IFR/VFR' || $flightRules == 'IFR') {
				$options['IFR RT'] = 'IFR RT';
			}
			if (empty($options)) {
				$options['VFR RT'] = 'VFR RT';
			}

			$isFixed = count($options) === 1;
			$html = '<select name="'.$name.'"'.($isFixed ? ' disabled' : '').'>';
			foreach ($options as $value => $label) {
				$selected = ($selectedValue == $value) ? 'selected' : '';
				$html .= '<option value="'.$value.'" '.$selected.'>'.$label.'</option>';
			}
			$html .= '</select>';
			if ($isFixed) {
				$html .= '<input type="hidden" name="'.$name.'" value="'.key($options).'">';
			}
			return $html;
		}

		//$statement = $connect->prepare($query);
		//$statement->execute();
		//$available_timeslots = $statement->fetchAll(PDO::FETCH_ASSOC);

		$candidateFormFields = '';
		$startTimeForCandidate = '';
		if ($isStudentAccount) {
			$startTimeForCandidate = $_POST['startTime'];
			$selectedExamType = isset($_POST['examType'][1]) ? $_POST['examType'][1] : $defaultExamType;
			$studentFirstNameValue = isset($_POST['first_name'][1]) ? $_POST['first_name'][1] : $studentCandidate['first_name'];
			$studentLastNameValue = isset($_POST['last_name'][1]) ? $_POST['last_name'][1] : $studentCandidate['last_name'];
			$studentDobValue = isset($_POST['dob'][1]) ? $_POST['dob'][1] : $studentCandidate['dob'];
			$studentAddressValue = isset($_POST['address'][1]) ? $_POST['address'][1] : $studentCandidate['address'];
			$studentCountryLicRegValue = isset($_POST['countryLicReg'][1]) ? $_POST['countryLicReg'][1] : $studentCandidate['countryLicReg'];
			$studentCountryValue = isset($_POST['country'][1]) ? $_POST['country'][1] : $studentCandidate['country'];
			$studentCityValue = isset($_POST['city'][1]) ? $_POST['city'][1] : $studentCandidate['city'];
			$studentCustomerIdValue = isset($_POST['customerId'][1]) ? $_POST['customerId'][1] : $studentCandidate['customerId'];
			$studentCardTitle = 'Your Exam Details';
			$examTypeSelect1 = renderExamTypeSelect('examType[1]', $eventFlightRules, $selectedExamType);

			$candidateFormFields .= '
			<div class="candidate">
				<h3>'.$studentCardTitle.'</h3>
				<div class="candidate-grid">
					<div class="candidate-field candidate-field-full">
						<label>Exam timeslot</label>
						<div class="candidate-static-value">'.date('H:i', $startTimeForCandidate).' - '.date('H:i', $startTimeForCandidate+1800).'</div>
					</div>
				<input type="hidden" name="startTimeForCandidate[1]" value="'.$startTimeForCandidate.'">
				<input type="hidden" name="customerId[1]" value="'.$studentCustomerIdValue.'">
				<input type="hidden" name="city[1]" value="'.$studentCityValue.'">
					<div class="candidate-field candidate-field-half">
						<label>Exam type</label>
						'.$examTypeSelect1.'
					</div>
					<div class="candidate-field candidate-field-half">
						<label>First name</label>
						<div class="candidate-error">'.$errorLabels['first_name'][1].'</div>
						<input id="first_name_1" name="first_name[1]" class="first_name" value="'.$studentFirstNameValue.'">
					</div>
					<div class="candidate-field candidate-field-half">
						<label>Last name</label>
						<div class="candidate-error">'.$errorLabels['last_name'][1].'</div>
						<input id="last_name_1" name="last_name[1]" class="last_name" value="'.$studentLastNameValue.'">
					</div>
					<div class="candidate-field candidate-field-half">
						<label>Date of Birth</label>
						<div class="candidate-error">'.$errorLabels['dob'][1].'</div>
						<input type="date" id="dob_1" name="dob[1]" class="dob" value="'.$studentDobValue.'">
					</div>
					<div class="candidate-field candidate-field-half">
						<label>Country of license registration</label>
						<div class="candidate-error">'.$errorLabels['countryLicReg'][1].'</div>
						<input type="text" name="countryLicReg[1]" value="'.$studentCountryLicRegValue.'">
					</div>
					<div class="candidate-field candidate-field-full">
						<label>Country</label>
						<div class="candidate-error">'.$errorLabels['country'][1].'</div>
						<input type="text" name="country[1]" value="'.$studentCountryValue.'">
					</div>
					<div class="candidate-field candidate-field-full">
						<label>Address</label>
						<div class="candidate-error">'.$errorLabels['address'][1].'</div>
						<input type="text" name="address[1]" value="'.$studentAddressValue.'">
					</div>
				</div>
			</div>';
		}
		else {
			for ($i=1; $i <= $amount_of_exams; $i++) { 
				
				if (empty($startTimeForCandidate)) {
					$startTimeForCandidate = $_POST['startTime'];
				}
				else {
					if(($i % 2) != 0){
					    $startTimeForCandidate = $startTimeForCandidate + 1800;
					}
				}

				$candidateFormFields .= '
				<div class="candidate">
					<h3>Candidate '.$i.'</h3>
					<div class="candidate-grid">
						<div class="candidate-field candidate-field-full">
							<label>Exam timeslot</label>
							<div class="candidate-static-value">'.date('H:i', $startTimeForCandidate).' - '.date('H:i', $startTimeForCandidate+1800).'</div>
						</div>
					<input type="hidden" name="startTimeForCandidate['.$i.']" value="'.$startTimeForCandidate.'">
						<div class="candidate-field">
							<label>Exam type</label>
							'.renderExamTypeSelect('examType['.$i.']', $eventFlightRules, isset($_POST['examType'][$i]) ? $_POST['examType'][$i] : $defaultExamType).'
						</div>
						<div class="candidate-field">
							<label>First name</label>
							<div class="candidate-error">'.$errorLabels['first_name'][$i].'</div>
							<input id="first_name_'.$i.'" name="first_name['.$i.']" class="first_name" value="'.$_POST['first_name'][$i].'">
						</div>
						<div class="candidate-field">
							<label>Last name</label>
							<div class="candidate-error">'.$errorLabels['last_name'][$i].'</div>
							<input id="last_name_'.$i.'" name="last_name['.$i.']" class="last_name" value="'.$_POST['last_name'][$i].'">
						</div>
						<div class="candidate-field candidate-field-full">
							<label>Date of Birth</label>
							<div class="candidate-error">'.$errorLabels['dob'][$i].'</div>
							<input type="date" id="dob_'.$i.'" name="dob['.$i.']" class="dob" value="'.$_POST['dob'][$i].'">
						</div>
					</div>
					<div class="candidate-optional-fields">
						<p class="optional-fields-info">The following information is required for students only. For Flight training organizations booking an exam on behalf of a student, it\'s not mandatory to fill in these fields.</p>
						<div class="candidate-grid">
							<div class="candidate-field candidate-field-half">
								<label>Country of license registration (optional for FTO)</label>
								<div class="candidate-error">'.$errorLabels['countryLicReg'][$i].'</div>
								<input type="text" name="countryLicReg['.$i.']" value="'.$_POST['countryLicReg'][$i].'">
							</div>
							<div class="candidate-field candidate-field-half">
								<label>City (optional for FTO)</label>
								<div class="candidate-error">'.$errorLabels['city'][$i].'</div>
								<input type="text" name="city['.$i.']" value="'.$_POST['city'][$i].'">
							</div>
							<div class="candidate-field candidate-field-full">
								<label>Country (optional for FTO)</label>
								<div class="candidate-error">'.$errorLabels['country'][$i].'</div>
								<input type="text" name="country['.$i.']" value="'.$_POST['country'][$i].'">
							</div>
							<div class="candidate-field candidate-field-full">
								<label>Address (optional for FTO)</label>
								<div class="candidate-error">'.$errorLabels['address'][$i].'</div>
								<input type="text" name="address['.$i.']" value="'.$_POST['address'][$i].'">
							</div>
						</div>
					</div>
				</div>';
			}
		}
		?>

			<div class="bookingFormWrapper2">
				<div class="bookingSelectionSummary">
					<div class="bookingSelectionMeta">Selected exam slot</div>
					<div class="bookingSelectionValue"><?=$selectedBookingDate?></div>
					<div class="bookingSelectionRange"><?=$selectedBookingRange?></div>
				</div>
				<form action="<?=$base_url?>/book" method="POST" class="candidateForm">
					<h2>Candidate information</h2>
					<?=$candidateFormFields?>
					<div class="submitWrapper">
					<input type="submit" name="book" value="Confirm booking">
					</div>
					<input type="hidden" name="startTime" value="<?=$_POST['startTime']?>">
					<input type="hidden" name="endTime" value="<?=$_POST['endTime']?>">
					<input type="hidden" name="timeBlock" value="<?=$_POST['timeBlock']?>">
					<input type="hidden" name="flightRulesFilter" value="<?= htmlspecialchars($_POST['flightRulesFilter'] ?? '', ENT_QUOTES) ?>">
					<input type="hidden" name="amountOfExams" value="<?=$amount_of_exams?>">
				</form>
				<div>
				</div>
			</div>
		<?php
		}
		?>
	
</body>
</html>
