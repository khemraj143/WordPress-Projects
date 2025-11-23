<?php 
/**
 * Template Name: Contact Us
*/
get_header(); 

    ?>
    <section class="contact-section">
        <div class="container">
            <h1>Contact Us</h1>
            <div class="contact-form-wrapper">
                <?php
                    echo do_shortcode('[wpforms id="25"]');
                ?>
            </div>
        </div>
    </section>

<?php get_footer(); ?>