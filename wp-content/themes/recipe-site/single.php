<?php get_header(); ?>
    <main class="single-post">
        <section class="content-area full-width">
            <div class="container">
                <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                    <article class="article-full">
                        <div class="post-head">
                            <h2><?php the_title(); ?></h2>
                            <div class="post-meta">
                                <p>Author: <?php the_author(); ?></p>
                                <p>Publish on: <?php the_time( 'd F Y' ); ?></p>
                                <p><?php echo get_the_term_list( $post->ID, 'recipe-category', '', ', ' ); ?></p>
                            </div>
                        </div>
                        <?php
                            if (has_post_thumbnail(get_the_ID())) { 
                                $image = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'single-post-thumbnail'); ?>
                                <div class="featured-image">
                                    <img src="<?php echo $image[0]; ?>" alt="<?php echo the_title(); ?>" width="100%" height="auto"/>
                                </div>
                                <?php
                            }
                        ?>
                        <div class="post-content">
                            <?php
                            if(get_post_meta( get_the_ID(), 'recipes-ingredients', true )){
                                ?>
                                <p>Ingredients: <?php echo get_post_meta( get_the_ID(), 'recipes-ingredients', true ); ?></p>
                                <?php
                            }
                            ?>
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php endwhile; else : ?>
                    <article>
                        <p>Sorry, no post was found!</p>
                    </article>
                <?php endif; ?>
            </div>
        </section>
    </main>
<?php get_footer(); ?>