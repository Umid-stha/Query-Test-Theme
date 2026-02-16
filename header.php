<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Query_Theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text"
			href="#primary"><?php esc_html_e('Skip to content', 'query-theme'); ?></a>

		<header id="masthead" class="site-header">
			<div class="site-branding">
				<?php
				the_custom_logo();
				if (is_front_page() && is_home()):
					?>
					<h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"
							rel="home"><?php bloginfo('name'); ?></a></h1>
					<?php
				else:
					?>
					<p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"
							rel="home"><?php bloginfo('name'); ?></a></p>
					<?php
				endif;
				$query_theme_description = get_bloginfo('description', 'display');
				if ($query_theme_description || is_customize_preview()):
					?>
					<p class="site-description">
						<?php echo $query_theme_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				<?php endif; ?>
			</div><!-- .site-branding -->

			<nav id="site-navigation" class="main-navigation">
				<button class="menu-toggle" aria-controls="mobile-menu"
					aria-expanded="false"><?php esc_html_e('Primary Menu', 'query-theme'); ?></button>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id' => 'primary-menu',
						'menu_class' => 'desktop-menu'
					)
				);
				?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'mobile',
						'menu_id' => 'mobile-menu',
						'menu_class' => 'mobile-menu',
						'fallback_cb' => 'custom_menu_fallback'
					)
				);

				function custom_menu_fallback()
				{
					?>
					<ul class="mobile-menu">
						<li><a href="<?php echo esc_url(home_url()); ?>">Home</a></li>
					</ul>
					<?php	
				}
				?>
			</nav><!-- #site-navigation -->
		</header><!-- #masthead -->