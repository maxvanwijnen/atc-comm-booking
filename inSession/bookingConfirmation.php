<?php

?>
<style type="text/css">
	
	.buttonWrapper {
		width:100%;
		display: flex;
		flex-wrap: wrap;
		justify-content: space-between;
		flex-direction: row;
		margin-top:50px;

	}
	.optionDialog{
		
	    box-sizing: border-box;
	    padding: 20px;
	    text-align: center;
	    text-decoration: none;
	    border: 1px solid #e2e2e2;
	    border-radius: 15px;

	}
	.optionDialog span {
		display: block;
		font-weight: bold;
		color:#676767;
		margin-top:15px;
		font-size: 1.5em;
	}
	.optionDialog img {
		width: 60px;
	}
	.label {
		font-weight: bold;
	}

</style>
<div class="wrapper">
	<h2>Your booking was processed succesfully</h2>
	<p>We have send you an e-mail with all the required information.</p>	
	<div class="buttonWrapper">	
	<a class="optionDialog" href="<?=$base_url?>/bookings">
		<img src="<?=$base_url?>/images/icon_calendar.png" alt="overview">
		<span>Review your bookings</span>
		
	</a>
	<a class="optionDialog" href="<?=$base_url?>/book">
		<img src="<?=$base_url?>/images/icon_plus.png" alt="overview">
		<span>Create a new booking</span>
		
	</a>
	</div>
	
</div>