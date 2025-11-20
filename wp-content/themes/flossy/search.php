<?php
/**
 * The template for displaying search results pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Flossy
 */

get_header();
?>
<section class="blog-right-section latest-blog py-default blog-page" id="blog-right-section">
	<div class="container">
		<div class="row">
			<div id="st-primary-content" class="<?php esc_attr(flossy_blog_column_layout()); ?>">
				<div class="row">
					<div class="col-lg-6">
						<?php if( have_posts() ): ?>
			
							<?php while( have_posts() ) : the_post();
							
									get_template_part('template-parts/content/content','page'); 
									
							endwhile; 
							the_posts_navigation();
							?>
							
						<?php else: ?>
						
							<?php get_template_part('template-parts/content/content','none'); ?>
							
						<?php endif; ?>
					</div>
				</div>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</section>	
<?php get_footer(); ?>