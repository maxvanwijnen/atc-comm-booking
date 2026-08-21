import { useState, useEffect } from 'react';
import { createRoot } from 'react-dom/client';

// Password validation functions
function validatePassword(password) {
	const requirements = {
		length: password.length >= 8,
		hasNumber: /\d/.test(password),
		hasSpecial: /[!@#$%^&*(),.?":{}|<>]/.test(password)
	};
	
	return {
		isValid: requirements.length && requirements.hasNumber && requirements.hasSpecial,
		requirements
	};
}

function getPasswordStrengthText(password) {
	const validation = validatePassword(password);
	const messages = [];
	
	if (!validation.requirements.length) {
		messages.push('minimaal 8 karakters');
	}
	if (!validation.requirements.hasNumber) {
		messages.push('minimaal 1 cijfer');
	}
	if (!validation.requirements.hasSpecial) {
		messages.push('minimaal 1 leesteken');
	}
	
	return messages;
}

// Reusable Field component for step 3
const Field = ({ label, name, placeholder, required, formData, onChange, errors, type = 'text' }) => (
	<div className="field-group" key={name}>
		<label>{label}{required && <span className="required-star">*</span>}</label>
		<input
			type={type}
			name={name}
			placeholder={placeholder}
			value={formData[name] || ''}
			onChange={(e) => onChange(name, e.target.value)}
			required={required}
		/>
		{errors[name] && <span className="errorMessage">{errors[name]}</span>}
	</div>
);

// Step 1: Account Type Selection
function Step1AccountType({ accountType, onChange }) {
	return (
		<div className="step-content">
			<h2>Create an account</h2>
			<div className="createAccountText">Already have an account?<a href={window.baseUrl || '/'} > Please login here</a></div>
			
			<h3>Select Account Type</h3>
			<div className="account-type-options">
				<label className="account-type-option">
					<input
						type="radio"
						name="accountType"
						value="fto"
						checked={accountType === 'fto'}
						onChange={() => onChange('fto')}
					/>
					<span className="radio-label">Flight Training Organization</span>
				</label>
				<label className="account-type-option">
					<input
						type="radio"
						name="accountType"
						value="student"
						checked={accountType === 'student'}
						onChange={() => onChange('student')}
					/>
					<span className="radio-label">Student Account</span>
				</label>
			</div>
		</div>
	);
}

// Step 2: Email and Password
function Step2LoginDetails({ formData, onChange, errors }) {
	const passwordValidation = validatePassword(formData.password);
	const passwordStrength = getPasswordStrengthText(formData.password);
	const passwordsMatch = formData.password === formData.password2;
	
	return (
		<div className="step-content">
			<h3>Login Details</h3>
			<label>Email*</label>
			<label className="errorMessage">{errors.email}</label>
			<input
				type="email"
				name="email"
				placeholder="me@example.com"
				value={formData.email}
				onChange={(e) => onChange('email', e.target.value)}
			/>
			<label>Password*</label>
			<label className="errorMessage">{errors.password}</label>
			<input
				type="password"
				name="password"
				placeholder="Password"
				value={formData.password}
				onChange={(e) => onChange('password', e.target.value)}
			/>
			{formData.password && (
				<div className="password-requirements">
					<div className={`requirement ${passwordValidation.requirements.length ? 'valid' : 'invalid'}`}>
						{passwordValidation.requirements.length ? '✓' : '◦'} Minimum 8 characters
					</div>
					<div className={`requirement ${passwordValidation.requirements.hasNumber ? 'valid' : 'invalid'}`}>
						{passwordValidation.requirements.hasNumber ? '✓' : '◦'} Minimum 1 number
					</div>
					<div className={`requirement ${passwordValidation.requirements.hasSpecial ? 'valid' : 'invalid'}`}>
						{passwordValidation.requirements.hasSpecial ? '✓' : '◦'} Minimum 1 special character (!@#$%^&* etc.)
					</div>
				</div>
			)}
			<label>Confirm Password*</label>
			<label className="errorMessage">{errors.password2}</label>
			<input
				type="password"
				name="password2"
				placeholder="Type password again"
				value={formData.password2}
				onChange={(e) => onChange('password2', e.target.value)}
			/>
			{formData.password2 && (
				<div className={`password-match ${passwordsMatch ? 'valid' : 'invalid'}`}>
					{passwordsMatch ? '✓ Passwords match' : '◦ Passwords do not match'}
				</div>
			)}
		</div>
	);
}

// Step 3: FTO Fields
function Step3FTOFields({ formData, onChange, errors }) {
	return (
		<div className="step-content">
			<h3>Flight Training Organization Information</h3>
			<div className="fields-section">
				<div className="fields-section-label">Company</div>
				<div className="contactRegisterWrapper">
					<Field label="Company Name" name="name" placeholder="My Company" required={true} formData={formData} onChange={onChange} errors={errors} />
					<Field label="Telephone" name="phone" placeholder="0031 612345678" formData={formData} onChange={onChange} errors={errors} />
				</div>
			</div>
			<div className="fields-section">
				<div className="fields-section-label">Address</div>
				<div className="contactRegisterWrapper">
					<Field label="Address" name="address" placeholder="Street address" formData={formData} onChange={onChange} errors={errors} />
					<Field label="City" name="city" placeholder="Amsterdam" formData={formData} onChange={onChange} errors={errors} />
					<Field label="Country" name="country" placeholder="Netherlands" formData={formData} onChange={onChange} errors={errors} />
				</div>
			</div>
			<div className="fields-section">
				<div className="fields-section-label">Contact Person</div>
				<div className="contactRegisterWrapper">
					<Field label="First Name" name="firstName" placeholder="First name" formData={formData} onChange={onChange} errors={errors} />
					<Field label="Last Name" name="lastName" placeholder="Last name" formData={formData} onChange={onChange} errors={errors} />
				</div>
			</div>
		</div>
	);
}

// Step 3: Student Fields
function Step3StudentFields({ formData, onChange, errors }) {
	return (
		<div className="step-content">
			<h3>Student Information</h3>
			<div className="fields-section">
				<div className="fields-section-label">Personal Details</div>
				<div className="contactRegisterWrapper">
					<Field label="First Name" name="firstName" placeholder="First name" required={true} formData={formData} onChange={onChange} errors={errors} />
					<Field label="Last Name" name="lastName" placeholder="Last name" required={true} formData={formData} onChange={onChange} errors={errors} />
					<Field label="Telephone" name="phone" placeholder="0031 612345678" required={true} formData={formData} onChange={onChange} errors={errors} />
				</div>
			</div>
			<div className="fields-section">
				<div className="fields-section-label">Address</div>
				<div className="contactRegisterWrapper">
					<Field label="Street Address" name="address" placeholder="Street address" required={true} formData={formData} onChange={onChange} errors={errors} />
					<Field label="Zip Code" name="zipCode" placeholder="1234 AB" required={true} formData={formData} onChange={onChange} errors={errors} />
					<Field label="City" name="city" placeholder="Amsterdam" required={true} formData={formData} onChange={onChange} errors={errors} />
					<Field label="Country" name="country" placeholder="Netherlands" required={true} formData={formData} onChange={onChange} errors={errors} />
				</div>
			</div>
		</div>
	);
}

// Summary Panel Component
function SummaryPanel({ currentStep, accountType, formData }) {
	const stepLabels = ['Account Type', 'Login Details', 'Personal Info'];

	const Row = ({ label, value }) => {
		if (!value) return null;
		return (
			<div className="summary-row">
				<span className="summary-key">{label}</span>
				<span className="summary-value">{value}</span>
			</div>
		);
	};

	return (
		<div className="summary-panel">
			<div className="summary-header">
				<span className="summary-title">Your Registration</span>
			</div>

			<div className="summary-steps">
				{stepLabels.map((label, i) => (
					<div key={i} className={`summary-step-indicator ${currentStep === i + 1 ? 'current' : currentStep > i + 1 ? 'done' : 'upcoming'}`}>
						<span className="summary-step-dot">{currentStep > i + 1 ? '✓' : i + 1}</span>
						<span className="summary-step-name">{label}</span>
					</div>
				))}
			</div>

			{(accountType || formData.email || formData.firstName) && (
				<div className="summary-data">
					{accountType && (
						<div className="summary-section">
							<span className="summary-section-title">Account Type</span>
							<Row label="Type" value={accountType === 'fto' ? 'Flight Training Organization' : 'Student'} />
						</div>
					)}

					{formData.email && (
						<div className="summary-section">
							<span className="summary-section-title">Login</span>
							<Row label="Email" value={formData.email} />
						</div>
					)}

					{(formData.firstName || formData.name || formData.address) && (
						<div className="summary-section">
							<span className="summary-section-title">Details</span>
							{accountType === 'fto' ? (
								<>
									<Row label="Company" value={formData.name} />
									<Row label="First name" value={formData.firstName} />
									<Row label="Last name" value={formData.lastName} />
									<Row label="Phone" value={formData.phone} />
									<Row label="Country" value={formData.country} />
									<Row label="City" value={formData.city} />
								</>
							) : (
								<>
									<Row label="First name" value={formData.firstName} />
									<Row label="Last name" value={formData.lastName} />
									<Row label="Phone" value={formData.phone} />
									<Row label="Address" value={formData.address} />
									<Row label="Zip Code" value={formData.zipCode} />
									<Row label="City" value={formData.city} />
									<Row label="Country" value={formData.country} />
								</>
							)}
						</div>
					)}
				</div>
			)}

			{!accountType && (
				<p className="summary-empty">Select an account type to get started.</p>
			)}
		</div>
	);
}

// Progress Bar Component
function ProgressBar({ currentStep }) {
	const steps = [
		{ number: 1, label: 'Account Type' },
		{ number: 2, label: 'Login Details' },
		{ number: 3, label: 'Personal Info' }
	];
	
	return (
		<div className="progress-container">
			<div className="progress-bar">
				{steps.map((step) => {
					const isActive = currentStep === step.number;
					const isDone = currentStep > step.number;
					const stepClass = `progress-step${isDone ? ' done' : ''}`;
					const circleClass = `progress-circle${isActive ? ' active' : ''}${isDone ? ' done' : ''}`;
					const labelClass = `progress-label${isActive ? ' active' : ''}`;
					return (
						<div key={step.number} className={stepClass}>
							<div className={circleClass}>
								{isDone ? '✓' : step.number}
							</div>
							<span className={labelClass}>{step.label}</span>
						</div>
					);
				})}
			</div>
		</div>
	);
}

// Main Register Form Component
function RegisterForm({ onStateChange }) {
	const [currentStep, setCurrentStep] = useState(1);
	const [accountType, setAccountType] = useState('');
	const [formData, setFormData] = useState({
		email: '',
		password: '',
		password2: '',
		name: '',
		phone: '',
		country: '',
		city: '',
		address: '',
		zipCode: '',
		firstName: '',
		lastName: ''
	});
	const [errors, setErrors] = useState({});
	
	// Pre-fill data from PHP if available
	useEffect(() => {
		const phpErrors = window.phpErrors || {};
		const phpPost = window.phpPost || {};
		
		if (phpErrors) setErrors(phpErrors);
		if (phpPost) {
			setFormData(prev => ({ ...prev, ...phpPost }));
		}
	}, []);
	
	// Notify summary panel on any state change
	useEffect(() => {
		if (onStateChange) onStateChange({ currentStep, accountType, formData });
	}, [currentStep, accountType, formData]);

	const handleInputChange = (field, value) => {
		setFormData(prev => ({ ...prev, [field]: value }));
		// Clear error for this field when user starts typing
		if (errors[field]) {
			setErrors(prev => ({ ...prev, [field]: '' }));
		}
	};
	
	const handleAccountTypeChange = (type) => {
		setAccountType(type);
		setCurrentStep(2);
	};
	
	const handleNext = () => {
		if (currentStep < 3) {
			setCurrentStep(currentStep + 1);
		}
	};
	
	const handlePrevious = () => {
		if (currentStep > 1) {
			setCurrentStep(currentStep - 1);
		}
	};
	
	const handleSubmit = (e) => {
		// Allow normal form submission - don't prevent default
	};
	
	const canProceedToStep2 = () => {
		return accountType !== '';
	};
	
	const canProceedToStep3 = () => {
		// Validate password requirements
		const passwordValidation = validatePassword(formData.password);
		const passwordsMatch = formData.password === formData.password2;
		
		return formData.email && 
			   formData.password && 
			   formData.password2 &&
			   passwordValidation.isValid &&
			   passwordsMatch;
	};
	
	return (
		<form action={`${window.baseUrl}/register`} method="POST" className="registerForm" onSubmit={handleSubmit}>
			<input type="hidden" name="accountType" value={accountType} />
			<input type="hidden" name="email" value={formData.email} />
			<input type="hidden" name="password" value={formData.password} />
			<input type="hidden" name="password2" value={formData.password2} />
			<input type="hidden" name="name" value={formData.name} />
			<input type="hidden" name="phone" value={formData.phone} />
			<input type="hidden" name="address" value={formData.address} />
			<input type="hidden" name="city" value={formData.city} />
			<input type="hidden" name="country" value={formData.country} />
			<input type="hidden" name="firstName" value={formData.firstName} />
			<input type="hidden" name="lastName" value={formData.lastName} />
			<input type="hidden" name="zipCode" value={formData.zipCode} />
			{currentStep === 1 && (
				<Step1AccountType accountType={accountType} onChange={handleAccountTypeChange} />
			)}
			
			{currentStep === 2 && (
				<Step2LoginDetails formData={formData} onChange={handleInputChange} errors={errors} />
			)}
			
			{currentStep === 3 && accountType === 'fto' && (
				<Step3FTOFields formData={formData} onChange={handleInputChange} errors={errors} />
			)}
			
			{currentStep === 3 && accountType === 'student' && (
				<Step3StudentFields formData={formData} onChange={handleInputChange} errors={errors} />
			)}
			
			{/* Navigation buttons */}
			<div className="step-navigation">
				{currentStep > 1 && (
					<button type="button" className="btn-secondary" onClick={handlePrevious}>
						Previous
					</button>
				)}
				
				{currentStep === 1 && (
					<button 
						type="button" 
						className="btn-primary" 
						onClick={handleNext}
						disabled={!canProceedToStep2()}
					>
						Next
					</button>
				)}
				
				{currentStep === 2 && (
					<button 
						type="button" 
						className="btn-primary" 
						onClick={handleNext}
						disabled={!canProceedToStep3()}
					>
						Next
					</button>
				)}
				
				{currentStep === 3 && (
					<button type="submit" name="register" value="1" className="btn-primary">Register</button>
				)}
			</div>
		</form>
	);
}

// Shared state between form and summary via a simple event system
let globalState = { currentStep: 1, accountType: '', formData: {} };
const summaryListeners = [];

function notifySummary(state) {
	globalState = state;
	summaryListeners.forEach(fn => fn(state));
}

// Render the main form
const container = document.getElementById('react-register-form');
if (container) {
	const root = createRoot(container);
	root.render(<RegisterForm onStateChange={notifySummary} />);
}

// Render the summary panel
function SummaryWrapper() {
	const [state, setState] = useState(globalState);
	useEffect(() => {
		summaryListeners.push(setState);
		return () => {
			const i = summaryListeners.indexOf(setState);
			if (i > -1) summaryListeners.splice(i, 1);
		};
	}, []);
	return <SummaryPanel currentStep={state.currentStep} accountType={state.accountType} formData={state.formData} />;
}

const summaryContainer = document.getElementById('react-register-summary');
if (summaryContainer) {
	const summaryRoot = createRoot(summaryContainer);
	summaryRoot.render(<SummaryWrapper />);
}
