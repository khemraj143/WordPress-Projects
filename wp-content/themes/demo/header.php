<!DOCTYPE html>
<html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="profile" href="https://gmpg.org/xfn/11">
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
        <div class="site-container">
            <header id="masthead" class="site-header align-full">
                <div class="site-container">
                    <div class="site-branding">
                        <?php
                            if ( has_custom_logo() ) {
                                the_custom_logo();
                            } elseif ( is_front_page() && is_home() ) {
                                echo '<h1><a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . get_bloginfo( 'name' ) . '</a></h1>';
                            } else {
                                echo '<p><a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . get_bloginfo( 'name' ) . '</a></p>';
                            }

                            $description = get_bloginfo( 'description', 'display' );
                            if ( $description || is_customize_preview() ) {
                                echo '<p class="site-description">' . $description . '</p>';
                            }
                        ?>
                    </div>

                    <nav id="site-navigation" class="main-navigation">
                        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Primary Menu', 'demo' ); ?></button>
                        <?php
                            wp_nav_menu( array(
                                'theme_location' => 'primary',
                                'menu_id'        => 'primary-menu',
                            ) );
                        ?>
                    </nav>
                </div>
            </header>
            <div id="content" class="site-content">
