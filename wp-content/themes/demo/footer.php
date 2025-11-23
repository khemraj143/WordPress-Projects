            </div>

            <footer id="colophon" class="site-footer align-full">
                <div class="site-info">
                    <a href="<?php echo esc_url( __( 'https://wordpress.org/', 'demo' ) ); ?>">
                        <?php
                            printf( esc_html__( 'Proudly powered by %s', 'demo' ), 'WordPress' );
                        ?>
                    </a>
                    <span class="sep"> | </span>
                    
                    <?php
                        printf( esc_html__( 'Theme: %1$s by %2$s.', 'demo' ), 'demo', '<a href="#">Your Name</a>' );
                    ?>
                </div>
            </footer>
        </div>
    </div>
    <?php wp_footer(); ?>

    </body>
</html>
