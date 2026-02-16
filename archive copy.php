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
	//if sort is in query params set wp_query according to sort value
	if (isset($_GET['sort'])) {
		$sort = sanitize_text_field($_GET['sort']);
		$paged = get_query_var('paged') ? get_query_var('paged') : 1;
		$args = array(
			'post_type' => 'post',
			'paged' => $paged,
			'posts_per_page' => 9,
		);

		if ($sort === 'latest') {
			$args['orderby'] = 'date';
			$args['order'] = 'DESC';
		} elseif ($sort === 'oldest') {
			$args['orderby'] = 'date';
			$args['order'] = 'ASC';
		} elseif ($sort === 'comments') {
			$args['orderby'] = 'comment_count';
			$args['order'] = 'DESC';
		}

		$query = new WP_Query($args);
		// echo '<pre>';
		// print_r($query);
		// echo '</pre>';
	
		?>
		<?php if ($query->have_posts()): ?>

			<div class="filter-section">
				<div class="post-count">
					<small>showing <?php echo esc_html($query->post_count)?> of
						<?php echo esc_html($query->found_posts); ?></small>
				</div>
				<div class="sort-section">
					<form method="GET">
						<label for="sort">Sort By:</label>
						<select name="sort" id="sort" onchange="this.form.submit()">
							<option value="">Default</option>
							<option value="latest" <?php selected( isset($_GET['sort']) ? $_GET['sort'] : '', 'latest' ); ?>>Latest</option>
							<option value="oldest" <?php selected( isset($_GET['sort']) ? $_GET['sort'] : '', 'oldest' ); ?>>Oldest</option>
							<option value="comments" <?php selected( isset($_GET['sort']) ? $_GET['sort'] : '', 'latest' ); ?>>Most Commented
							</option>
						</select>
						<input name="paged" value="<?php $query->get_query_var('paged'); ?>" hidden />
					</form>
				</div>
			</div>

			<div class="archive-container">
				<?php
				/* Start the Loop */
				while ($query->have_posts()):
					$query->the_post();

					get_template_part('template-parts/archive-content', get_post_type());

				endwhile;

				?>
			</div>
			<div class="pagination-section">
				<?php echo paginate_links( array(
					'total' => $query->max_num_pages
				) ); ?>
			</div>

			<?php

		else:
			get_template_part('template-parts/content', 'none');

		endif;
		wp_reset_postdata();
	} else {
		global $wp_query;
		// echo '<pre>';
		// print_r($wp_query);
		// echo '</pre>';
		?>
		<?php if (have_posts()): ?>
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
							<option value="latest" <?php selected( isset($_GET['sort']) ? $_GET['sort'] : '', 'latest' ); ?>>Latest</option>
							<option value="oldest" <?php selected( isset($_GET['sort']) ? $_GET['sort'] : '', 'oldest' ); ?>>Oldest</option>
							<option value="comments" <?php selected( isset($_GET['sort']) ? $_GET['sort'] : '', 'latest' ); ?>>Most Commented
							</option>
						</select>
						<input name="paged" value="<?php $query->get_query_var('paged'); ?>" hidden />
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

				the_posts_navigation();
				?>
			</div>

			<div class="pagination-section">
				<?php echo paginate_links( array(
					'total' => $query->max_num_pages
				) ); ?>
			</div>

			<?php

		else:
			get_template_part('template-parts/content', 'none');

		endif;
	}
	?>

</main><!-- #main -->

<?php
get_footer();
