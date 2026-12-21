<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="footer uk-section uk-section-dark">
	<div class="uk-container-alt">
		<div class="uk-grid-large" uk-grid>
			<div class="uk-width-1-1 uk-width-1-3@m">
				<a href="<?php dd_url( 'link_url' ); ?>" class="logo-chip footer-logo"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></a>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="footer-tag"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<div class="uk-width-1-1 uk-width-expand@m">
				<div class="uk-child-width-1-1 uk-child-width-1-3@s" uk-grid>
					<div>
						<?php if ( get_sub_field( 'heading' ) ) : ?><h5><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
						<ul class="uk-list">
							<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
							<?php endwhile; ?>
						</ul>
					</div>
					<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div>
						<?php if ( get_sub_field( 'heading' ) ) : ?><h5><?php dd_text( 'heading' ); ?></h5><?php endif; ?>
						<ul class="uk-list">
							<?php while ( have_rows( 'sub_items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" target="_blank" rel="noopener"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
							<?php endwhile; ?>
						</ul>
					</div>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
		<div class="footer-bottom">
			<p>&copy; <span data-current-year><?php dd_text( 'text_2' ); ?></span> <?php dd_text( 'text_3' ); ?></p>
			<?php if ( get_sub_field( 'text_4' ) ) : ?><p class="footer-note"><?php dd_text( 'text_4' ); ?></p><?php endif; ?>
		</div>
	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
