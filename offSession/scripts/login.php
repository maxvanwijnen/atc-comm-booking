<?php
//print_r($_POST);
$email = $_POST['email'];
$password = $_POST['password'];

function credentialsChecker($email,$password,$db){
  $users_query = $db -> prepare ('SELECT * FROM flight_schools WHERE email =? AND password =? AND active = 1');
  $users_query -> execute(array($email,md5($password)));

  if ($users_query->rowCount()  == 1) {
	 $users_query_result = $users_query->fetch(PDO::FETCH_ASSOC);
    $_SESSION['userId'] = $users_query_result['id'];
    return true;
  }
  else {
    return false;
  }
}

function login($email,$password,$db) {
  if (empty($email)) {
    return false;
  }
  if (empty($password)) {
    return false;
  }
  if (credentialsChecker($email,$password,$db)) {
    //$user = new User();
    return true;
  }
}



if (login($email,$password,$connect)) {
    //$_SESSION['userID'] = '123455';
    $_SESSION['inSession'] = true;

    header('Location: '.$base_url.'');
    exit;

}
else {
  $_SESSION['message_account'] = 'Username or password invalid';
  $_SESSION['good_bad_message'] = 'bad';
  header('Location: '.$base_url);
  exit;
}



?>
