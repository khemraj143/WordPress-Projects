<?php
/*Template name: Taxonomy*/
get_header(); ?>
<section class="recipe-taxonomy full-width">
    <div class="container">
        <div class="rp-rows">
            <div class="rp-col-4 rp-sm-12">
                <ul class="links">
                    <li><a href="/admin">All Recipes</a></li>
                    <li><a href="/admin/add-recipe/">Add Recipe</a></li>
                    <li><a href="/admin/taxonomy" link="true">Taxonomies</a></li>
                </ul>
            </div>
            <div class="rp-col-8 rp-sm-12">
            <?php
                $terms = get_terms( array(
                    'taxonomy'   => 'recipe-category',
                    'hide_empty' => false,
                ) );
                if($terms){
                    ?>
                    <div id="taxonomy" class="show-post">
                        <?php
                        foreach ($terms as $key => $term) {
                            ?>
                            <div class="term-box">
                                <h2><?php echo $term->name; ?></h2>
                                <p><?php echo $term->count; ?> Recipes</p>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                    <?php
                }else{
                    ?>
                    <div id="error-msg" class="blank-post">
                        <p>Sorry, no Terms were found!</p>
                    </div>
                    <?php
                }
            ?>
            </div>
        </div>
    </div>
</section>