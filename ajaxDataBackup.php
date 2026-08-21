<?php 
// Include the database config file 
include_once 'conf/db_connect.php'; 
echo "djdjfjciricjrjcjejf";
 
if(!empty($_POST["year_id"])){ 
    // Fetch state data based on the specific country 
    $query = "SELECT * FROM events WHERE event_start LIKE '".$_POST['year_id']."%'"; 
    $result = $db->query($query); 
     
    // Generate HTML of state options list 
    if($result->num_rows > 0){ 
        echo '<option value="">Select month</option>'; 
        while($row = $result->fetch_assoc()){  
            echo '<option value="fff'.$row['event_start'].'">'.$row['event_start'].'</option>'; 
        } 
    }else{ 
        echo '<option value="">Month not available</option>'; 
    } 
}elseif(!empty($_POST["month_id"])){ 
    // Fetch city data based on the specific state 
    $query = "SELECT * FROM events WHERE event_start LIKE '2019-".$_POST['month_id']."%'"; 
    $result = $db->query($query); 
     
    // Generate HTML of city options list 
    if($result->num_rows > 0){ 
        echo '<option value="">Select day</option>'; 
        while($row = $result->fetch_assoc()){  
            echo '<option value="'.$row['event_start'].'">'.$row['event_start'].'</option>'; 
        } 
    }else{ 
        echo '<option value="">day not available</option>'; 
    } 
} 
?>
