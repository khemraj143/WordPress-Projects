<?php
    if(is_user_logged_in() && isset($_GET["action"]) && $_GET["action"] === "logout"){
        wp_logout();
        wp_redirect(home_url());
        exit;
    }
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> >
    <head>
        <title>
            <?php bloginfo('name'); ?> &raquo; <?php is_front_page() ? bloginfo('description') : wp_title(''); ?>
        </title>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="<?php bloginfo('stylesheet_url'); ?>">
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?>>
        <nav class="full-width sticky">
            <div class="container">
                <div class="flex-row nav-menu">
                    <div class="site-logo">
                        <?php
                            if ( function_exists( 'the_custom_logo' ) ) {
                                the_custom_logo();
                            }
                            ?>
                    </div>
                    <div class="site-menu">
                        <div class="hamburger sm-device">
                            <button class="menu" onclick="this.closest('.site-menu').classList.toggle('opened');this.setAttribute('aria-expanded', this.closest('.site-menu').classList.contains('opened'))" aria-label="Main Menu">
                                <svg width="100" height="auto" viewBox="0 0 100 100">
                                    <path class="line line1" d="M 20,29.000046 H 80.000231 C 80.000231,29.000046 94.498839,28.817352 94.532987,66.711331 94.543142,77.980673 90.966081,81.670246 85.259173,81.668997 79.552261,81.667751 75.000211,74.999942 75.000211,74.999942 L 25.000021,25.000058" />
                                    <path class="line line2" d="M 20,50 H 80" />
                                    <path class="line line3" d="M 20,70.999954 H 80.000231 C 80.000231,70.999954 94.498839,71.182648 94.532987,33.288669 94.543142,22.019327 90.966081,18.329754 85.259173,18.331003 79.552261,18.332249 75.000211,25.000058 75.000211,25.000058 L 25.000021,74.999942" />
                                </svg>
                            </button>
                        </div>
                        <?php 
                            if( is_page_template( 'templates/admin-panel.php' ) ||
                                is_page_template( 'templates/recipe-post.php' ) ||
                                is_page_template( 'templates/taxonomy.php' )){
                                echo '<div class="menu-items lg-device" id="admin-navigation">';
                                wp_nav_menu(array(
                                    'theme_location' => 'admin',
                                    'menu_class' => 'admin-menu',
                                ));
                            }else{
                                echo '<div class="menu-items lg-device" id="header-navigation">';
                                wp_nav_menu(array(
                                    'theme_location' => 'primary',
                                    'menu_class' => 'main-menu',
                                ));
                            }
                        ?>
                        </div>
                    </div>
                </div>
            </div>
        </nav>