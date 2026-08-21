<?php

// Debug: Write to file for easier debugging
file_put_contents('/tmp/register_debug.log', "=== " . date('Y-m-d H:i:s') . " ===\n", FILE_APPEND);
file_put_contents('/tmp/register_debug.log', "POST data: " . print_r($_POST, true) . "\n", FILE_APPEND);

try {
	error_log("Register script called. POST data: " . print_r($_POST, true));

	if (!isset($_POST['register'])) {
		error_log("Register script called without register POST parameter");
		$_SESSION['message_account'] = 'Registration form not submitted correctly';
		$_SESSION['good_bad_message'] = 'bad';
		header('Location:'.$base_url.'/register');
		exit;
	}

	// Check required fields
	$requiredFields = ['email', 'password', 'password2', 'accountType'];
	foreach ($requiredFields as $field) {
		if (empty($_POST[$field])) {
			throw new Exception("Required field '$field' is missing");
		}
	}

	$validator = new FormValidator($connect);
	$validator->validateEmail($_POST['email']);
	$validator->availableAccount($_POST['email']);
	$validator->validatePassword($_POST['password'],$_POST['password2']);

	// Validate based on account type
	$accountType = $_POST['accountType'];

	// Common required fields for both account types
	$commonRequiredFields = ['firstName', 'lastName', 'phone', 'country', 'address', 'city'];
	foreach ($commonRequiredFields as $field) {
		if (empty($_POST[$field])) {
			throw new Exception("Field '" . ucfirst($field) . "' is required");
		}
	}

	if ($accountType === 'fto') {
		// FTO specific validation
		if (empty($_POST['name'])) {
			throw new Exception("Company name is required for FTO accounts");
		}
		$validator->validateName($_POST['name']);
		$validator->validateName($_POST['firstName']);
		$validator->validateName($_POST['lastName']);
	} elseif ($accountType === 'student') {
		// Student specific validation
		if (empty($_POST['dob'])) {
			throw new Exception("Date of birth is required for student accounts");
		}
		if (empty($_POST['licenseCountry'])) {
			throw new Exception("Country of license registration is required for student accounts");
		}
		$validator->validateName($_POST['firstName']);
		$validator->validateName($_POST['lastName']);
	} else {
		throw new Exception("Invalid account type specified");
	}

	if (!empty($validator->getErrorMessages())) {
		$errors = $validator->getErrorMessages();
		$errorString = implode(', ', $errors);
		throw new Exception("Validation failed: " . $errorString);
	}

if ($accountType === 'fto') {
		// FTO Registration
		error_log("Starting FTO registration for: " . $_POST['email']);
		$flightschool = new Flightschool($connect);
		$flightschool->setName($_POST['name']);
		$flightschool->setEmail($_POST['email']);
		$flightschool->setPhone($_POST['phone']);
		$flightschool->setAddress($_POST['address']);
		$flightschool->setCity($_POST['city']);
		$flightschool->setCountry($_POST['country']);
		$flightschool->setFirstName($_POST['firstName']);
		$flightschool->setLastName($_POST['lastName']);
		$flightschool->setPassword(md5($_POST['password']));
		$flightschool->setActive(0);
		$flightschool->setAccountType('fto');

		if ($flightschool->insertToDB()) {
			error_log("FTO Registration successful, redirecting to successful page");
			$_SESSION['message_account'] = 'Registration successful! Please check your email for activation link.';
			$_SESSION['good_bad_message'] = 'good';
			header('Location:'.$base_url.'/successful');
			exit;
		} else {
			throw new Exception('Failed to create FTO account in database');
		}
	} else {
		// Student Registration
		error_log("Starting student registration for: " . $_POST['email']);
		$flightschool = new Flightschool($connect);
		$flightschool->setName($_POST['firstName'] . ' ' . $_POST['lastName']);
		$flightschool->setEmail($_POST['email']);
		$flightschool->setPhone($_POST['phone']);
		$flightschool->setAddress($_POST['address']);
		$flightschool->setCity($_POST['city']);
		$flightschool->setCountry($_POST['country']);
		$flightschool->setFirstName($_POST['firstName']);
		$flightschool->setLastName($_POST['lastName']);
		$flightschool->setPassword(md5($_POST['password']));
		$flightschool->setActive(0);
		$flightschool->setAccountType('student');
		$flightschool->setZipCode($_POST['zipCode'] ?? '');

		if ($flightschool->insertToDB()) {
			$flightSchoolId = $flightschool->getFlightSchoolId();
			if (empty($flightSchoolId)) {
				throw new Exception('Student account created without a valid flight school id');
			}

			$studentCustomerInsert = $connect->prepare('INSERT INTO flight_school_customers SET first_name = ?, last_name = ?, dob = ?, address = ?, city = ?, country_lic_reg = ?, flight_school_id = ?, event_id = ?');
			$studentCustomerCreated = $studentCustomerInsert->execute(array(
				$_POST['firstName'],
				$_POST['lastName'],
				$_POST['dob'],
				$_POST['address'],
				$_POST['city'],
				$_POST['licenseCountry'],
				$flightSchoolId,
				0
			));

			if (!$studentCustomerCreated) {
				$errorInfo = $studentCustomerInsert->errorInfo();
				throw new Exception('Failed to create student customer record in database: ' . ($errorInfo[2] ?? 'Unknown SQL error'));
			}

			error_log("Student Registration successful, redirecting to successful page");
			$_SESSION['message_account'] = 'Registration successful! Please check your email for activation link.';
			$_SESSION['good_bad_message'] = 'good';
			header('Location:'.$base_url.'/successful');
			exit;
		} else {
			throw new Exception('Failed to create student account in database');
		}
	}

} catch (Exception $e) {
	error_log("Registration error: " . $e->getMessage());
	$_SESSION['message_account'] = 'Registration failed: ' . $e->getMessage();
	$_SESSION['good_bad_message'] = 'bad';
	header('Location:'.$base_url.'/register');
	exit;
}
?>