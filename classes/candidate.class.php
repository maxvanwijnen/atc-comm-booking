<?php



class Candidate {


  private $_db;
  private $_flightSchoolId;
  private $_first_name;
  private $_last_name;
  private $_dob;
  private $_address = '';
  private $_city = '';
  private $_countryLicReg = '';
  private $_id;
  private $_startTime;
  private $_endTime;
  private $_examType;
  private $_message;
  private $_eventId;





  public function __construct($db){
    $this->_db = $db;
    //$this->_userId = $userId;
     // Using centralized $base_url from conf/defaults.php

  }

  public function setPropertiesFromDB() {
    $userQuery = $this->_db -> prepare('SELECT id, first_name, last_name, dob, address, city, country_lic_reg, flight_school_id FROM flight_school_customers WHERE id=?');
    $userQuery -> execute(array($this->_id));
    $user = $userQuery -> fetch(PDO::FETCH_ASSOC);

    $this->_id= $user['id'];
    $this->_first_name= $user['first_name'];
    $this->_last_name= $user['last_name'];
    $this->_dob = $user['dob'];
    $this->_address = $user['address'];
    $this->_city = $user['city'];
    $this->_countryLicReg = $user['country_lic_reg'];
    $this->_flightSchoolId = $user['flight_school_id'];
   
  }

    public function setProperties($first_name,$last_name,$dob,$flightSchoolId) {

    $this->_first_name = $first_name;
    $this->_last_name = $last_name;
    $this->_dob = $dob;
    $this->_flightSchoolId = $flightSchoolId;
  }

  public function save() {

    //$query = 'UPDATE flight_data SET duration = ?, fuel_correction = ?, divert_duration = ?, fuel_taxi = ?, final_reserve_duration = ?, fuel_extra = ? WHERE id= ?';
    $query = 'UPDATE flight_school_customers set first_name = ?, last_name = ?, dob = ?, address = ?, city = ?, country_lic_reg = ?, flight_school_id = ?, event_id = ? WHERE id=?';

    $update = array();

    $update[] = $this->_first_name;
    $update[] = $this->_last_name;
    $update[] = $this->_dob;
    $update[] = $this->_address;
    $update[] = $this->_city;
    $update[] = $this->_countryLicReg;
    $update[] = $this->_flightSchoolId;
    $update[] = $this->_eventId;
    $update[] = $this->_id;

    $stmt = $this->_db->prepare($query);

    if($stmt->execute($update))
    {
      $id = $this->_db->lastInsertId();
      $this->_message = 'Candidate updated succesfully';
      return true;
    }
    else {
      $this->_message = 'Something went wrong';
      return false;
    }
  }

  
  public function insertToDB() {

    $query = 'INSERT INTO flight_school_customers SET first_name = ?, last_name = ?, dob = ?, address = ?, city = ?, country_lic_reg = ?, flight_school_id = ?, event_id = ?';

    $update = array();
    
    $update[] = $this->_first_name;
    $update[] = $this->_last_name;
    $update[] = $this->_dob;
    $update[] = $this->_address;
    $update[] = $this->_city;
    $update[] = $this->_countryLicReg;
    $update[] = $this->_flightSchoolId;
    $update[] = $this->_eventId;

    $stmt = $this->_db-> prepare ($query);

    if($stmt->execute($update))
    {
      $id = $this->_db->lastInsertId();
      $this->_id = $id;
      return true;
    }
    else {
      $this->_message = 'Something went wrong';
      return false;
    }
  }

  


  public function setFlightSchoolId($flightSchoolId){
    $this->_flightSchoolId = $flightSchoolId;
  }
  public function setFirstName($first_name){
    $this->_first_name = $first_name;
  }
  public function setLastName($last_name){
    $this->_last_name = $last_name;
  }
  public function setDob($dob){
    $this->_dob = $dob;
  }
  public function setAddress($address){
    $this->_address = $address;
  }
  public function setCity($city){
    $this->_city = $city;
  }
  public function setCountryLicReg($countryLicReg){
    $this->_countryLicReg = $countryLicReg;
  }
  public function setId($id){
    $this->_id = $id;
  }
  public function setExamType($examType){
    $this->_examType = $examType;
  }
  public function setEventId($eventId){
    $this->_eventId = $eventId;
  }
  public function setStartTime($startTime){
    $this->_startTime = $startTime;
    $this->_endTime = $startTime+1800;
  }



  public function getFlightSchoolId(){
    return $this->_flightSchoolId;
  }
  public function getFirstName(){
    return $this->_first_name;
  }
  public function getLastName(){
    return $this->_last_name;
  }
  public function getFullName(){
    return $this->_first_name . ' ' . $this->_last_name;
  }
  public function getDob($format = ''){
    if ($format == 'd-m-Y') {
      return date("d-m-Y", strtotime($this->_dob));
    }
    else {
      return $this->_dob;
    }
  }
  public function getAddress(){
    return $this->_address;
  }
  public function getCity(){
    return $this->_city;
  }
  public function getCountryLicReg(){
    return $this->_countryLicReg;
  }
  public function getId(){
    return $this->_id;
  }
  public function getExamType(){
    return $this->_examType;
  }
  public function getEventId(){
    return $this->_eventId;
  }
  public function getStartTime($format = ''){
      
       if (!empty($format)) {
          return date($format, $this->_startTime);
       }
       else {
          return $this->_startTime;
       }
  }
  public function getEndTime($format = ''){
     
      if (!empty($format)) {
          return date($format, $this->_endTime);
       }
       else {
          return $this->_endTime;
       }
  }
  

}

 ?>
