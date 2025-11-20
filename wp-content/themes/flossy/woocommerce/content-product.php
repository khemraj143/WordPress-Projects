<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */


defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>



<li	<?php wc_product_class( '', $product ); ?>>
	<div class="product">
		<div class="product-single">
			<div class="product-img">
				<?php
					/**
					 * Hook: woocommerce_before_shop_loop_item.
					 *
					 * @hooked woocommerce_template_loop_product_link_open - 10
					 */
					do_action( 'woocommerce_before_shop_loop_item' );
				?>
				<?php if ( $product->is_on_sale() ) : ?>
					<div class="sale-ribbon ttt"><span class="tag-line"><?php echo esc_html__('Sale!','flossy'); ?></span></div>
				<?php endif; ?>
				<img width="801" height="801" src="<?php echo get_the_post_thumbnail_url($post->ID); ?>" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="" />
				
				
				<?php
				/**
				 * Hook: woocommerce_after_shop_loop_item.
				 *
				 * @hooked woocommerce_template_loop_product_link_close - 5
				 * @hooked woocommerce_template_loop_add_to_cart - 10
				 */
				?>
			</div>
			<div class="product-content-outer">
				<div class="product-content">
					<h3>
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>

					<div class="pro-rating">
						<?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
					</div>

					<span class="price">
						<?php echo $product->get_price_html(); ?>
					</span>
				</div>
				<div class="product-action">
					<?php do_action( 'woocommerce_after_shop_loop_item' );	?>
				</div>
			</div>
		</div>
	</div>
</li>