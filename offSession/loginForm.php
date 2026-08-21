
	<div class="loginWrapper">
		
		<div class="loginFormWrapper">
			
			<form action="<?=$base_url?>/login" method="POST">
				<h2>Login</h2>
			<div class="createAccountText">Don't have an account? <a href="<?=$base_url?>/register" >Create your account</a></div>
				<label>Email</label>
				<input type="email" name="email" placeholder="me@example.com">
				<label>Password</label>
				<input type="password" name="password" placeholder="Password">
				<div class="forgotPasswordText"><a href="<?=$base_url?>/forgot-password">Forgot your password?</a></div>
				<input type="submit" value="LOGIN" name="">
			</form>
			<div class="image">
				
			</div>
		</div>

	</div> 