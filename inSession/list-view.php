<?php
//$connect = new PDO('mysql:host=localhost;dbname=mwwebdev_atc', 'mwwebdev', 'h0YcRTb1rSf7');

$data = array();

$query = "SELECT id FROM events WHERE customer_id = ? ORDER BY start_event DESC";

$statement = $connect->prepare($query);

$statement->execute(array( 0 =>$_SESSION['userId']));

$result = $statement->fetchAll();


$events = array();

foreach($result as $row)
{
	$events[$row['id']] = new Event($connect);
	$events[$row['id']]->setFromDBById($row['id']);

}

$year = '';
$html_list = '';
if (!empty($events)) {
	foreach ($events as $key => $event) {
		if ($year != $event->getStartEvent('Y')) {
			$html_year_h2 = '<h2>'.$event->getStartEvent('Y').'</h2>';
			$year = $event->getStartEvent('Y');
		}
		//$year = '<h2>'.$event->getStartEvent('Y').'</h2>';
		$html_list .= $html_year_h2.'<div class="event">
					<div class="dayBlock">
						<div>'.$event->getStartEvent('d').'</div>
						<div>'.$event->getStartEvent('M').'</div>
					</div>
					<div class="contentBlock">
						<h3>Reservation</h3>
						<p>Start: '.$event->getStartEvent('H:i').' - End: '.$event->getEndEvent('H:i').'</p>

					</div>
				</div>';

				$html_year_h2 = '';
	}
}
else {
	$html_list = '<div class="no_bookings_message">You have no bookings yet</div>';
}

?>


	<div class="wrapper">
		<div class="eventWrapper">


			<?=$html_list?>

		</div>
	</div>
