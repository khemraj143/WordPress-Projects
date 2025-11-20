<?php
/**
 * The template for displaying archive pages.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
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
						<?php if( have_posts() ): ?>
			
							<?php while( have_posts() ) : the_post();
							
									get_template_part('template-parts/content/content','page'); 
									
							endwhile; ?>
							
						<?php else: ?>
						
							<?php get_template_part('template-parts/content/content','none'); ?>
							
						<?php endif; ?>
				</div>
			</div>
			<?php  get_sidebar(); ?>
		</div>
	</div>
</section>	
<?php get_footer(); ?>
