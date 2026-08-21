<?php 
// Include the database config file 
include_once '../conf/db_connect.php'; 

// Set SQL mode to match production environment
$connect->exec("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");

// Debug: Log incoming requests
//error_log("AJAX.PHP: Request received - step: " . ($_POST['step'] ?? 'none'));

$now = date('Y-m-d H:i:s',time());

$flightRules = $_POST['flight_rules'] ?? '';

function getFlightRulesSql($flightRules) {
    if ($flightRules == 'IFR') {
        return " AND (flight_rules_lock = 'IFR' OR flight_rules_lock = 'IFR/VFR' OR flight_rules_lock IS NULL OR flight_rules_lock = '')";
    }
    if ($flightRules == 'VFR') {
        return " AND (flight_rules_lock = 'VFR' OR flight_rules_lock = 'IFR/VFR' OR flight_rules_lock IS NULL OR flight_rules_lock = '')";
    }
    return '';
}

function fetchFilteredEvents($connect, $flightRules, $datePrefix = '', $includeId = false) {
    $selectFields = $includeId ? 'MIN(id) AS id, start_event, MAX(end_event) AS end_event' : 'start_event';
    $query = "SELECT $selectFields
             FROM events
             WHERE (type='available' OR type='reservation')
             AND start_event > NOW()
             AND start_event IN (
                 SELECT start_event
                 FROM events
                 WHERE (type='available' OR type='reservation')
                 AND start_event > NOW()
                 GROUP BY start_event
                 HAVING COUNT(*) < 2
             )";
    $params = array();

    if ($datePrefix !== '') {
        $query .= ' AND start_event LIKE ?';
        $params[] = $datePrefix.'%';
    }

    $query .= getFlightRulesSql($flightRules);
    $query .= ' GROUP BY start_event ORDER BY start_event';

    $events = $connect->prepare($query);
    $events->execute($params);
    return $events->fetchAll(PDO::FETCH_ASSOC);
}




if($_POST['step'] == 0){ 
    if (empty($flightRules)) {
        echo '<option value="">Select flight rules first</option>';
    }
    else {
        $eventsArray = fetchFilteredEvents($connect, $flightRules);
        if(!empty($eventsArray)){
            echo '<option value="">Select year</option>';

            $yearsArray = array();
            foreach ($eventsArray as $value) {
                $time = strtotime($value['start_event']);
                $year = date('Y', $time);

                if (!in_array($year, $yearsArray)) {
                    echo '<option value="'.$year.'">'.$year.'</option>';
                    $yearsArray[] = $year;
                }
            }
        }
        else {
            echo '<option value="">Year not available</option>';
        }
    }
}
elseif($_POST['step'] == 1){ 
    
    $_SESSION['year'] = $_POST["year_id"];

    $eventsArray = fetchFilteredEvents($connect, $flightRules, $_POST['year_id']);

    if(!empty($eventsArray)){ 
        echo '<option value="">Select month</option>'; 

        $monthsArray = array();
        foreach ($eventsArray as $value) {
            $time = strtotime($value['start_event']);
            $monthFull = date("F", $time);
            $monthNumber = date("m",$time);

            if (!in_array($monthNumber, $monthsArray)) {
                echo '<option value="'.$monthNumber.'">'.$monthFull.'</option>'; 
                $monthsArray[] = $monthNumber;
            }
        }
    }
    else { 
       echo '<option value="">Month not available</option>'; 
    } 
}
elseif($_POST['step'] == 2){ 
    $eventsArray = fetchFilteredEvents($connect, $flightRules, $_POST['year_id'].'-'.$_POST['month_id'], true);

    if(!empty($eventsArray)){ 
        echo '<option value="">Select day</option>'; 

        foreach ($eventsArray as $value) {
            $starttime = strtotime($value['start_event']);
            $dayFull = date("l M dS - H:i", $starttime);

            $endtime = strtotime($value['end_event']);
            $endDayFull = date("H:i", $endtime);

            echo '<option value="'.$value['id'].'">'.$dayFull.'-'.$endDayFull.'</option>'; 
        }

    }
    else { 
       echo '<option value="">day not available</option>'; 
    } 
  
 
} 
elseif ($_POST['step'] == 3) {

    $query = "SELECT id, start_event, end_event,type FROM events WHERE id = ?"; 
    $events = $connect->prepare($query); 
    $events->execute(array($_POST['event_id'])); 

    $event= $events-> fetch(PDO::FETCH_ASSOC);

    //set cookie to for form.php, to determine wheter multiple candidates can be selected
    $var = $event['type'];
    setcookie("eventType", $var, time()+60*60*24*30, '/');
    

     $start_timestamp = strtotime($event['start_event']);
     $end_timestamp = strtotime($event['end_event']);

     $availableSeconds = $end_timestamp-$start_timestamp;
     $availableHalfHours = $availableSeconds / 1800;


     echo '<option value="">Select start time</option>'; 

    for ($i=1; $i <= $availableHalfHours; $i++) { 

        echo '<option value="'.$start_timestamp.'">'.date('H:i',$start_timestamp).'</option>'; 
        $start_timestamp = $start_timestamp+1800;
    }
}
elseif ($_POST['step'] == 4) {
$query = "SELECT id, start_event, end_event FROM events WHERE id = ?"; 
    $events = $connect->prepare($query); 
    $events->execute(array($_POST['event_id'])); 
   
    $event= $events-> fetch(PDO::FETCH_ASSOC);

     $start_timestamp = $_POST['start_time_id'];
     $end_timestamp = strtotime($event['end_event']);

     $availableSeconds = $end_timestamp-$start_timestamp;
     $availableHalfHours = $availableSeconds / 1800;


     echo '<option value="">Select amount of exams</option>'; 

    
    $time = strtotime($event['start_event']);
    $dayFull = date("d - l", $time);

    for ($i=1; $i <= $availableHalfHours; $i++) { 
        
        if (empty($minCandidates)) {
        	$minCandidates = $i;
        }
        else {
        	$minCandidates = $minCandidates + 2;
        }
      	
      	$maxCanditates = $minCandidates+1;
        $fromend = 60 * 30 * $i;
        $end_time = $start_timestamp + $fromend;

        if ($_COOKIE['eventType'] == 'reservation' ) {
            echo '<option value="'.$end_time.'">'.date("H : i", $end_time).' - '.$minCandidates.' exam</option>'; 
        }
        else
        {
            echo '<option value="'.$end_time.'">'.date("H : i", $end_time).' - '.$minCandidates.' / '.$maxCanditates.' exams</option>'; 
        }

        
    }



}

       
/*

*/
    
         

?>
