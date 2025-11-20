<?php
/*Template name: Home page*/

get_header(); ?>
<section class="homepage full-width">
    <div class="container home">
        <div class="recipe-list">
            <?php
                $recipes = new WP_Query(
                    array(
                        'post_type' => 'recipe',
                        'posts_per_page' => 10,
                        'post_status' => 'publish'
                    )
                );
                if ( $recipes->have_posts() ) : 
                    ?>
                    <div class="recipe-items">
                    <?php
                    while ( $recipes->have_posts() ) :
                        $recipes->the_post();
                        ?>
                        <div class="post-item">
                            <a href="<?php echo esc_attr( esc_url( get_permalink() ) ); ?>">
                                <?php
                                echo "<h2 class='post-title'>".wp_trim_words( get_the_title(), 5, '...' )."</h2>";
                                if (has_post_thumbnail(get_the_ID())) { 
                                    $image = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'single-post-thumbnail'); ?>
                                    <div class="post-featured-image">
                                        <img src="<?php echo $image[0]; ?>" alt="<?php echo the_title(); ?>" width="100%" height="auto"/>
                                    </div>
                                    <?php
                                }
                                ?>
                            </a>
                        </div>
                        <?php
                    endwhile;
                    ?>
                    </div>
                    <?php
                else :
                    ?>
                    <div class="no-posts">
                        <p>Sorry, no post was found!</p>
                    </div>
                    <?php
                endif;
            ?>
        </div>
        <div class="sidebar"><?php get_sidebar(); ?></div>
    </div>
</section>
<?php get_footer(); ?>