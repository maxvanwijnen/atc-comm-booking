<?php

//$ics_startTime = str_replace(':','',str_replace(' ','T',str_replace('-', '', $_SESSION['last_booked']['start_time']))).'00Z';
//$ics_endTime = str_replace(':','',str_replace(' ','T',str_replace('-', '', $_SESSION['last_booked']['end_time']))).'00Z';


$candidates_ics = '';
foreach ($candidates as $key => $candidate) {
	 $candidates_ics .= '\n'.$candidate->getName().' : '.$candidate->getDob();
 
}

$candidates_ics_atc_comm = '';
foreach ($candidates as $key => $candidate) {
	 $candidates_ics_atc_comm .= '\n'.$candidate->getName().' : '.$candidate->getDob('d-m-Y');
 
}


$tz = new DateTimeZone("Europe/Amsterdam");

//$july = new DateTime("7/1/2011");

//$test = 'hiero:'.$_SESSION['last_booked']['start_time_timestamp'];


//als de geboekte datum in zomertijd is, haal dan 2 uur af van de geselecteerde tijd, anders 1
date_default_timezone_set('Europe/Amsterdam');
$inSummerTime = date("I", $_SESSION['last_booked']['start_time_timestamp']);

if ($inSummerTime == 1) {
   $timeCorrection = 7200;
}
else if($inSummerTime == 0) 
{
   $timeCorrection = 3600;
}

//debug - setcookie("summertime", $inSummerTime);

$start_time_from_form = $_SESSION['last_booked']['start_time_timestamp'] - $timeCorrection;
$ics_startTime_new =  new DateTime('@'.$start_time_from_form, $tz); 
$ics_startTime_new->setTimezone('UTC');
$new_start_time = $ics_startTime_new->format('Ymd').'T'.$ics_startTime_new->format('His').'Z';

$end_time_from_form = $_SESSION['last_booked']['end_time_timestamp'] - $timeCorrection;
$ics_endTime_new =  new DateTime('@'.$end_time_from_form, $tz); 
$ics_endTime_new->setTimezone('UTC');
$new_end_time = $ics_endTime_new->format('Ymd').'T'.$ics_endTime_new->format('His').'Z';


$ics_startTime = date('Ymd',$_SESSION['last_booked']['start_time_timestamp']).'T'.date('His',$_SESSION['last_booked']['start_time_timestamp']).'Z';
$ics_endTime = date('Ymd',$_SESSION['last_booked']['start_time_timestamp']).'T'.date('His',$_SESSION['last_booked']['end_time_timestamp']).'Z';
$ics_timestamp = date('Ymd',time()).'T'.date('His',time()).'Z';

$filename="atc-comm-event-".time().'.ics';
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
DESCRIPTION:Kandidaten".$candidates_ics."\n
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
DESCRIPTION:Vliegschool: ".$flightschool->getName()." ".$candidates_ics_atc_comm."\n
DTSTART:".$new_start_time."\n
DTEND:".$new_end_time."\n
SUMMARY:".$flightschool->getName()." - remote examen\n
END:VEVENT\n
END:VCALENDAR";
fwrite($atcfile, $txt_atc);
fclose($atcfile);




//$ics_startTime = date($format,strtotime($this->_start_event))
//$icsStart = $_SESSION['last_booked']['start_time'];


/**EMAIL to Customer**/
      $customer_mail = new PHPMailer;
      $customer_mail->From = 'info@atc-comm.com';
      $customer_mail->FromName = 'Info';
      $customer_mail->AddAddress($flightschool->getEmail(), $flightschool->getFirstName().' '.$flightschool->getLastName());  // Add a recipient
                     // Name is optional
      $customer_mail->addAttachment('ics-temp/'.$filename);

      $customer_mail->IsHTML(true);                                  // Set email format to HTML

      $candidates_html = '';
      foreach ($candidates as $key => $candidate) {
         $candidates_html .= '
         <tr>
            <td><strong>Name</strong></td>
            <td>'.$candidate->getName().'</td>
         </tr>
         <tr>
            <td><strong>Date of Birth</strong></td>
            <td>'.$candidate->getDob().'</td>
         </tr>';
         
      }


      $customer_mail->Subject = 'Welcome to ATC-COMM';
      $customer_mail->Body    = '<div style="background:white;border:1px solid #ededed;border-radius:5px;width:94%;padding:2%;margin-bottom:20px;"><p>Dear '.$flightschool->getFirstName().' '.$flightschool->getLastName().'</p><p>Thank you for your booking<br />
      </p>
      <table>
         <tr>
            <td><strong>Starttime</strong></td><td>'.$_SESSION['last_booked']['start_time'].'</td>
         </tr>
         <tr>
            <td><strong>Endtime</strong></td><td>'.$_SESSION['last_booked']['end_time'].'</td>
         </tr>
         <tr> 
            <td><strong>Amount of exams</strong></td><td>'.$_SESSION['last_booked']['amount_exams'].'</td>
         </tr>
         <tr>
         	<td><strong>Candidates</strong></td><td></td>
         </tr>
         '.$candidates_html.'

      </table>
      <span>Please use this link to join the meeting: <a href="https://join.skype.com/invite/aU5b7zeVeAKG">https://join.skype.com/invite/aU5b7zeVeAKG</a></span>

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
      



      /**EMAIL to atc-comm**/
      $atc_mail = new PHPMailer;
      $atc_mail->From = 'info@atc-comm.com';
      $atc_mail->FromName = 'Info';
      $atc_mail->AddAddress('maxvanwijnen@gmail.com', 'Max van Wijnen');  // Add a recipient
      $atc_mail->AddAddress('info@atc-comm.com', 'Richard Meinders');  // Add a recipient
      
      $atc_mail->addAttachment('ics-temp/'.$filename_atc);
                     // Name is optional

      $atc_mail->IsHTML(true);                                  // Set email format to HTML


      $candidates_html = '';
      foreach ($candidates as $key => $candidate) {
         $candidates_html .= '
         <tr>
            <td><strong>Naam</strong></td>
            <td>'.$candidate->getName().'</td>
         </tr>
         <tr>
            <td><strong>Geboortedatum</strong></td>
            <td>'.$candidate->getDob('d-m-Y').'</td>
         </tr>';
         
      }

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
            <td><strong>Starttijd</strong></td><td>'.$_SESSION['last_booked']['start_time'].'</td>
         </tr>
         <tr>
            <td><strong>Eindtijd</strong></td><td>'.$_SESSION['last_booked']['end_time'].'</td>
         </tr>
         <tr> 
            <td><strong>Aantal examens</strong></td><td>'.$_SESSION['last_booked']['amount_exams'].'</td>
         </tr>
         <tr>
            <td><strong>Kandidaten</strong></td><td></td>
         </tr>
         '.$candidates_html.'
      </table>';
      $atc_mail->AltBody = '';

      if(!$atc_mail->Send()) {
         echo 'Message could not be sent.';
         echo 'Mailer Error: ' . $customer_mail->ErrorInfo;
         exit;
      }
?>