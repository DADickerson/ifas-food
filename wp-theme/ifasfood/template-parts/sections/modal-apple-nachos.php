<?php
/**
 * Section: Modal Apple Nachos
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="<?php dd_attr( 'element_id' ); ?>" class="uk-modal-container recipe-modal" uk-modal>
	<div class="uk-modal-dialog uk-modal-body">
		<button class="uk-modal-close-default" type="button" uk-close aria-label="Close"></button>
		<div class="uk-grid-large" uk-grid>
			<div class="uk-width-2-5@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="modal-img"><?php endif; ?>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h4 class="modal-sub"><?php dd_text( 'heading' ); ?></h4><?php endif; ?>
				<table class="nutrition-table">
						<?php while ( have_rows( 'rows' ) ) : the_row(); ?>
<tr><th><?php dd_text( 'column' ); ?></th><td><?php dd_text( 'cell' ); ?></td></tr>
						<?php endwhile; ?>
				</table>
			</div>
			<div class="uk-width-expand@m">
				<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="uk-modal-title"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
				<div class="recipe-times"><?php while ( have_rows( 'items' ) ) : the_row(); ?><span><?php dd_text( 'text' ); ?></span><?php endwhile; ?></div>
				<?php if ( get_sub_field( 'heading_3' ) ) : ?><h4 class="modal-sub"><?php dd_text( 'heading_3' ); ?></h4><?php endif; ?>
				<ul class="ingredient-list">
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
					<?php endwhile; ?>
				</ul>
				<?php if ( get_sub_field( 'heading_4' ) ) : ?><h4 class="modal-sub"><?php dd_text( 'heading_4' ); ?></h4><?php endif; ?>
				<ol class="step-list">
					<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<li><?php dd_text( 'item' ); ?></li>
					<?php endwhile; ?>
				</ol>
			</div>
		</div>
	</div>
</div>
