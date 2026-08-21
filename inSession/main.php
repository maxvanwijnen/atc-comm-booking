<?php

?>

<div class="portalWrapper">
	<div class="portalMenu">
		<div class="accountInfo">
			<div class="accountInfoDiv"><?=$flightschool->getName()?></div>
			<div class="accountInfoDiv"><?=$flightschool->getEmail()?></div>
		</div>
		<a href="<?=$base_url?>">Home</a>
		<a href="<?=$base_url?>/book">New Booking</a>
		<a href="<?=$base_url?>/bookings">My bookings</a>
		<a href="<?=$base_url?>/account">My account</a>
	</div>
	<div class="portalContent">
		<div class="banner">
			<h1>Welcome to the booking portal</h1>
			<a href="<?=$base_url?>/logout" class="logoffButton">Log out</a>
		</div>
		<div class="content">
			<?php
				switch ($_GET['page']) {
				    case '':
				        include('inSession/list-view.php');
				        break;
				    case 'book':
				        include('inSession/form.php');
				        break;
				    case 'confirm':
				        include('inSession/bookingConfirmation.php');
				        break;
				    case 'bookings':
				        include('inSession/list-view.php');
				        break;
				    case 'account':
				        include('inSession/accountSettings.php');
				        break;
				    case 'logout':
				        include('inSession/logout.php');
				        break;
					}
			?>
		</div>
	</div>
</div>
