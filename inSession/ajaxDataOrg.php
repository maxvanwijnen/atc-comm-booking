<?php 
// Include the database config file 
include_once '../conf/db_connect.php'; 
$now = date('Y-m-d H:i:s',time());


if($_POST['step'] == 1){ 
    
    $_SESSION['year'] = $_POST["year_id"];

    // Fetch state data based on the specific country 
    $query = "SELECT count(*) FROM events WHERE type='available' AND start_event LIKE '".$_POST['year_id']."%' AND start_event > '".$now."'"; 
    $result = $connect->prepare($query); 
    $result->execute(); 
    $number_of_rows = $result->fetchColumn(); 
    
    // Generate HTML of state options list 
   
    if($number_of_rows > 0){ 

        $query = "SELECT start_event FROM events WHERE type='available' AND start_event LIKE '".$_POST['year_id']."%' AND start_event > '".$now."'"; 
        $events = $connect->prepare($query); 
        $events->execute(); 
       

        $eventsArray = $events-> fetchAll(PDO::FETCH_ASSOC);

         echo '<option value="">Select month</option>'; 

         $monthsArray = array();
         foreach ($eventsArray as $key => $value) {
            
            $time = strtotime($value['start_event']);
            $monthFull = date("F", $time);
            $monthNumber = date("m",$time);

            if (!in_array($monthNumber, $monthsArray)) {
                echo '<option value="'.$monthNumber.'">'.$monthFull.'</option>'; 
                $monthsArray[] = $monthNumber;
            }

           
            //$month = $value['start_event'];

             
         }

    }
    else { 
       echo '<option value="">Month not available</option>'; 
    } 
}
elseif($_POST['step'] == 2){ 
        // Fetch state data based on the specific country 
    //echo $_SESSION['year'].'asdasdasd<br><br><br>';
    $query = "SELECT count(*) FROM events WHERE type='available' AND start_event LIKE '".$_POST['year_id']."-".$_POST['month_id']."%'"; 
    $result = $connect->prepare($query); 
    $result->execute(); 
    $number_of_rows = $result->fetchColumn(); 
    
    // Generate HTML of state options list 
   
    if($number_of_rows > 0){ 

        $query = "SELECT id, start_event, end_event FROM events WHERE type='available' AND start_event LIKE '".$_POST['year_id']."-".$_POST['month_id']."%'"; 
        $events = $connect->prepare($query); 
        $events->execute(); 
       

        $eventsArray = $events-> fetchAll(PDO::FETCH_ASSOC);

         echo '<option value="">Select day</option>'; 

         foreach ($eventsArray as $key => $value) {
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

    $query = "SELECT id, start_event, end_event FROM events WHERE id = ?"; 
    $events = $connect->prepare($query); 
    $events->execute(array($_POST['event_id'])); 

    $event= $events-> fetch(PDO::FETCH_ASSOC);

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
        
        $fromend = 60 * 30 * $i;
        $end_time = $start_timestamp + $fromend;
        echo '<option value="'.$end_time.'">'.date("H : i", $end_time).' - '.$i.' exams</option>'; 
    }
}

       
/*

*/
    
         

?>
