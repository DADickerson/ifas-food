<?php
/**
 * Section: Intro
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-small intro">
	<div class="uk-container uk-text-center">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="intro-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
	</div>
</div>
