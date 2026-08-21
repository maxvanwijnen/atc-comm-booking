<?php
//$flightschool = new Flightschool($connect);

//print_r($flightschool);
//print_r($_SESSION);

$message = '';
if ($_SESSION['save_success'] == true) {
	$message = '<div class="statusMessageBox good">Account updated successfully</div>';
	$_SESSION['save_success'] = false;
}
?>

<?=$message?>


<form class="accountEditFormWrapper" action="inSession/scripts/saveAccount.php" method="POST">
<div class="accountEditForm">

	

		<div class="settingsColumn">
			<h3>Company Info</h3>
			<div>
				<span class="fieldName">Company name</span>
				<input type="text" name="name" value="<?=$flightschool->getName()?>">

			</div>
			<div>
				<span class="fieldName">Country</span>
				<input type="text" name="country" value="<?=$flightschool->getCountry()?>">
			</div>
			<div>
				<span class="fieldName">City</span>
				<input type="text" name="city" value="<?=$flightschool->getCity()?>">
			</div>
			<div>
				<span class="fieldName">Address</span>
				<input type="text" name="address" value="<?=$flightschool->getAddress()?>">
			</div>
			<div>
				<span class="fieldName">Phone</span>
				<input type="text" name="phone" value="<?=$flightschool->getPhone()?>">
			</div>
			<div>
				<span class="fieldName">Email</span>
				<input type="text" name="email" value="<?=$flightschool->getEmail()?>">
			</div>
		</div>
		<div class="settingsColumn">
			<h3>Contact Info</h3>
			<div>
				<span class="fieldName">Firstname</span>
				<input type="text" name="firstname" value="<?=$flightschool->getFirstName()?>">
			</div>
			<div>
				<span class="fieldName">Lastname</span>
				<input type="text" name="lastname" value="<?=$flightschool->getLastName()?>">
			</div>
		</div>


	
</div>
<input type="hidden" name="id" value="<?=$flightschool->getFlightSchoolId()?>">
<input type="submit" value="Save" class="submitButton">
</form>

