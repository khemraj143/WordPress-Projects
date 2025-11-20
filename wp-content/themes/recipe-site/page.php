<?php get_header(); ?>
    <main class="wrap full-width">
        <section class="content-area content-thin container page">
            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
                <article class="article">
                    <div class="article-content">
                        <header class="article-head">
                            <a href="<?php echo esc_attr( esc_url( get_permalink() ) ); ?>">    
                                <h2><?php the_title(); ?></h2>
                            </a>
                            <div class="article-meta">
                                <p>By: <?php the_author(); ?></p>
                                <p>Publish on: <?php the_time( 'd F Y' ); ?></p>
                            </div>
                        </header>
                        <p>
                            <?php
                                echo wp_trim_words( get_the_excerpt(), 30, '... ' );
                            ?>
                            <a href="<?php the_permalink(); ?>" class="btn-read-more">Read More</a>
                        </p>
                    </div>
                    <div class="article-image">
                        <?php
                            if (has_post_thumbnail(get_the_ID())) { 
                                $image = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'single-post-thumbnail'); ?>
                                <div class="featured-image">
                                    <img src="<?php echo $image[0]; ?>" alt="<?php echo the_title(); ?>" width="250" height="auto"/>
                                </div>
                                <?php
                            }
                        ?>
                    </div>
                </article>
            <?php endwhile; else : ?>
                <article>
                    <p>Sorry, no page content was found!</p>
                </article>
            <?php endif; ?>
        </section>
    </main>
<?php get_footer(); ?>