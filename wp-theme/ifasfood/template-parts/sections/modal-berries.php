<?php
/**
 * Section: Modal Berries
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="<?php dd_attr( 'element_id' ); ?>" class="tip-modal" uk-modal>
	<div class="uk-modal-dialog uk-modal-body">
		<button class="uk-modal-close-default" type="button" uk-close aria-label="Close"></button>
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="modal-img"><?php endif; ?>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-modal-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<ul class="tip-list">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
					<?php endwhile; ?>
		</ul>
	</div>
</div>
