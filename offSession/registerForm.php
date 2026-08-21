<?php
// Only process registration if form is submitted
if (isset($_POST['register'])) {
	require('offSession/scripts/register.php');
}


$formFields = array();
$formFields['email'] = '';
$formFields['password'] = '';
$formFields['name'] = '';
$formFields['phone'] = '';
$formFields['country'] = '';
$formFields['city'] = '';
$formFields['address'] = '';
$formFields['firstName'] = '';
$formFields['lastName'] = '';
$formFields['dob'] = '';
$formFields['licenseCountry'] = '';

//$_POST['email'] = (!empty($_POST['email'])) ? $_POST['email'] : '';


foreach ($formFields as $key => $value) {

	//preset values if an error has occured somewhere
	$_POST[$key] = (!empty($_POST[$key])) ? $_POST[$key] : '';

	//set errors
	$errors[$key] = (!empty($errors[$key])) ? $errors[$key] : '';
}

?>
	
	<div class="loginWrapper">
		<div class="registerLayout">
			<div class="loginFormWrapper">
				<form action="<?=$base_url?>/register" method="POST" class="registerForm" novalidate>
					<!-- Step 1: Account Type -->
					<div id="step1" class="step-content" style="display: block;">
						<h2>Create an account</h2>
						<div class="createAccountText">Already have an account?<a href="<?=$base_url?>"> Please login here</a></div>
						
						<h3>Select Account Type</h3>
						<div class="account-type-options">
							<label class="account-type-option">
								<input type="radio" name="accountType" value="fto">
								<span class="radio-label">Flight Training Organization</span>
							</label>
							<label class="account-type-option">
								<input type="radio" name="accountType" value="student">
								<span class="radio-label">Student Account</span>
							</label>
						</div>
						
						<div class="step-navigation">
							<button type="button" class="btn-next btn-primary">Next</button>
						</div>
					</div>
					
					<!-- Step 2: Login Details -->
					<div id="step2" class="step-content" style="display: none;">
						<h3>Login Details</h3>
						<label>Email*</label>
						<label class="errorMessage"><?= $errors['email'] ?? '' ?></label>
						<input type="email" name="email" placeholder="me@example.com" value="<?= $_POST['email'] ?? '' ?>">
						
						<label>Password*</label>
						<label class="errorMessage"><?= $errors['password'] ?? '' ?></label>
						<input type="password" name="password" placeholder="Password">
						<div class="password-requirements" id="passwordRequirements"></div>
						
						<label>Confirm Password*</label>
						<label class="errorMessage"><?= $errors['password2'] ?? '' ?></label>
						<input type="password" name="password2" placeholder="Type password again">
						<div class="password-match" id="passwordMatch"></div>
						
						<div class="step-navigation">
							<button type="button" class="btn-prev btn-secondary">Previous</button>
							<button type="button" class="btn-next btn-primary">Next</button>
						</div>
					</div>
					
					<!-- Step 3: Personal Info -->
					<div id="step3" class="step-content" style="display: none;">
						<!-- FTO Registration Fields -->
						<div id="fto-fields" style="display: none;">
							<h3>Flight Training Organization Information</h3>
							<div class="fields-section">
								<div class="fields-section-label">Company Information</div>
								<div class="contactRegisterWrapper">
									<div class="field-group">
										<label>Company Name*</label>
										<input type="text" name="name" placeholder="Company name" value="<?= $_POST['name'] ?? '' ?>">
									</div>
								</div>
							</div>
							<div class="fields-section">
								<div class="fields-section-label">Contact Person</div>
								<div class="contactRegisterWrapper">
									<div class="field-group">
										<label>Your Firstname*</label>
										<input type="text" name="firstName" placeholder="First name" value="<?= $_POST['firstName'] ?? '' ?>" >
									</div>
									<div class="field-group">
										<label>Your Lastname*</label>
										<input type="text" name="lastName" placeholder="Last name" value="<?= $_POST['lastName'] ?? '' ?>" >
									</div>
								</div>
							</div>
						</div>
						
						<!-- Student Registration Fields -->
						<div id="student-fields" style="display: none;">
							<h3>Student Information</h3>
							<div class="fields-section">
								<div class="fields-section-label">Personal Details</div>
								<div class="contactRegisterWrapper">
									<div class="field-group">
										<label>Your Firstname*</label>
										<input type="text" name="firstName" placeholder="First name" value="<?= $_POST['firstName'] ?? '' ?>" >
									</div>
									<div class="field-group">
										<label>Your Lastname*</label>
										<input type="text" name="lastName" placeholder="Last name" value="<?= $_POST['lastName'] ?? '' ?>" >
									</div>
									<div class="field-group">
										<label>Date of birth*</label>
										<input type="date" name="dob" value="<?= $_POST['dob'] ?? '' ?>" >
									</div>
								</div>
							</div>
							<div class="fields-section">
								<div class="fields-section-label">License Information</div>
								<div class="contactRegisterWrapper">
									<div class="field-group">
										<label>Country of license registration*</label>
										<input type="text" name="licenseCountry" placeholder="Country of license" value="<?= $_POST['licenseCountry'] ?? '' ?>" >
									</div>
								</div>
							</div>
						</div>
						
						<!-- Common Fields for Both Account Types -->
						<div id="common-fields" style="display: none;">
							<div class="fields-section">
								<div class="fields-section-label">Contact Information</div>
								<div class="contactRegisterWrapper">
									<div class="field-group">
										<label>Telephone*</label>
										<input type="tel" name="phone" placeholder="Telephone number" value="<?= $_POST['phone'] ?? '' ?>" >
									</div>
									<div class="field-group">
										<label>Country*</label>
										<input type="text" name="country" placeholder="Country" value="<?= $_POST['country'] ?? '' ?>" >
									</div>
								</div>
							</div>
							<div class="fields-section">
								<div class="fields-section-label">Address Information</div>
								<div class="contactRegisterWrapper">
									<div class="field-group">
										<label>Address*</label>
										<input type="text" name="address" placeholder="Street address" value="<?= $_POST['address'] ?? '' ?>" >
									</div>
									<div class="field-group">
										<label>City*</label>
										<input type="text" name="city" placeholder="City" value="<?= $_POST['city'] ?? '' ?>" >
									</div>
								</div>
							</div>
						</div>
						
						<div class="step-navigation">
							<button type="button" class="btn-prev btn-secondary">Previous</button>
							<button type="submit" name="register" value="1" class="btn-primary">Register</button>
						</div>
					</div>
				</form>
			</div>
			
			<!-- Summary Panel -->
			<div class="summary-panel">
				<div class="summary-header">
					<span class="summary-title">Your Registration</span>
				</div>
				<div class="summary-steps">
					<div class="summary-step-indicator current">
						<span class="summary-step-dot">1</span>
						<span class="summary-step-name">Account Type</span>
					</div>
					<div class="summary-step-indicator upcoming">
						<span class="summary-step-dot">2</span>
						<span class="summary-step-name">Login Details</span>
					</div>
					<div class="summary-step-indicator upcoming">
						<span class="summary-step-dot">3</span>
						<span class="summary-step-name">Personal Info</span>
					</div>
				</div>
				<div class="summary-data"></div>
				<p class="summary-empty">Select an account type to get started.</p>
			</div>
		</div>
	</div>

	<!-- External CSS -->
	<link rel="stylesheet" href="<?=$base_url?>/assets/css/register-form.css?v=<?= time() ?>">


	<!-- Inject PHP data for JavaScript -->
	<script>
		window.phpErrors = <?= json_encode($errors) ?>;
		window.phpPost = <?= json_encode($_POST) ?>;
		window.baseUrl = '<?= $base_url ?>';
	</script>

	<!-- Simplified Registration Form without JSX -->
	<script>
		// Simple registration form without React to avoid Babel issues
		function initRegistrationForm() {
			const form = document.querySelector('.registerForm');
			if (!form) return;
			const passwordInput = form.querySelector('input[name="password"]');
			const password2Input = form.querySelector('input[name="password2"]');
			const emailInput = form.querySelector('input[name="email"]');
			const passwordRequirements = document.getElementById('passwordRequirements');
			const passwordMatch = document.getElementById('passwordMatch');
			const step2NextButton = document.querySelector('#step2 .btn-next');
			
			const currentStep = 1;
			const accountType = '';
			const formData = {
				email: '', password: '', password2: '', name: '', phone: '',
				country: '', city: '', address: '', zipCode: '', firstName: '', lastName: '', dob: ''
			};
			
			function setSectionInputsDisabled(sectionId, disabled) {
				const section = document.getElementById(sectionId);
				if (!section) return;
				section.querySelectorAll('input, select, textarea').forEach(input => {
					input.disabled = disabled;
				});
			}
			
			function getEnabledInputByName(name) {
				return form.querySelector(`input[name="${name}"]:not([disabled])`);
			}

			function validatePasswordValue(password) {
				const requirements = {
					length: password.length >= 8,
					hasSpecial: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
				};

				return {
					isValid: requirements.length && requirements.hasSpecial,
					requirements
				};
			}

			function canProceedFromStep2() {
				const passwordValidation = validatePasswordValue(passwordInput ? passwordInput.value : '');
				const passwordsMatch = passwordInput && password2Input && passwordInput.value === password2Input.value;
				return !!(emailInput && emailInput.value.trim() && passwordInput && passwordInput.value && password2Input && password2Input.value && passwordValidation.isValid && passwordsMatch);
			}

			function renderPasswordValidation() {
				if (!passwordInput || !password2Input) {
					return;
				}

				const passwordValue = passwordInput.value;
				const password2Value = password2Input.value;
				const passwordValidation = validatePasswordValue(passwordValue);
				const passwordsMatch = passwordValue !== '' && password2Value !== '' && passwordValue === password2Value;

				if (passwordRequirements) {
					if (passwordValue) {
						passwordRequirements.innerHTML = `
							<div class="requirement ${passwordValidation.requirements.length ? 'valid' : 'invalid'}">${passwordValidation.requirements.length ? '✓' : '◦'} Minimum 8 characters</div>
							<div class="requirement ${passwordValidation.requirements.hasSpecial ? 'valid' : 'invalid'}">${passwordValidation.requirements.hasSpecial ? '✓' : '◦'} Minimum 1 special character (! @ $ ? etc.)</div>
						`;
					} else {
						passwordRequirements.innerHTML = '';
					}
				}

				if (passwordMatch) {
					if (password2Value) {
						passwordMatch.className = `password-match ${passwordsMatch ? 'valid' : 'invalid'}`;
						passwordMatch.textContent = passwordsMatch ? '✓ Passwords match' : '◦ Passwords do not match';
					} else {
						passwordMatch.className = 'password-match';
						passwordMatch.textContent = '';
					}
				}

				if (step2NextButton) {
					step2NextButton.disabled = !canProceedFromStep2();
				}
			}
			
			// Pre-fill data from PHP if available
			if (window.phpPost) {
				Object.assign(formData, window.phpPost);
			}
			
			// Handle account type selection
			const accountTypeRadios = document.querySelectorAll('input[name="accountType"]');
			accountTypeRadios.forEach(radio => {
				radio.addEventListener('change', function() {
					if (this.value) {
						// Show step 2
						document.getElementById('step1').style.display = 'none';
						document.getElementById('step2').style.display = 'block';
						
						// Update progress indicators to step 2
						updateProgressIndicators(2);
						
						// Update summary panel
						updateSummaryPanel(2, this.value);
					}
				});
			});
			
			// Function to update progress indicators
			function updateProgressIndicators(stepNumber) {
				const indicators = document.querySelectorAll('.summary-step-indicator');
				indicators.forEach((indicator, index) => {
					indicator.classList.remove('current', 'done', 'upcoming');
					const dot = indicator.querySelector('.summary-step-dot');
					
					if (index + 1 < stepNumber) {
						indicator.classList.add('done');
						dot.textContent = '✓';
					} else if (index + 1 === stepNumber) {
						indicator.classList.add('current');
						dot.textContent = index + 1;
					} else {
						indicator.classList.add('upcoming');
						dot.textContent = index + 1;
					}
				});
			}
			
			// Function to update summary panel content
			function updateSummaryPanel(stepNumber, accountType) {
				const emptyMessage = document.querySelector('.summary-empty');
				if (emptyMessage) {
					emptyMessage.style.display = stepNumber === 1 ? 'block' : 'none';
				}
				
				// Always update summary data based on current form data
				const summaryData = document.querySelector('.summary-data');
				if (summaryData) {
					updateSummaryContent(accountType);
				}
			}
			
			// Function to update summary content with current form data
			function updateSummaryContent(accountType) {
				const summaryData = document.querySelector('.summary-data');
				if (!summaryData) return;
				
				let summaryHTML = '';
				
				// Account Type section
				if (accountType) {
					summaryHTML += `
						<div class="summary-section">
							<span class="summary-section-title">Account Type</span>
							<div class="summary-row">
								<span class="summary-key">Type</span>
								<span class="summary-value">${accountType === 'fto' ? 'Flight Training Organization' : 'Student'}</span>
							</div>
						</div>
					`;
				}
				
				// Login section
				const email = form.querySelector('input[name="email"]')?.value;
				if (email) {
					summaryHTML += `
						<div class="summary-section">
							<span class="summary-section-title">Login</span>
							<div class="summary-row">
								<span class="summary-key">Email</span>
								<span class="summary-value">${email}</span>
							</div>
						</div>
					`;
				}
				
				// Company/Personal section
				if (accountType === 'fto') {
					const companyName = form.querySelector('input[name="name"]')?.value;
					const firstName = getEnabledInputByName('firstName')?.value;
					const lastName = getEnabledInputByName('lastName')?.value;
					
					if (companyName || firstName || lastName) {
						summaryHTML += `
							<div class="summary-section">
								<span class="summary-section-title">Company Details</span>
								${companyName ? `
									<div class="summary-row">
										<span class="summary-key">Company</span>
										<span class="summary-value">${companyName}</span>
									</div>
								` : ''}
								${firstName ? `
									<div class="summary-row">
										<span class="summary-key">First name</span>
										<span class="summary-value">${firstName}</span>
									</div>
								` : ''}
								${lastName ? `
									<div class="summary-row">
										<span class="summary-key">Last name</span>
										<span class="summary-value">${lastName}</span>
									</div>
								` : ''}
							</div>
						`;
					}
				} else if (accountType === 'student') {
					const firstName = getEnabledInputByName('firstName')?.value;
					const lastName = getEnabledInputByName('lastName')?.value;
					const dob = form.querySelector('input[name="dob"]')?.value;
					const licenseCountry = form.querySelector('input[name="licenseCountry"]')?.value;
					
					if (firstName || lastName || dob || licenseCountry) {
						summaryHTML += `
							<div class="summary-section">
								<span class="summary-section-title">Personal Details</span>
								${firstName ? `
									<div class="summary-row">
										<span class="summary-key">First name</span>
										<span class="summary-value">${firstName}</span>
									</div>
								` : ''}
								${lastName ? `
									<div class="summary-row">
										<span class="summary-key">Last name</span>
										<span class="summary-value">${lastName}</span>
									</div>
								` : ''}
								${dob ? `
									<div class="summary-row">
										<span class="summary-key">Date of birth</span>
										<span class="summary-value">${dob}</span>
									</div>
								` : ''}
								${licenseCountry ? `
									<div class="summary-row">
										<span class="summary-key">License Country</span>
										<span class="summary-value">${licenseCountry}</span>
									</div>
								` : ''}
							</div>
						`;
					}
				}
				
				// Contact section
				const phone = form.querySelector('input[name="phone"]')?.value;
				const country = form.querySelector('input[name="country"]')?.value;
				const city = form.querySelector('input[name="city"]')?.value;
				const address = form.querySelector('input[name="address"]')?.value;
				
				if (phone || country || city || address) {
					summaryHTML += `
						<div class="summary-section">
							<span class="summary-section-title">Contact Information</span>
							${phone ? `
								<div class="summary-row">
									<span class="summary-key">Phone</span>
									<span class="summary-value">${phone}</span>
								</div>
							` : ''}
							${address ? `
								<div class="summary-row">
									<span class="summary-key">Address</span>
									<span class="summary-value">${address}</span>
								</div>
							` : ''}
							${city ? `
								<div class="summary-row">
									<span class="summary-key">City</span>
									<span class="summary-value">${city}</span>
								</div>
							` : ''}
							${country ? `
								<div class="summary-row">
									<span class="summary-key">Country</span>
									<span class="summary-value">${country}</span>
								</div>
							` : ''}
						</div>
					`;
				}
				
				summaryData.innerHTML = summaryHTML;
			}
			
			// Add live update listeners to all form fields
			function addLiveUpdateListeners() {
				const inputs = form.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], input[type="password"]');
				inputs.forEach(input => {
					input.addEventListener('input', function() {
						const accountType = document.querySelector('input[name="accountType"]:checked')?.value;
						const currentStep = document.querySelector('.step-content:not([style*="display: none"])');
						const stepNumber = currentStep ? parseInt(currentStep.id.replace('step', '')) : 1;
						updateSummaryContent(accountType);
						renderPasswordValidation();
					});
				});
			}
			
			// Handle navigation
			const nextButtons = document.querySelectorAll('.btn-next');
			nextButtons.forEach(button => {
				button.addEventListener('click', function() {
					const currentStep = this.closest('.step-content');
					if (currentStep && currentStep.id === 'step2' && !canProceedFromStep2()) {
						renderPasswordValidation();
						if (emailInput && !emailInput.value.trim()) {
							emailInput.focus();
						} else if (passwordInput && !passwordInput.value.trim()) {
							passwordInput.focus();
						} else {
							password2Input?.focus();
						}
						return;
					}
					const nextStep = currentStep.nextElementSibling;
					if (nextStep && nextStep.classList.contains('step-content')) {
						currentStep.style.display = 'none';
						nextStep.style.display = 'block';
						
						// Update progress indicators
						const stepNumber = parseInt(nextStep.id.replace('step', ''));
						updateProgressIndicators(stepNumber);
						
						// Update summary panel
						const accountType = document.querySelector('input[name="accountType"]:checked')?.value;
						updateSummaryPanel(stepNumber, accountType);
						
						// If moving to step 3, show appropriate fields based on account type
						if (nextStep.id === 'step3') {
							showAccountTypeFields();
						}
					}
				});
			});
			
			// Function to show appropriate fields based on account type
			function showAccountTypeFields() {
				const selectedAccountType = document.querySelector('input[name="accountType"]:checked');
				if (!selectedAccountType) return;
				
				const accountType = selectedAccountType.value;
				
				// Hide all field sections first
				document.getElementById('fto-fields').style.display = 'none';
				document.getElementById('student-fields').style.display = 'none';
				document.getElementById('common-fields').style.display = 'none';
				setSectionInputsDisabled('fto-fields', true);
				setSectionInputsDisabled('student-fields', true);
				setSectionInputsDisabled('common-fields', true);
				
				// Show fields based on account type
				if (accountType === 'fto') {
					document.getElementById('fto-fields').style.display = 'block';
					document.getElementById('common-fields').style.display = 'block';
					setSectionInputsDisabled('fto-fields', false);
					setSectionInputsDisabled('common-fields', false);
				} else if (accountType === 'student') {
					document.getElementById('student-fields').style.display = 'block';
					document.getElementById('common-fields').style.display = 'block';
					setSectionInputsDisabled('student-fields', false);
					setSectionInputsDisabled('common-fields', false);
				}
			}
			
			// Add form submit validation
			function addFormValidation() {
				form.addEventListener('submit', function(e) {
					const accountType = document.querySelector('input[name="accountType"]:checked');
					
					if (!accountType) {
						e.preventDefault();
						alert('Please select an account type');
						return;
					}
					
					// Common required fields for both account types
					const commonFields = ['firstName', 'lastName', 'phone', 'country', 'address', 'city'];
					for (const field of commonFields) {
						const input = getEnabledInputByName(field);
						if (!input || !input.value.trim()) {
							e.preventDefault();
							alert(`Please fill in the ${field.replace(/([A-Z])/g, ' $1').toLowerCase()} field`);
							input?.focus();
							return;
						}
					}
					
					// Account type specific validation
					if (accountType.value === 'fto') {
						const nameInput = form.querySelector('input[name="name"]');
						if (!nameInput || !nameInput.value.trim()) {
							e.preventDefault();
							alert('Please fill in the company name field');
							nameInput?.focus();
							return;
						}
					} else if (accountType.value === 'student') {
						const dobInput = form.querySelector('input[name="dob"]');
						if (!dobInput || !dobInput.value.trim()) {
							e.preventDefault();
							alert('Please fill in the date of birth field');
							dobInput?.focus();
							return;
						}
						const licenseInput = form.querySelector('input[name="licenseCountry"]');
						if (!licenseInput || !licenseInput.value.trim()) {
							e.preventDefault();
							alert('Please fill in the country of license registration field');
							licenseInput?.focus();
							return;
						}
					}
					
					// Email validation
					const emailInput = form.querySelector('input[name="email"]');
					if (!emailInput || !emailInput.value.trim()) {
						e.preventDefault();
						alert('Please fill in the email field');
						emailInput?.focus();
						return;
					}
					
					// Password validation
					const passwordInput = form.querySelector('input[name="password"]');
					const password2Input = form.querySelector('input[name="password2"]');
					if (!passwordInput || !passwordInput.value.trim()) {
						e.preventDefault();
						alert('Please fill in the password field');
						passwordInput?.focus();
						return;
					}
					
					if (!password2Input || !password2Input.value.trim()) {
						e.preventDefault();
						alert('Please fill in the confirm password field');
						password2Input?.focus();
						return;
					}

					const passwordValidation = validatePasswordValue(passwordInput.value);
					if (!passwordValidation.requirements.length) {
						e.preventDefault();
						alert('Password must contain at least 8 characters');
						passwordInput.focus();
						return;
					}

					if (!passwordValidation.requirements.hasSpecial) {
						e.preventDefault();
						alert('Password must contain at least 1 special character');
						passwordInput.focus();
						return;
					}
					
					if (passwordInput.value !== password2Input.value) {
						e.preventDefault();
						alert('Passwords do not match');
						password2Input.focus();
						return;
					}
				});
			}
			
			const prevButtons = document.querySelectorAll('.btn-prev');
			prevButtons.forEach(button => {
				button.addEventListener('click', function() {
					const currentStep = this.closest('.step-content');
					const prevStep = currentStep.previousElementSibling;
					if (prevStep && prevStep.classList.contains('step-content')) {
						currentStep.style.display = 'none';
						prevStep.style.display = 'block';
						
						// Update progress indicators
						const stepNumber = parseInt(prevStep.id.replace('step', ''));
						updateProgressIndicators(stepNumber);
						
						// Update summary panel
						const accountType = document.querySelector('input[name="accountType"]:checked')?.value;
						updateSummaryPanel(stepNumber, accountType);
					}
				});
			});
			
			setSectionInputsDisabled('fto-fields', true);
			setSectionInputsDisabled('student-fields', true);
			setSectionInputsDisabled('common-fields', true);
			if (document.querySelector('input[name="accountType"]:checked')) {
				showAccountTypeFields();
			}
			
			// Add live update listeners to form fields
			addLiveUpdateListeners();
			renderPasswordValidation();
			
			// Add form validation
			addFormValidation();
		}
		
		// Initialize when DOM is ready
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', initRegistrationForm);
		} else {
			initRegistrationForm();
		}
	</script>



