<?php
include('conf/db_connect.php');
//insert.php



if(isset($_POST["title"]))
{
 $query = "
 INSERT INTO events
 (title, start_event, end_event,type,customer_id) 
 VALUES (:title, :start_event, :end_event, :type, :customer_id)
 ";
 $statement = $connect->prepare($query);
 $statement->execute(
  array(
   ':title'  => $_POST['title'],
   ':start_event' => $_POST['start'],
   ':end_event' => $_POST['end'],
   ':type' => $_POST['type'],
   ':customer_id' => $_POST['customer_id']

  )
 );
}


?>