<?php

//$ics_startTime = str_replace(':','',str_replace(' ','T',str_replace('-', '', $_SESSION['last_booked']['start_time']))).'00Z';
//$ics_endTime = str_replace(':','',str_replace(' ','T',str_replace('-', '', $_SESSION['last_booked']['end_time']))).'00Z';

//$meeting_link = 'https://join.skype.com/invite/aU5b7zeVeAKG';
$meeting_link = 'https://us06web.zoom.us/j/6849462015';

$candidates_ics = '';
$candidates_ics_atc_comm = '';

// Test environment: Skip mail sending entirely
$test_mode = (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '192.168.68.112') !== false);

if ($test_mode) {
    echo "<!-- Test environment: Mail sending disabled -->";
    // Continue with the rest of the booking process without sending emails
}

foreach ($candidates as $key => $candidate) {
	 $candidates_ics .= '\n'.$candidate->getFullName().' \n '.$candidate->getDob();
    $candidates_ics_atc_comm .= '\n'.$candidate->getFullName().' \n '.$candidate->getDob('d-m-Y');
 
}





$tz = new DateTimeZone("Europe/Amsterdam");
$utc = new DateTimeZone("UTC");

//$july = new DateTime("7/1/2011");

//$test = 'hiero:'.$_SESSION['last_booked']['start_time_timestamp'];


//als de geboekte datum in zomertijd is, haal dan 2 uur af van de geselecteerde tijd, anders 1
date_default_timezone_set('Europe/Amsterdam');
$inSummerTime = date("I", $candidate->getStartTime());
//$inSummerTime = date("I");

if ($inSummerTime == 1) {
   $timeCorrection = 7200;
}
else if($inSummerTime == 0) 
{
   $timeCorrection = 3600;
}




//loop through candidates and create appointment files for the email
foreach ($candidates as $key => $candidate) {

   $start_time_from_form = $candidate->getStartTime() - $timeCorrection;
   $ics_startTime_new =  new DateTime('@'.$start_time_from_form, $tz); 
   //Readable format in timezone format
   $ics_startTime_new->setTimezone($tz);
   $new_start_time_readable = $ics_startTime_new->format('Y m d H:i');

   //format for ics in utc
   $ics_startTime_new->setTimezone($utc);
   $new_start_time = $ics_startTime_new->format('Ymd').'T'.$ics_startTime_new->format('His').'Z';
   


   $end_time_from_form = $candidate->getEndTime() - $timeCorrection;
   $ics_endTime_new =  new DateTime('@'.$end_time_from_form, $tz); 

   //Readable format in timezone format
   $ics_endTime_new->setTimezone($tz);
   $new_end_time_readable = $ics_endTime_new->format('Y m d H:i');

   //format for ics in utc
   $ics_endTime_new->setTimezone($utc);
   $new_end_time = $ics_endTime_new->format('Ymd').'T'.$ics_endTime_new->format('His').'Z';
   


   //$ics_startTime = date('Ymd',$_SESSION['last_booked']['start_time_timestamp']).'T'.date('His',$_SESSION['last_booked']['start_time_timestamp']).'Z';
   //$ics_endTime = date('Ymd',$_SESSION['last_booked']['start_time_timestamp']).'T'.date('His',$_SESSION['last_booked']['end_time_timestamp']).'Z';
   $ics_timestamp = date('Ymd',time()).'T'.date('His',time()).'Z';

   $filename="atc-comm-event-".$candidate->getFullName().'.ics';
   /*Create ics file*/
   $myfile = fopen("ics-temp/".$filename, "w") or die("Unable to open file!");
   $txt = "BEGIN:VCALENDAR\n
VERSION:2.0\n
PRODID:-//ATC-COMM//Exam booking//EN\n
BEGIN:VEVENT\n
DTSTAMP:".$ics_timestamp."\n
ORGANIZER;CN=Richard Meinders:MAILTO:info@atc-comm.com\n
DTSTART:".$new_start_time."\n
DTEND:".$new_end_time."\n
SUMMARY:ATC-COMM Exams\n
DESCRIPTION:Candidate: ".$candidate->getFullName()." - ".$candidate->getDob()." - ".$new_start_time_readable." - ".$candidate->getExamType()."\n
END:VEVENT\n
END:VCALENDAR";
   fwrite($myfile, $txt);
   fclose($myfile);



   $filename_atc="atc-comm-event-".time().'-atc.ics';
   /*Create ics file*/
   $atcfile = fopen("ics-temp/".$filename_atc, "w") or die("Unable to open file!");
   $txt_atc = "BEGIN:VCALENDAR\n
VERSION:2.0\n
PRODID:-//".$flightschool->getName()."//Remote examen//EN\n
BEGIN:VEVENT\n
DTSTAMP:".$ics_timestamp."\n
ORGANIZER;CN=Richard Meinders:MAILTO:info@atc-comm.com\n
DESCRIPTION:Vliegschool: ".$flightschool->getName()." Candidate: ".$candidate->getFullName()." - ".$candidate->getDob()." - ".$new_start_time_readable." - ".$candidate->getExamType()."\n
DTSTART:".$new_start_time."\n
DTEND:".$new_end_time."\n
SUMMARY:".$flightschool->getName()." - remote examen\n
END:VEVENT\n
END:VCALENDAR";
   fwrite($atcfile, $txt_atc);
   fclose($atcfile);

   /**EMAIL to Customer**/
      if (!$test_mode) {
          $customer_mail = new PHPMailer;
          $customer_mail->From = 'info@atc-comm.com';
          $customer_mail->FromName = 'Info';
      //Set BCC addres
    

    //$customer_mail->addBCC("info@atc-comm.com", "Richard Meinders");
    //$customer_mail->addBCC("maxvanwijnen@gmail.com", "Max van Wijnen");


  /*  if (!empty($flightschool->getEmail())){
        $customer_mail->AddAddress($flightschool->getEmail(), $flightschool->getFirstName().' '.$flightschool->getLastName());  // Add a recipient
    }
    else {
        $customer_mail->AddAddress("m.vanwijnen@vegro.nl","Max van Wijnen");
    }*/
    $customer_mail->AddAddress($flightschool->getEmail(), $flightschool->getFirstName().' '.$flightschool->getLastName());  // Add a recipient
    //$customer_mail->AddAddress("m.vanwijnen@vegro.nl", $flightschool->getFirstName().' '.$flightschool->getLastName());  // Add a recipient

                     // Name is optional
      $customer_mail->addAttachment('ics-temp/'.$filename);

      $customer_mail->IsHTML(true);                                  // Set email format to HTML


         $candidates_html = '
         <tr>
            <td><strong>Name</strong></td>
            <td>'.$candidate->getFullName().'</td>
         </tr>
         <tr>
            <td><strong>Date of Birth</strong></td>
            <td>'.$candidate->getDob().'</td>
         </tr>
         <tr>
            <td><strong>Address</strong></td>
            <td>'.$candidate->getAddress().'</td>
         </tr>
         <tr>
            <td><strong>City</strong></td>
            <td>'.$candidate->getCity().'</td>
         </tr>
         <tr>
            <td><strong>Country of license registration</strong></td>
            <td>'.$candidate->getCountryLicReg().'</td>
         </tr>
         <tr>
            <td><strong>Starting time</strong></td>
            <td>'.$new_start_time_readable.'</td>
         </tr>
         <tr>
            <td><strong>End time</strong></td>
            <td>'.$new_end_time_readable.'</td>
         </tr>
         <tr>
            <td><strong>Exam type</strong></td>
            <td>'.$candidate->getExamType().'</td>
         </tr>';
         
      


      $customer_mail->Subject = 'Welcome to ATC-COMM';
      $customer_mail->Body    = '<div style="background:white;border:1px solid #ededed;border-radius:5px;width:94%;padding:2%;margin-bottom:20px;"><p>Dear '.$flightschool->getFirstName().' '.$flightschool->getLastName().'</p><p>Thank you for your booking<br />
      </p>
      <table>
         <tr>
            <td><strong>Candidates</strong></td><td></td>
         </tr>
         '.$candidates_html.'

      </table>
      <span>Please use this link to join the meeting: <a href="'.$meeting_link.'">'.$meeting_link.'</a></span>

<p>Our general terms of agreement apply to this booking.</p>

<p>Met vriendelijke groet,<br />
Richard Meinders<br />
ATC-Communication</p>
</div><div style="width:94%; background-color:#f4f4f4; padding:2%; border-radius:4px;"><p>
<strong>ATC-Comm</strong><br>
Aviation Communication and ICAO aviation language testing<br>
JAR training facility RT NL-RTF-301/1<br>
Dutch Chamber of Commerce Number 0112 1749<br>
info@atc-comm.com<br>
www.atc-comm.com<br>
+31 (0) 514 - 533 755<br>
+31 (0)6 - 549 11905<br>
Straatweg 17 8531 PX<br>
Lemmer The Netherlands<br>
</p></div>


<p style="font-size:0.7em;">
This e-mail and any attachment is intended for the addressee(s) only. If you have received this e-mail by mistake please notify the sender by return e-mail, and delete this e-mail. Unauthorised use, disclosure or copying of this e-mail and any attachment is prohibited. Opinions, conclusions and other information in this message that do not relate to the official business of Air Traffic Control – Communication (ATC-Comm) shall be understood as neither given nor endorsed by it. ATC-Comm shall not be liable for the incorrect or incomplete transmission of this e-mail or any attachment, nor responsible for any delay in receipt.
</p>
';
      $customer_mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

      if(!$customer_mail->Send()) {
         echo 'Message could not be sent.';
         echo 'Mailer Error: ' . $customer_mail->ErrorInfo;
         exit;
      }
      } // End test mode check for customer mail
      



      /**EMAIL to atc-comm**/
      if (!$test_mode) {
          $atc_mail = new PHPMailer;
      $atc_mail->From = 'info@atc-comm.com';
      $atc_mail->FromName = 'Info';
      //$atc_mail->AddAddress('maxvanwijnen@gmail.com', 'Max van Wijnen');  // Add a recipient
      $atc_mail->AddAddress('info@atc-comm.com', 'Richard Meinders');  // Add a recipient
      
      $atc_mail->addAttachment('ics-temp/'.$filename_atc);
                     // Name is optional

      $atc_mail->IsHTML(true);                                  // Set email format to HTML


         $candidates_html = '
         <tr>
            <td><strong>Naam</strong></td>
            <td>'.$candidate->getFullName().'</td>
         </tr>
         <tr>
            <td><strong>Geboortedatum</strong></td>
            <td>'.$candidate->getDob('d-m-Y').'</td>
         </tr>
         <tr>
            <td><strong>Adres</strong></td>
            <td>'.$candidate->getAddress().'</td>
         </tr>
         <tr>
            <td><strong>Stad</strong></td>
            <td>'.$candidate->getCity().'</td>
         </tr>
         <tr>
            <td><strong>Land van licentieregistratie</strong></td>
            <td>'.$candidate->getCountryLicReg().'</td>
         </tr>
         <tr>
            <td><strong>Start tijd</strong></td>
            <td>'.$new_start_time_readable.'</td>
         </tr>
         <tr>
            <td><strong>Eind tijd</strong></td>
            <td>'.$new_end_time_readable.'</td>
         </tr>
         <tr>
            <td><strong>Exam type</strong></td>
            <td>'.$candidate->getExamType().'</td>
         </tr>';
         
      

      $atc_mail->Subject = 'Nieuwe boeking ontvangen | booking-test.atc-comm.com';
      $atc_mail->Body    = '<h1>Nieuwe boeking ontvangen</h1><p>Er is een nieuwe boeking geplaatst.</p><table>
         <tr>
            <td><strong>Vliegschool</strong></td><td>'.$flightschool->getName().'</td>
         </tr>
         <tr>
            <td><strong>Land</strong></td><td>'.$flightschool->getCountry().'</td>
         </tr>
         <tr>
            <td><strong>Adres</strong></td><td>'.$flightschool->getCity().'</td>
         </tr>
         <tr>
            <td><strong>Telefoon</strong></td><td>'.$flightschool->getPhone().'</td>
         </tr>
         <tr>
            <td><strong>E-mail</strong></td><td>'.$flightschool->getEmail().'</td>
         </tr>
          <tr>
            <td><strong>Contact Persoon</strong></td><td>'.$flightschool->getFirstName().' '.$flightschool->getLastName().'</td>
         </tr>
         <tr>
            <td><strong>Kandidaat</strong></td><td></td>
         </tr>
         '.$candidates_html.'
      </table>';
      $atc_mail->AltBody = '';

      if(!$atc_mail->Send()) {
         echo 'Message could not be sent.';
         echo 'Mailer Error: ' . $customer_mail->ErrorInfo;
         exit;
      }
      } // End test mode check for ATC mail


 
}








//create two emails, 1 for atc-comm and 1 for the customer









//debug - setcookie("summertime", $inSummerTime);








//$ics_startTime = date($format,strtotime($this->_start_event))
//$icsStart = $_SESSION['last_booked']['start_time'];



?>