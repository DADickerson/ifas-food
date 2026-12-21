<?php
/**
 * Section: Hero
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero-wrap">
	<div class="hero-photo" role="img" aria-label="A table full of colorful vegetables, eggs, cheese and grains"></div>
	<div class="hero-shade"></div>
	<div class="uk-container-alt hero-inner">
		<div class="uk-grid-large uk-flex-middle" uk-grid>
			<div class="uk-width-1-1 uk-width-1-2@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="hero-title" uk-scrollspy="cls: uk-animation-fade; delay: 200"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			</div>
			<div class="uk-width-1-1 uk-width-1-2@m">
				<div class="hero-signup" uk-scrollspy="cls: uk-animation-fade; delay: 400">
					<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="hero-signup-title"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="signup-form signup-form-dark" id="hero-signup" novalidate>
<?php dd_form_fields(); ?>
						<label for="hero-signup-email" class="uk-hidden">Email address</label>
						<div class="signup-row">
							<input class="uk-input signup-input" type="email" id="hero-signup-email" name="email" placeholder="your@email.com" autocomplete="email" required>
							<button type="submit" class="uk-button signup-btn">Submit</button>
						</div>
						<?php if ( get_sub_field( 'text' ) ) : ?><p class="signup-error" hidden><?php dd_text( 'text' ); ?></p><?php endif; ?>
						<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="signup-thanks" hidden><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
