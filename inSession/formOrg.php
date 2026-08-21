<?php

error_reporting(0); // Turn off all error reporting

$connect = new PDO('mysql:host=localhost;dbname=mwwebdev_atc', 'mwwebdev', 'h0YcRTb1rSf7');

$data = array();

$query = "SELECT * FROM events WHERE type='available' ORDER BY id";
$statement = $connect->prepare($query);
$statement->execute();
$result = $statement->fetchAll();


//ontwikkeling 2 tegelijk 10-7-2021
//10 julie 1,5 uur

/**
Alle nieuwe reservations als losse blokjes inschieten
Of availble moet t zijn
Of een los blokje count(*) = 1 en niet 2


$query = "SELECT start_event,end_event FROM events WHERE type='available' AND start_event like '%2021-07-24%' ORDER BY id";
$statement = $connect->prepare($query);
$statement->execute();
$available_timeslots = $statement->fetchAll(PDO::FETCH_ASSOC);

print_r($available_timeslots);
**/
//$query = "SELECT start_event,end_event FROM events WHERE type='reservation' AND start_event like '%2021-07-24%' ORDER BY id";

//Select alle available timeslots + alle reservations waarvan de starttijd maar 1x in de database voorkomt, dan mag er dus nog 1 naast komen

/**$query = "SELECT start_event,end_event, count(*)
			 FROM events 
			 WHERE type='available' AND start_event  like '%2021-07-24%' 
    		OR type='reservation' 
			 AND start_event  like '%2021-07-24%' 
			GROUP BY start_event HAVING 
    COUNT(*) < 2
			 ORDER BY id";
			 **/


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


$errorLabels = array();
//after book button press, validate candidate form
if (!empty($_POST['book']) AND $_GET['page'] == 'book') {
	

	

	for ($i=1; $i <= $_POST['amountOfExams']; $i++) { 
		//echo 'lala';
		if (empty($_POST['name_'.$i])) {
			$errorLabels['name_'.$i] = 'Name may not be empty';
		}
		if (empty($_POST['year_'.$i])) {
			$errorLabels['year_'.$i] = 'Year may not be empty';
		}
		if (empty($_POST['month_'.$i])) {
			$errorLabels['month_'.$i] = 'Month may not be empty';
		}
		if (empty($_POST['day_'.$i])) {
			$errorLabels['day_'.$i] = 'Day may not be empty';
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
	    $('#year').on('change', function(){
	    	console.log("sdasd");
	        var yearId = $(this).val();
	        if(yearId){
	            $.ajax({
	                type:'POST',
	                url:'inSession/ajaxData.php',
	                data:'step=1&year_id='+yearId,
	                success:function(html){
	                    $('#month').html(html);
	                    $('#day').html('<option value="">Select month first</option>'); 
	                }
	            }); 
	        }else{
	            $('#month').html('<option value="">Select year first</option>');
	            $('#day').html('<option value="">Select month first</option>'); 
	        }
	    });
	    
	    $('#month').on('change', function(){
	        var monthId = $(this).val();
	        var yearId = $('#year').val();
	        //console.log(yearId);
	        if(monthId){
	            $.ajax({
	                type:'POST',
	                url:'inSession/ajaxData.php',
	                data:'step=2&month_id='+monthId+'&year_id='+yearId,
	                success:function(html){
	                    $('#day').html(html);
	                }
	            }); 
	        }else{
	            $('#day').html('<option value="">Select month first</option>'); 
	        }
	    });
	    $('#day').on('change', function(){
	        var eventId = $(this).val();
	        //var yearId = $('#year').val();
	        //console.log(yearId);
	        if(eventId){
	            $.ajax({
	                type:'POST',
	                url:'inSession/ajaxData.php',
	                data:'step=3&event_id='+eventId,
	                success:function(html){
	                    $('#startTime').html(html);
	                }
	            }); 
	        }else{
	            $('#startTime').html('<option value="">Select day first</option>'); 
	        }
	    });
	    $('#startTime').on('change', function(){
	        var startTimeId = $(this).val();
	        var eventId = $('#day').val();
	        //console.log(yearId);
	        if(startTimeId){
	            $.ajax({
	                type:'POST',
	                url:'inSession/ajaxData.php',
	                data:'step=4&start_time_id='+startTimeId+'&event_id='+eventId,
	                success:function(html){
	                    $('#exams').html(html);
	                }
	            }); 
	        }else{
	            $('#exams').html('<option value="">Select day first</option>'); 
	        }
	    });
	});
	</script>
</head>
<body>
		<?php
		if (empty($_GET['sub']) AND empty($errorLabels)) {
		?>
		<div class="formWrapper">
			<div class="bookingFormWrapper">
				<form action="<?=$base_url?>/book/1" method="POST">
					<h2>Book your RT exams</h2>
					<label>Year</label>
					<select id="year" name="year">
						<option>Select a year</option>
						<?=$yearOptions?>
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
					<select id="exams" name="endTime">
					</select>
					<input type="submit" name="next" value="next">
				</form>
				<div>
				</div>
			</div>
		</div>
		<?php
		}
		else if($_GET['sub'] == 1 OR $_GET['page'] == 'book') {
		
		$bookedTimeSeconds = $_POST['endTime'] - $_POST['startTime'];
		$amount_of_exams = $bookedTimeSeconds/1800;

		$candidateFormFields = '';
		for ($i=1; $i <= $amount_of_exams; $i++) { 
			$candidateFormFields .= '
			<div class="candidate">
				<h3>Candidate '.$i.'</h3>
				<label>Name</label>
				<div>'.$errorLabels['name_'.$i].'</div>
				<input id="name_'.$i.'" name="name_'.$i.'"  class="name" value="'.$_POST['name_'.$i].'">
				<label>Date of Birth</label>
				<div>'.$errorLabels['year_'.$i].'</div>
				<div>'.$errorLabels['month_'.$i].'</div>
				<div>'.$errorLabels['day_'.$i].'</div>
				<input name="year_'.$i.'" placeholder="YYYY" class="year" value="'.$_POST['year_'.$i].'"><input name="month_'.$i.'" placeholder="MM" class="month" value="'.$_POST['month_'.$i].'"><input name="day_'.$i.'" placeholder="DD" class="day" value="'.$_POST['day_'.$i].'">
			</div>';
			/*if only 1 exam, offer the option for an extra candidate in the same timeblock*/
			if ($amount_of_exams == 1) {
				$candidateFormFields .= '
				<div class="candidate">
					<h3>Candidate 2 (extra Candidate - optional)</h3>
					<label>Name</label>
					<input id="name_extra" name="name_extra"  class="name" value="'.$_POST['name_extra'].'">
					<label>Date of Birth</label>
					<input name="year_extra" placeholder="YYYY" class="year" value="'.$_POST['year_extra'].'"><input name="month_extra" placeholder="MM" class="month" value="'.$_POST['month_extra'].'"><input name="day_extra" placeholder="DD" class="day" value="'.$_POST['day_extra'].'">

				</div>';

			}
		}
		?>
			<div class="bookingFormWrapper2">
				<form action="<?=$base_url?>/book" method="POST" class="candidateForm">
					<h2>Candidate information</h2>
					<?=$candidateFormFields?>
					<div class="submitWrapper">
					<input type="submit" name="book" value="book">
					</div>
					<input type="hidden" name="startTime" value="<?=$_POST['startTime']?>">
					<input type="hidden" name="endTime" value="<?=$_POST['endTime']?>">
					<input type="hidden" name="timeBlock" value="<?=$_POST['timeBlock']?>">
					<input type="hidden" name="amountOfExams" value="<?=$amount_of_exams?>">
				</form>
				<div>
				</div>
			</div>
		<?php
		}
		?>

		<?php
//echo 'blabla <br>';

//echo date("I",1635622789);
		?>

	
</body>
</html>
