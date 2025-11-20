        <footer class="full-width">
            <div class="container">
                <div class="fr-flex">
                    <div class="col-info">
                        <div class="add-col">
                        <div class="footer-logo">
                            <?php
                                if ( function_exists( 'the_custom_logo' ) ) {
                                    the_custom_logo();
                                }
                                ?>
                        </div>
                        <div class="footer-address">
                            <p>San fransisco,</br>
                                Taxance 4320,</br>
                                Austin New york.
                            </p>
                        </div>
                        </div>
                        <div class="social-col">
                            <a href="#" class="fb-link"><span class="dashicons dashicons-facebook-alt"></span></a>
                            <a href="#" class="tw-link"><span class="dashicons dashicons-twitter"></span></a>
                            <a href="#" class="ln-link"><span class="dashicons dashicons-linkedin"></span></a>
                            <a href="#" class="yt-link"><span class="dashicons dashicons-youtube"></span></a>
                        </div>
                    </div>
                    <div class="col-menu">
                        <p>Quick links:</p>
                        <?php
                            wp_nav_menu(array(
                                'theme_location' => 'footer',
                                'menu_class' => 'footer-menu',
                            ));
                        ?>
                    </div>
                    <div class="col-social">
                        <p>Newsletter form:</p>
                        <form method="post" action="#">
                            <div class="fields">
                                <input type="text" name="fname" placeholder="Full name" required/>
                                <input type="email" name="email" placeholder="Your email" required/>
                            </div>
                            <div class="sub-btn">
                                <button type="submit" aria-label="save"><img src="/wp-content/uploads/2025/01/paper-plane.png" alt="Subscribe"></button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="flex-col center">
                    <p>Copyright &copy; 2025, All rights reserved by Recipe.</p>
                </div>
            </div>
        </footer>
        <?php wp_footer(); ?>
    </body>
</html>