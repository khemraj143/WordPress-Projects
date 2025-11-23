<?php 
/**
 * Template Name: Home
 */
get_header(); 
$sect_hero = get_field('hero_section');
$intro = get_field('company_intro');
$services = get_field('featured_services');
$cta = get_field('call_to_action');

if((isset($sect_hero) && $sect_hero)): ?>
    <section class="home-hero align-full">
        <?php 
            $hero_bg_image = isset($sect_hero['hero_bg_image']) ? $sect_hero['hero_bg_image'] : false;
            $tagline = isset($sect_hero['hero_tagline']) ? $sect_hero['hero_tagline'] : '';
            if ($hero_bg_image) {
                echo '<div class="hero-overlay"><img src=' . esc_url($hero_bg_image) . '" alt="Hero Background"></div>';
            }
        ?>
        <div class="hero-content">
            <?php echo esc_html($tagline) ? "<h1>" . esc_html($tagline) . "</h1>" : ""; ?>
        </div>
    </section>
<?php endif; 

if(isset($intro)) {
    $title = isset($intro['title']) ? $intro['title'] : '';
    $desc = isset($intro['about_us']) ? $intro['about_us'] : '';
?>
<section class="home-intro align-full">
    <div class="intro-content site-container">
        <?php echo $title ? "<h2>" . esc_html($title) . "</h2>" : ""; ?>
        <?php echo $desc ? "<div class='about-us-content'>" . do_shortcode($desc) . "</div>" : ""; ?>
    </div>
<?php } 

if(isset($services)) {
    $sr_title = isset($services['title']) ? $services['title'] : '';
?>
</section>
<section class="home-services align-full">
    <div class="services-content site-container">
        <?php echo $sr_title ? "<h2>" . esc_html($sr_title) . "</h2>" : ""; ?>
        <div class='services-cards'>
            <?php echo get_loader_svg(); ?>
        </div>
    </div>
</section>
<?php }

if(isset($cta)) {
    $cta_heading = isset($cta['heading']) ? $cta['heading'] : '';
    $cta_desc = isset($cta['description']) ? $cta['description'] : '';
    $btn_text = isset($cta['cta_button']['title']) ? $cta['cta_button']['title'] : '';
    $btn_link = isset($cta['cta_button']['url']) ? $cta['cta_button']['url'] : '';
?>
<section class="home-cta align-full">
    <div class="cta-content site-container">
        <?php echo $cta_heading ? "<h2>" . esc_html($cta_heading) . "</h2>" : ""; ?>
        <?php echo $cta_desc ? "<div class='cta-description'>" . do_shortcode($cta_desc) . "</div>" : ""; ?>
        <a href="<?php echo esc_url($btn_link); ?>" class="btn"><?php echo esc_html($btn_text); ?></a>
    </div>
</section>
<?php }

get_footer(); ?>