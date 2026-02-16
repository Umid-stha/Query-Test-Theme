<?php
/**
 * Template part for displaying archive posts 
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Query_Theme
 */

?>

<div class="archive-post-card">
	<h3 class="post-title">
		<a href="<?php echo esc_url(get_the_permalink()); ?>">
			<?php echo esc_html(get_the_title()); ?>
		</a>
	</h3>
	<?php the_excerpt(); ?>
	<?php query_theme_posted_on(); ?>
	<?php echo esc_html(get_comment_count()['all']); ?>
	<span></span>
</div><!-- #post-<?php the_ID(); ?> -->