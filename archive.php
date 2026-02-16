<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Query_Theme
 */

get_header();
?>

<main id="primary" class="site-main">
	<header class="page-header">
		<?php
		the_archive_title('<h1 class="page-title">', '</h1>');
		the_archive_description('<div class="archive-description">', '</div>');
		?>
	</header><!-- .page-header -->
	<?php
	global $wp_query;
	if (have_posts()):
		?>
		<div class="filter-section">
			<div class="post-count">
				<small>showing <?php echo esc_html($wp_query->post_count); ?> of
					<?php echo esc_html($wp_query->found_posts); ?></small>
			</div>
			<div class="sort-section">
				<form method="GET">
					<label for="sort">Sort By:</label>
					<select name="sort" id="sort" onchange="this.form.submit()">
						<option value="">Default</option>
						<option value="latest" <?php selected(isset($_GET['sort']) ? $_GET['sort'] : '', 'latest'); ?>>
							Latest</option>
						<option value="oldest" <?php selected(isset($_GET['sort']) ? $_GET['sort'] : '', 'oldest'); ?>>
							Oldest</option>
						<option value="comments" <?php selected(isset($_GET['sort']) ? $_GET['sort'] : '', 'comments'); ?>>
							Most Commented
						</option>
					</select>
				</form>
			</div>
		</div>


		<div class="archive-container">
			<?php
			/* Start the Loop */
			while (have_posts()):
				the_post();

				get_template_part('template-parts/archive-content', get_post_type());

			endwhile;

			?>
		</div>

		<div class="pagination-section">
			<?php echo paginate_links(array(
				'total' => $wp_query->max_num_pages
			)); ?>
		</div>

		<?php

	else:
		get_template_part('template-parts/content', 'none');

	endif;
	?>

</main><!-- #main -->

<?php
get_footer();
