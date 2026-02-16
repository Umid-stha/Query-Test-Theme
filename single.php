<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Query_Theme
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
	while (have_posts()):
		the_post();

		get_template_part('template-parts/content', get_post_type());

		the_post_navigation(
			array(
				'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'query-theme') . '</span> <span class="nav-title">%title</span>',
				'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'query-theme') . '</span> <span class="nav-title">%title</span>',
			)
		);

		// If comments are open or we have at least one comment, load up the comment template.
		if (comments_open() || get_comments_number()):
			comments_template();
		endif;

	endwhile; // End of the loop.
	?>

	<h2 class="related-title">Related Blogs</h2>

	<div class="related-posts">

		<?php
		$categories = get_the_category();
		$category_ids = array();

		foreach ($categories as $category) {
			$category_ids[] = $category->term_id;
		}

		$related_posts = new WP_Query(array(
			'post_type' => 'post',
			'posts_per_page' => 4,
			'post__not_in' => array(get_the_ID()),
			'category__in' => $category_ids,
			'orderby' => 'date',
			'order' => 'DESC',
		));

		if ($related_posts->have_posts()):
			while ($related_posts->have_posts()):
				$related_posts->the_post();
				?>

				<div class="blog-card">

					<?php if (has_post_thumbnail()): ?>
						<div class="blog-card-image">
							<?php the_post_thumbnail('single-large'); ?>
						</div>
					<?php endif; ?>

					<div class="blog-card-content">

						<h3>
							<a href="<?php echo esc_url(get_permalink()); ?>">
								<?php the_title(); ?>
							</a>
						</h3>

						<div class="blog-card-categories">
							<?php
							$related_categories = get_the_category();
							foreach ($related_categories as $index => $cat):
								$category_link = get_category_link($cat->term_id);
								?>
								<a href="<?php echo esc_url($category_link); ?>">
									<?php echo esc_html($cat->name); ?>
								</a>
								<?php if ($index < count($related_categories) - 1)
									echo ', '; ?>
							<?php endforeach; ?>
						</div>

						<div class="entry-meta">
							<?php
							query_theme_posted_on();
							query_theme_posted_by();
							?>
						</div>

					</div>

				</div>

				<?php
			endwhile;
		endif;

		wp_reset_postdata();
		?>

	</div>
	<h1>More from this author</h1>
	<div class="related-posts">
		<?php
		//Query the post made by the author to display below the main blog
		$author_id = get_the_author_meta('ID');
		$author_posts = new WP_Query(array(
			'post_type' => 'post',
			'posts_per_page' => 3,
			'post__not_in' => array(get_the_ID()),
			'author' => $author_id,
			'orderby' => 'date',
			'order' => 'DESC'
		));
		if ($author_posts->have_posts()):
			while ($author_posts->have_posts()):
				$author_posts->the_post();
				?>
				<div class="blog-card">

					<?php if (has_post_thumbnail()): ?>
						<div class="blog-card-image">
							<?php the_post_thumbnail('single-large'); ?>
						</div>
					<?php endif; ?>

					<div class="blog-card-content">

						<h3>
							<a href="<?php echo esc_url(get_permalink()); ?>">
								<?php the_title(); ?>
							</a>
						</h3>

						<div class="entry-meta">
							<?php
							query_theme_posted_on();
							query_theme_posted_by();
							?>
						</div>

					</div>

				</div>
				<?php
			endwhile;
		endif;
		wp_reset_postdata();
		?>
	</div>

</main><!-- #main -->

<?php
get_sidebar();
get_footer();
