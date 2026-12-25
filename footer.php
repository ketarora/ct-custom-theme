<?php
/**
 * Site footer.
 *
 * @package CT_Custom
 */

?>
	</div><!-- #content -->

	<?php
	if ( ! is_front_page() ) {
		ct_custom_cta();
	}
	?>

	<footer id="colophon" class="site-footer">
		<div class="container">
			<p class="site-footer__copy">
				<?php
				/* translators: 1: year, 2: site name */
				printf( esc_html__( '© %1$s %2$s. All rights reserved.', 'ct-custom' ), esc_html( date_i18n( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
				?>
			</p>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
