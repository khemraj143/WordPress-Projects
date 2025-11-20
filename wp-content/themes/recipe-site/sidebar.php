<aside id="sidebar">
  <h2>Recipe Category:</h2>
  <?php 
    $terms = get_terms( array(
        'taxonomy'   => 'recipe-category',
        'hide_empty' => false,
    ) );

    if($terms){
        ?>
        <div id="sidebar-tx" class="tx-sidebar">
            <?php
            foreach ($terms as $key => $term) {
                ?>
                <div class="tx-term">
                    <a href="<?php echo esc_url( get_term_link( $term ) ); ?>">
                        <h5><?php echo $term->name. " ( ".$term->count." )"; ?></h5>
                    </a>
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
</aside>