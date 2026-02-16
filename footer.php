<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Query_Theme
 */

?>

<footer id="colophon" class="site-footer">

    <div class="footer-inner">

        <!-- Footer Menu -->
        <nav class="footer-navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer-menu',
                'menu_id'        => 'footer-menu',
                'menu_class'     => 'footer-menu',
                'container'      => false,
                'fallback_cb'    => 'qt_footer_menu_callback',
            ) );

			function qt_footer_menu_callback() {
				?>
					<ul class="footer-menu">
						<li><a href="<?php echo esc_url(home_url()); ?>">Home</a></li>
					</ul>
				<?php
			}
            ?>
        </nav>

        <!-- Footer Info -->
        <div class="site-info">
            <p>
                © <?php echo date('Y'); ?> <?php bloginfo('name'); ?>.
                <?php esc_html_e( 'All rights reserved.', 'query-theme' ); ?>
            </p>
        </div>

    </div>

</footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>