<?php
/**
 * Section: Recipes
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="recipes" class="uk-section border-top border-bottom primary">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="section-title"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
		<div class="uk-child-width-1-1 uk-child-width-1-3@s uk-grid-match food-grid" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<div class="food-card">
					<a href="<?php dd_url( 'link_url' ); ?>" uk-toggle class="food-card-img" aria-label="<?php dd_attr( 'aria_label' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
					<div class="food-card-bar">
						<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-toggle class="food-card-title"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
						<div class="food-card-actions">
							<button type="button" class="like-btn" data-like="<?php dd_attr( 'data_like' ); ?>" aria-pressed="false" aria-label="<?php dd_attr( 'aria_label_2' ); ?>"><span uk-icon="icon: heart"></span></button>
							<a href="<?php dd_url( 'link_url_2' ); ?>" uk-toggle class="view-btn" aria-label="<?php dd_attr( 'aria_label_3' ); ?>"><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.2" d="M1.5 10S5 4 10 4s8.5 6 8.5 6-3.5 6-8.5 6S1.5 10 1.5 10z"/><circle fill="none" stroke="currentColor" stroke-width="1.2" cx="10" cy="10" r="3"/></svg></a>
						</div>
					</div>
				</div>
			</div>
			<?php endwhile; ?>
			<div>
				<div class="food-card">
					<a href="<?php dd_url( 'link_url' ); ?>" uk-toggle class="food-card-img" aria-label="View the Smoothie for the Family recipe"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
					<div class="food-card-bar">
						<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-toggle class="food-card-title"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
						<div class="food-card-actions">
							<button type="button" class="like-btn" data-like="smoothie" aria-pressed="false" aria-label="Like Smoothie for the Family"><span uk-icon="icon: heart"></span></button>
							<a href="<?php dd_url( 'link_url_2' ); ?>" uk-toggle class="view-btn" aria-label="View Smoothie for the Family"><svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.2" d="M1.5 10S5 4 10 4s8.5 6 8.5 6-3.5 6-8.5 6S1.5 10 1.5 10z"/><circle fill="none" stroke="currentColor" stroke-width="1.2" cx="10" cy="10" r="3"/></svg></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
