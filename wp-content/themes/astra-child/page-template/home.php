<?php

/*
Template Name: Home page
*/
get_header();

$post_id = get_the_ID();
//print_r(get_field( 'hero_section', $post_id ));
?>
    <!-- Hero Section -->
    <section class="hero section alignfull">
        <div class="container">
            <div class="hero-flex-wrap">
                <!-- Left Side -->
                <div class="hero-content">
                    <?php $hero_area = get_field( 'hero_section', $post_id ); ?>
                    <h1><?php echo esc_html($hero_area['hero_title']); ?></h1>
                    <p><?php echo $hero_area['hero_content']; ?></p>
                    <?php $hero_btn = $hero_area['hero_button']; ?>
                    <a href="<?php echo esc_url($hero_btn["url"]); ?>" class="btn"> <?php echo esc_html($hero_btn["title"]); ?> </a>
                </div>

                <!-- Right Side -->
                <div class="hero-image">
                    <?php $hero_banner = $hero_area['hero_banner']; ?>
                    <img src="<?php echo esc_url($hero_banner["url"]); ?>" alt="<?php echo esc_html($hero_banner["title"]); ?>">
                </div>
            </div>

            <!-- Logo Slider -->
            <div class="logo-slider">
                <h2 class="brand-sld-title"><?php echo esc_html($hero_area['hero_slider_title']); ?></h2>
                <?php echo $hero_area['hero_slider_images']; ?>
            </div>
        </div>
    </section>

    <!-- Service Section -->
    <section class="service section">
        <div class="service-flex">
            <?php $service_area = get_field( 'service_section', $post_id ); ?>
            <div class="card title">
                <h2><?php echo esc_html($service_area["service_title"]); ?></h2>
            </div>
            <div class="card">
                <?php $card1 = $service_area['service_card1']; ?>
                <h2><?php echo esc_html($card1["sc_title"]); ?></h2>
                <?php echo $card1["sc_content"]; ?>
                <div class="btm-flex">
                    <?php 
                        $link1 = $card1["sc_link"];
                        $img1 = $card1["sc_image"];
                    ?>
                    <a href="<?php echo esc_url($link1["url"]); ?>"><?php echo esc_html($link1["title"]); ?></a>
                    <img src="<?php echo esc_url($img1["url"]); ?>" alt="<?php echo esc_html($img1["title"]); ?>">
                </div>
            </div>
            <div class="card">
                <?php $card2 = $service_area['service_card2']; ?>
                <h2><?php echo esc_html($card2["sc_title"]); ?></h2>
                <?php echo $card2["sc_content"]; ?>
                <div class="btm-flex">
                    <?php 
                        $link2 = $card2["sc_link"];
                        $img2 = $card2["sc_image"];
                    ?>
                    <a href="<?php echo esc_url($link2["url"]); ?>"><?php echo esc_html($link2["title"]); ?></a>
                    <img src="<?php echo esc_url($img2["url"]); ?>" alt="<?php echo esc_html($img2["title"]); ?>">
                </div>
            </div>
            <div class="card">
                <?php $card3 = $service_area['service_card3']; ?>
                <h2><?php echo esc_html($card3["sc_title"]); ?></h2>
                <?php echo $card3["sc_content"]; ?>
                <div class="btm-flex">
                    <?php 
                        $link3 = $card3["sc_link"];
                        $img3 = $card3["sc_image"];
                    ?>
                    <a href="<?php echo esc_url($link3["url"]); ?>"><?php echo esc_html($link3["title"]); ?></a>
                    <img src="<?php echo esc_url($img3["url"]); ?>" alt="<?php echo esc_html($img3["title"]); ?>">
                </div>
            </div>
            <div class="card">
                <?php $card4 = $service_area['service_card4']; ?>
                <h2><?php echo esc_html($card4["sc_title"]); ?></h2>
                <?php echo $card4["sc_content"]; ?>
                <div class="btm-flex">
                    <?php 
                        $link4 = $card4["sc_link"];
                        $img4 = $card4["sc_image"];
                    ?>
                    <a href="<?php echo esc_url($link4["url"]); ?>"><?php echo esc_html($link4["title"]); ?></a>
                    <img src="<?php echo esc_url($img4["url"]); ?>" alt="<?php echo esc_html($img4["title"]); ?>">
                </div>
            </div>
            <div class="card">
                <?php $card5 = $service_area['service_card5']; ?>
                <h2><?php echo esc_html($card5["sc_title"]); ?></h2>
                <?php echo $card5["sc_content"]; ?>
                <div class="btm-flex">
                    <?php 
                        $link5 = $card5["sc_link"];
                        $img5 = $card5["sc_image"];
                    ?>
                    <a href="<?php echo esc_url($link5["url"]); ?>"><?php echo esc_html($link5["title"]); ?></a>
                    <img src="<?php echo esc_url($img5["url"]); ?>" alt="<?php echo esc_html($img5["title"]); ?>">
                </div>
            </div>
        </div>
    </section>

    <!-- Experience Section -->
    <section class="experience section alignfull">
        <div class="container">
            <div class="experience-flex-wrap">
                <?php 
                    $experience = get_field( 'experience', $post_id );
                    $banner_img = $experience['experience_banner'];
                ?>
                <img src="<?php echo esc_url($banner_img["url"]); ?>" alt="<?php echo esc_html($banner_img["title"]); ?>">
                <div class="exp-content">
                    <h2><?php echo esc_html($experience["experience_title"]);?></h2>
                    <?php echo $experience["experience_content"];?>
                </div>
            </div>        
        </div>
    </section>

    <!-- Common Card Section -->
    <section class="common-card section">
        <div class="cc-flex">
            <div class="cc-flex-card">
                <?php $cc1 = get_field( 'common_card1', $post_id ); 
                    echo $cc1["cc_lebel"];
                ?>
                
            </div>
            <div class="cc-flex-card">
                <?php $cc2 = get_field( 'common_card2', $post_id );
                    echo $cc2["cc_lebel"];
                ?>

            </div>
            <div class="cc-flex-card">
                <?php $cc3 = get_field( 'common_card3', $post_id );
                    echo $cc3["cc_lebel"];
                ?>

            </div>
        </div>
    </section>

    <!-- Common Card Section -->
    <section class="process section">
        <div class="process-flex">
            <?php $process = get_field( 'process', $post_id );
                $process_link = $process["process_link"];
                echo $process["process_content"];
            ?>
            <a href="<?php echo esc_url($process_link["url"]); ?>"><?php echo esc_html($process_link["title"]); ?></a>
        </div>
        <img src="/wp-content/uploads/2025/09/process-bg.png" alt="Steps">
        <div class="step1">
            <?php $step1 = $process["step1"];
                $step1_img = $step1["step_img"];
                echo $step1["contents"];
            ?>
            <img src="<?php echo esc_url($step1_img["url"]); ?>" alt="<?php echo esc_html($step1_img["title"]); ?>">
        </div>
        <div class="step2">
            <?php $step2 = $process["step2"];
                $step2_img = $step2["step_img"];
                echo $step2["contents"];
            ?>
            <img src="<?php echo esc_url($step2_img["url"]); ?>" alt="<?php echo esc_html($step2_img["title"]); ?>">
        </div>
        <div class="step3">
            <?php $step3 = $process["step3"];
                $step3_img = $step3["step_img"];
                echo $step3["contents"];
            ?>
            <img src="<?php echo esc_url($step3_img["url"]); ?>" alt="<?php echo esc_html($step3_img["title"]); ?>">
        </div>
    </section>

    <!-- Common Card Section -->
    <section class="testimonial section">
        <div class="tm-slider">
            <?php $review = get_field( 'testimonials', $post_id );
                $slider = $review["review"];
                echo '<h2>'.$review['heading'].'</h2>';
            ?>
            <div class="slider-wrap">
                <?php 
                    if(isset($slider)){
                        echo '<div class="testimonial-slider">';
                        foreach ($slider as $rev) {
                            $pic = get_field( 'author_photo', $rev->ID );
                            ?>
                            <div class="testimonial-item">
                                <div class="testimonial-content">
                                    <img src="/wp-content/uploads/2025/09/Review.png" alt="review-star">
                                    <p><?php echo $rev->post_content; ?></p>
                                </div>
                                <div class="testimonial-meta">
                                    <?php if ($pic): ?>
                                        <img class="testimonial-photo" src="<?php echo esc_url($pic['url']); ?>" alt="<?php echo esc_attr($pic['title']); ?>">
                                    <?php endif; ?>
                                    <div class="user_info">
                                        <h4><?php echo esc_html(get_field( 'tm_name', $rev->ID )); ?></h4>
                                        <p><?php echo esc_html(get_field( 'tm_designation', $rev->ID )); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        echo '</div>';
                    }
                ?>
            </div>
        </div>
    </section>

    <!-- Discuss Section -->
    <section class="discuss section alignfull">
        <div class="container">
            <div class="discuss-flex">
                <?php $discuss = get_field( 'discuss', $post_id );
                    $ds_link = $discuss['discuss_link'];
                    echo $discuss['discuss_content'];
                ?>
                <a href="<?php echo esc_url($ds_link['url']); ?>"><?php echo esc_html($ds_link['title']); ?></a>
            </div>
        </div>
    </section>

    <!-- Discuss Section -->
    <section class="blogs section">
        <div class="blog-flex">
            <h2> <?php echo get_field( 'blog_heading', $post_id ); ?> </h2>
            <div class="blog-full">
                <?php $blog1 = get_field( 'blog1', $post_id ); 
                    $blog1_link = $blog1['blog_link'];
                    $blog1_img = $blog1['blog_img'];
                ?>
                <div class="blog-split blog-content">
                    <p><?php echo esc_html($blog1["blog_cat"]); ?></p>
                    <h3><?php echo esc_html($blog1["blog_title"]); ?></h3>
                    <a href="<?php echo esc_url($blog1_link["url"]); ?>"><?php echo esc_html($blog1_link["title"]); ?></a>
                </div>
                <div class="blog-split">
                    <img src="<?php echo esc_url($blog1_img["url"]); ?>" alt="<?php echo esc_html($blog1_link["title"]); ?>">
                </div>
            </div>
            <div class="blog-grid">
                <div class="blog-card">
                    <?php $blog2 = get_field( 'blog2', $post_id ); ?>
                    <p><?php echo esc_html($blog2["blog_cat"]); ?></p>
                    <h3><?php echo esc_html($blog2["blog_title"]); ?></h3>
                </div>
                <div class="blog-card">
                    <?php $blog3 = get_field( 'blog3', $post_id ); ?>
                    <p><?php echo esc_html($blog3["blog_cat"]); ?></p>
                    <h3><?php echo esc_html($blog3["blog_title"]); ?></h3>
                </div>
                <div class="blog-card">
                    <?php $blog4 = get_field( 'blog4', $post_id ); ?>
                    <p><?php echo esc_html($blog4["blog_cat"]); ?></p>
                    <h3><?php echo esc_html($blog4["blog_title"]); ?></h3>
                </div>
            </div>
        </div>
    </section>
<?php get_footer(); ?>