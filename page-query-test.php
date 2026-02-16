<?php
/**
 * The specific page for displaying use of WP_query in wordpress. 
 *
 *
 * @package Query_Theme
 */

get_header()
    ?>

<main id="primary" class="site-main"></main>
<h1>Category ID query</h1>
<div class="related-posts">
<?php
//Query posts by category id
$cat_id = absint(19);
$category_id_posts = new WP_Query(array(
    'cat' => 19,
    'posts_per_page' => 2,
));
if ($category_id_posts->have_posts()):
    while ($category_id_posts->have_posts()):
        $category_id_posts->the_post();
        $categories = get_the_category();
        ?>
        <div class="blog-card">
            <h1><a href="<?php echo esc_url(get_permalink()); ?>">
                    <?php echo esc_html(get_the_title()); ?>
                </a></h1>
            <?php foreach($categories as $index=>$category):
                $category_link = get_category_link($category);
                ?>
                    <a href="<?php echo esc_url($category_link); ?>"><?php echo esc_html($category->name) ?></a>
                    <?php if ($index != count($categories)-1): echo ','; endif; ?>
                <?
            endforeach;
            ?>
            <?php if ('post' === get_post_type()):
                ?>
                <div class="entry-meta">
                    <?php
                    query_theme_posted_on();
                    query_theme_posted_by();
                    ?>
                </div>
        </div>
            <?php
            endif;
    endwhile;
endif;
wp_reset_postdata();
?>
</div>

<h1>Category Name query</h1>
<?php
//Query posts by category name 
$category_name_posts= new WP_Query(array(
    'category_name' => 'asmodeus',
    'posts_per_page' => 2,
));
if ($category_name_posts->have_posts()):
    while ($category_name_posts->have_posts()):
        $category_name_posts->the_post();
        $categories = get_the_category();
        ?>
        <div class="blog-card">
            <h1><a href="<?php echo esc_url(get_permalink()); ?>">
                    <?php the_title() ?>
                </a></h1>
            <?php foreach($categories as $index => $category):
                $category_link = get_category_link($category);
                ?>
                    <a href="<?php echo esc_url($category_link); ?>"><?php echo esc_html($category->name) ?></a>
                    <?php if ($index != count($categories)-1): echo ','; endif; ?>
                <?
            endforeach;
            ?>
            <?php if ('post' === get_post_type()):
                ?>
                <div class="entry-meta">
                    <?php
                    query_theme_posted_on();
                    query_theme_posted_by();
                    ?>
                </div>
        </div>
            <?php
            endif;
    endwhile;
endif;
wp_reset_postdata(  );
?>

<h1>Tag Id query</h1>
<?php
//Query posts by tag id 
$tag_id_posts= new WP_Query(array(
    'tag_id' => 213,
    'posts_per_page' => 2,
));
if ($tag_id_posts->have_posts()):
    while ($tag_id_posts->have_posts()):
        $tag_id_posts->the_post();
        $tags= get_the_tags( );
        ?>
        <div class="blog-card">
            <h1><a href="<?php echo esc_url(get_permalink()); ?>">
                    <?php the_title() ?>
                </a></h1>
                <?php foreach($tags as $index => $tag):
                    $tag_link = get_tag_link( $tag );
                    ?>
                        <a href="<?php echo esc_url($tag_link) ?>"><?php echo esc_html($tag->name) ?></a>
                        <?php if ($index != count($tags)-1): echo ','; endif; ?>
                    <?php 
                endforeach;
                ?>
            <h1><?php echo esc_html($tags[0]->name); ?></h1>
            <?php if ('post' === get_post_type()):
                ?>
                <div class="entry-meta">
                    <?php
                    query_theme_posted_on();
                    query_theme_posted_by();
                    ?>
                </div>
        </div>
            <?php
            endif;
    endwhile;
endif;
wp_reset_postdata(  );
?>

<h1>Multi Tags and category query</h1>
<?php
//Query posts that have multiple tags and in category 
$tag_id_posts= new WP_Query(array(
    'tag' => 'Sample+Tags',
    'category_name' => '6.1+Block',
));
if ($tag_id_posts->have_posts()):
    while ($tag_id_posts->have_posts()):
        $tag_id_posts->the_post();
        $tags= get_the_tags( );
        $categories = get_the_category(  );
        ?>
        <div class="blog-card">
            <h1><a href="<?php echo esc_url(get_permalink()); ?>">
                    <?php the_title() ?>
                </a></h1>
            <h1><?php echo 'tags: ' . esc_html($tags[0]->name); ?></h1>
            <h1><?php echo 'categories: ' . esc_html($categories[0]->name); ?></h1>
            <?php if ('post' === get_post_type()):
                ?>
                <div class="entry-meta">
                    <?php
                    query_theme_posted_on();
                    query_theme_posted_by();
                    ?>
                </div>
        </div>
            <?php
            endif;
    endwhile;
endif;
wp_reset_postdata(  );
?>

<h1>Custom Taxonomies query</h1>
<?php
//Query posts custom taxonomies
$taxonomy_queries= new WP_Query(array(
    'post_type'=>'job',
    'tax_query'=> array(
        array(
            'taxonomy' => 'job_type',
            'field' => 'slug',
            'terms' => 'full-time',
            'operator' => 'IN'
        )
    )
));
if ($taxonomy_queries->have_posts()):
    while ($taxonomy_queries->have_posts()):
        $taxonomy_queries->the_post();
        $term = get_the_terms( get_the_ID(  ), 'job_type');
        ?>
        <div class="blog-card">
            <h1><a href="<?php echo esc_url(get_permalink()); ?>">
                    <?php the_title() ?>
                </a></h1>
            <h1><?php echo 'term: ' . esc_html($term[0]->name); ?></h1>
        </div>
            <?php
    endwhile;
endif;
wp_reset_postdata(  );
?>

<h1>Custom Meta Key query</h1>
<?php
//Query posts custom meta key query and salary>=15000
$meta_key_queries= new WP_Query(array(
    'post_type'=>'job',
    'meta_query'=> array(
        array(
            'key' => 'salary',
            'value' => 15000,
            'compare' => '>=',
            'type' => 'NUMBERIC'
        )
    )
));
if ($meta_key_queries->have_posts()):
    while ($meta_key_queries->have_posts()):
        $meta_key_queries->the_post();
        $salary = get_post_meta( get_the_ID(  ), 'salary', true);
        ?>
        <div class="blog-card">
            <h1><a href="<?php echo esc_url(get_permalink()); ?>">
                    <?php the_title() ?>
                </a></h1>
            <h1><?php echo 'Salary: ' . esc_html($salary); ?></h1>
        </div>
            <?php
    endwhile;
endif;
wp_reset_postdata(  );
?>

</main>

<?php get_footer() ?>
