<?php
/**
 * Section: Email Sign Up
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="signup" class="signup-band">
	<div class="signup-photo" role="img" aria-label="A father and daughter cooking together"></div>
	<div class="uk-container-alt signup-inner">
		<div class="signup-box">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="signup-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="signup-text"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="signup-form" id="bottom-signup" novalidate>
<?php dd_form_fields(); ?>
						<label for="bottom-signup-email" class="uk-hidden">Email address</label>
						<div class="signup-row">
							<input class="uk-input signup-input" type="email" id="bottom-signup-email" name="email" placeholder="your@email.com" autocomplete="email" required>
							<button type="submit" class="uk-button signup-btn">Submit</button>
						</div>
						<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="signup-error" hidden><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
						<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="signup-thanks" hidden><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
					</form>
		</div>
	</div>
</div>
