<?php
/**
 * Login and Signup popups (design only, no backend).
 *
 * @package CT_Custom
 */
?>
<div class="ct-modal" id="ct-login-modal" role="dialog" aria-modal="true" aria-labelledby="ct-login-title" aria-hidden="true">
	<div class="ct-modal__dialog">
		<button type="button" class="ct-modal__close" data-auth-close aria-label="<?php esc_attr_e( 'Close', 'ct-custom' ); ?>"><span aria-hidden="true"></span></button>
		<h2 class="ct-modal__title" id="ct-login-title"><?php esc_html_e( 'Login', 'ct-custom' ); ?></h2>
		<form class="ct-auth-form" action="#" method="post">
			<div class="ct-auth-field">
				<label class="screen-reader-text" for="ct-login-user"><?php esc_html_e( 'Username or Email', 'ct-custom' ); ?></label>
				<input type="text" id="ct-login-user" name="username" placeholder="<?php esc_attr_e( 'Username or Email *', 'ct-custom' ); ?>" autocomplete="username" required>
			</div>
			<div class="ct-auth-field">
				<label class="screen-reader-text" for="ct-login-pass"><?php esc_html_e( 'Password', 'ct-custom' ); ?></label>
				<input type="password" id="ct-login-pass" name="password" placeholder="<?php esc_attr_e( 'Password *', 'ct-custom' ); ?>" autocomplete="current-password" required>
			</div>
			<div class="ct-auth-row">
				<label class="ct-auth-check"><input type="checkbox" name="remember" value="1"> <span><?php esc_html_e( 'Remember me', 'ct-custom' ); ?></span></label>
				<a href="#" class="ct-auth-link" data-auth-switch="forgot"><?php esc_html_e( 'Forgot password?', 'ct-custom' ); ?></a>
			</div>
			<button type="submit" class="ct-auth-submit"><?php esc_html_e( 'Login', 'ct-custom' ); ?></button>
		</form>
		<p class="ct-auth-switch"><?php esc_html_e( "Don't have an account?", 'ct-custom' ); ?> <a href="#" data-auth-switch="signup"><?php esc_html_e( 'Sign up', 'ct-custom' ); ?></a></p>
	</div>
</div>

<div class="ct-modal" id="ct-signup-modal" role="dialog" aria-modal="true" aria-labelledby="ct-signup-title" aria-hidden="true">
	<div class="ct-modal__dialog">
		<button type="button" class="ct-modal__close" data-auth-close aria-label="<?php esc_attr_e( 'Close', 'ct-custom' ); ?>"><span aria-hidden="true"></span></button>
		<h2 class="ct-modal__title" id="ct-signup-title"><?php esc_html_e( 'Signup', 'ct-custom' ); ?></h2>
		<form class="ct-auth-form" action="#" method="post">
			<div class="ct-auth-field">
				<label class="screen-reader-text" for="ct-signup-name"><?php esc_html_e( 'Full Name', 'ct-custom' ); ?></label>
				<input type="text" id="ct-signup-name" name="name" placeholder="<?php esc_attr_e( 'Full Name *', 'ct-custom' ); ?>" autocomplete="name" required>
			</div>
			<div class="ct-auth-field">
				<label class="screen-reader-text" for="ct-signup-email"><?php esc_html_e( 'Email', 'ct-custom' ); ?></label>
				<input type="email" id="ct-signup-email" name="email" placeholder="<?php esc_attr_e( 'Email *', 'ct-custom' ); ?>" autocomplete="email" required>
			</div>
			<div class="ct-auth-field">
				<label class="screen-reader-text" for="ct-signup-phone"><?php esc_html_e( 'Phone', 'ct-custom' ); ?></label>
				<input type="tel" id="ct-signup-phone" name="phone" placeholder="<?php esc_attr_e( 'Phone', 'ct-custom' ); ?>" autocomplete="tel">
			</div>
			<div class="ct-auth-cols">
				<div class="ct-auth-field">
					<label class="screen-reader-text" for="ct-signup-pass"><?php esc_html_e( 'Password', 'ct-custom' ); ?></label>
					<input type="password" id="ct-signup-pass" name="password" placeholder="<?php esc_attr_e( 'Password *', 'ct-custom' ); ?>" autocomplete="new-password" required>
				</div>
				<div class="ct-auth-field">
					<label class="screen-reader-text" for="ct-signup-pass2"><?php esc_html_e( 'Confirm Password', 'ct-custom' ); ?></label>
					<input type="password" id="ct-signup-pass2" name="password_confirm" placeholder="<?php esc_attr_e( 'Confirm Password *', 'ct-custom' ); ?>" autocomplete="new-password" required>
				</div>
			</div>
			<div class="ct-auth-row">
				<label class="ct-auth-check"><input type="checkbox" name="terms" value="1" required> <span><?php esc_html_e( 'I agree to the Terms &amp; Conditions', 'ct-custom' ); ?></span></label>
			</div>
			<button type="submit" class="ct-auth-submit"><?php esc_html_e( 'Signup', 'ct-custom' ); ?></button>
		</form>
		<p class="ct-auth-switch"><?php esc_html_e( 'Already have an account?', 'ct-custom' ); ?> <a href="#" data-auth-switch="login"><?php esc_html_e( 'Login', 'ct-custom' ); ?></a></p>
	</div>
</div>

<div class="ct-modal" id="ct-forgot-modal" role="dialog" aria-modal="true" aria-labelledby="ct-forgot-title" aria-hidden="true">
	<div class="ct-modal__dialog">
		<button type="button" class="ct-modal__close" data-auth-close aria-label="<?php esc_attr_e( 'Close', 'ct-custom' ); ?>"><span aria-hidden="true"></span></button>
		<h2 class="ct-modal__title" id="ct-forgot-title"><?php esc_html_e( 'Forgot Password', 'ct-custom' ); ?></h2>
		<p class="ct-auth-text"><?php esc_html_e( "Enter the email address linked to your account and we'll send you a link to reset your password.", 'ct-custom' ); ?></p>
		<form class="ct-auth-form" action="#" method="post">
			<div class="ct-auth-field">
				<label class="screen-reader-text" for="ct-forgot-email"><?php esc_html_e( 'Email', 'ct-custom' ); ?></label>
				<input type="email" id="ct-forgot-email" name="email" placeholder="<?php esc_attr_e( 'Email *', 'ct-custom' ); ?>" autocomplete="email" required>
			</div>
			<button type="submit" class="ct-auth-submit ct-auth-submit--spaced"><?php esc_html_e( 'Send Reset Link', 'ct-custom' ); ?></button>
		</form>
		<p class="ct-auth-switch"><?php esc_html_e( 'Remembered your password?', 'ct-custom' ); ?> <a href="#" data-auth-switch="login"><?php esc_html_e( 'Back to login', 'ct-custom' ); ?></a></p>
	</div>
</div>