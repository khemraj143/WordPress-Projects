<footer class="footer" id="footer1">
		<?php if ( is_active_sidebar( 'flossy-footer-widget' ) ) { ?>
			<div class="container">
			<div class="footer-middle-wrapper">
				<div class="row">
					<?php dynamic_sidebar( 'flossy-footer-widget'); ?>
				</div>
			</div>
		</div>
		 <?php } ?>
	<?php 
	$footer_first_custom 	= get_theme_mod('footer_first_custom','Copyright &copy; [current_year] | Powered by [theme_author]');						
	?>
	<div class="footer-bottom-wrapper text-center">
		<div class="container">
			<div class="row align-items-center justify-content-md-between justify-content-between">
				<div class="col-md-6 text-lg-left">
					<div class="left-area">
						<?php 
							$flossy_copyright_allowed_tags = array(
							'[current_year]' => date_i18n('Y', current_time( 'timestamp' )),
							'[site_title]'   => get_bloginfo('name'),
							'[theme_author]' => sprintf(__('<a href="#">Flossy</a>', 'flossy')),
						);
						
						echo apply_filters('flossy_footer_copyright', wp_kses_post(flossy_str_replace_assoc($flossy_copyright_allowed_tags, $footer_first_custom)));
						?>
					</div>
				</div>
				<div class="col-md-6 text-lg-right">
					<aside class="widget widget_payment_methods">
						<ul class="payment_methods">
							<li><a href="#"><i class="fa fa-cc-paypal"></i></a></li>
							<li><a href="#"><i class="fa fa-cc-visa"></i></a></li>
							<li><a href="#"><i class="fa fa-cc-mastercard"></i></a></li>
							<li><a href="#"><i class="fa fa-cc-amex"></i></a></li>
							<li><a href="#"><i class="fa fa-cc-jcb"></i></a></li>	
						</ul>
					</aside>
				</div>
			</div>
		</div>
	</div>
</footer>
<!-- END FOOTER -->

<!-- START: SCROLL UP -->
	<?php 
		$hs_scroller 	= get_theme_mod('hs_scroller','1');	
		$scroller_icon 	= get_theme_mod('scroller_icon','fa-chevron-up');	
		if($hs_scroller == '1') :
	?>
        <a href="javascript:void(0)" id="scrollup" class="show"><i class="fa <?php echo esc_attr($scroller_icon);?>"></i></a>
	<?php endif; ?>
<?php 
wp_footer(); ?>
</body>
</html>
