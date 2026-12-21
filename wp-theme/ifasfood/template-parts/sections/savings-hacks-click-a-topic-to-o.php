<?php
/**
 * Section: Savings Hacks Click A Topic To O
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="savings" class="uk-section uk-section-default">
	<div class="uk-container">
		<div class="uk-grid-large uk-flex-middle" uk-grid>
			<div class="uk-width-1-1 uk-width-3-5@m">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="savings-img"><?php endif; ?>
			</div>
			<div class="uk-width-1-1 uk-width-expand@m">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="section-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
				<ul class="savings-list" uk-accordion>
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li>
					<?php if ( get_sub_field( 'link' ) ) : ?><a class="uk-accordion-title" href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					<div class="uk-accordion-content"><?php the_sub_field( 'text' ); ?></div>
				</li>
				<?php endwhile; ?>
				</ul>
			</div>
		</div>
	</div>
</div>
