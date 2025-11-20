<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Flossy
 */
get_header();
?>
<section class="section404 py-default" id="section404">
	<div class="container">
		<div id="scene" class="d-flex flex-column parallax-js align-items-center text-center" style="gap:30px;">
			<h1 class="text-404"><?php echo wp_kses_post('4<span>0</span>4'); ?></h1>  
			<h1 style="font-style: italic;"><?php echo esc_html__('Ooops!','flossy'); ?></h1>
			<h3><?php echo esc_html__('Webpage Not Found! Try Again.','flossy'); ?></h3>
			<a href="<?php echo esc_url( home_url( '/' )); ?>" class="fl-btn2">
				<?php echo esc_html('Back to Home','flossy'); ?>
			</a>			
		</div>
	</div>
</section>
<?php get_footer(); ?>
