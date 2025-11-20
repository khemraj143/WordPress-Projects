<?php
/*Template name: Recipe Add or Edit*/
$id = isset($_GET["id"]) ? $_GET["id"] : false;
$get_recipe = $id ? get_post($id, ARRAY_A) : "";
if ($get_recipe && !current_user_can('edit_post', $get_recipe["ID"])) {
    ?>
    <script>
        alert("You do not have permission to edit this post.");
        window.location.href = '<?php echo esc_url(admin_url()); ?>';
    </script>
    <?php
}

$ingredients = isset($get_recipe["ID"]) ? get_post_meta( $get_recipe["ID"], 'recipes-ingredients', true ) : "";
get_header();
?>
<section class="recipe-data full-width">
    <div class="container">
        <div class="rp-rows">            
            <form handle="recipe_posts" option="<?php echo $get_recipe ? 'modify-'.$id : 'add'; ?>" user="<?php echo get_current_user_id(); ?>" ajax-url="<?php echo admin_url('admin-ajax.php'); ?>" id="recipe-form" method="post" enctype="multipart/form-data">
                <div class="rp-editor">
                    <div class="post-editor">
                        <div class="editor-title">
                            <label for="wp-title" aria-label="Title"></label>
                            <input type="text" placeholder="Title" name="rp-title" id="wp-title" value="<?php echo isset($get_recipe['post_title']) ? $get_recipe['post_title'] : ''; ?>" required />
                        </div>
                        <div class="editor-slug">
                            <label for="wp-slug">Slug: <?php echo home_url("/recipe")."/"; ?></label>
                            <input type="text" name="rp-slug" id="wp-slug" value="<?php echo isset($get_recipe['post_name']) ? $get_recipe['post_name'] : ''; ?>">
                        </div>

                        <div class="editor-ingredients">
                            <label for="wp-ingredients">Ingredients list: </label>
                            <input type="text" name="ingredients" id="wp-ingredients" value="<?php echo $ingredients ? $ingredients : ''; ?>">
                        </div>
                        
                        <?php 
                            $content = isset($get_recipe['post_content']) ? do_shortcode($get_recipe['post_content']) : "";
                            $args = array(
                                'textarea_name' => 'editor-content',
                                'media_buttons' => true,
                                'tinymce' => array(
                                    'toolbar1' => 'bold,italic,underline,link,alignleft,aligncenter,alignright,bullist,numlist,blockquote,undo,redo,formatselect,fontselect,fontsizeselect',
                                    'menubar' => false,
                                    'plugins' => 'link,lists',
                                    'toolbar' => 'bold,italic,underline,link,alignleft,aligncenter,alignright,bullist,numlist,blockquote,undo,redo,formatselect,fontselect,fontsizeselect',
                                    'statusbar' => false,
                                ),
                            );
                            wp_editor($content, 'editor-content', $args);
                        ?>
                    </div>
                    <div class="posts-meta">
                        <div class="featured-img">
                        <?php if (isset($get_recipe["ID"]) && has_post_thumbnail($get_recipe["ID"])) { 
                            $image = wp_get_attachment_image_src(get_post_thumbnail_id($get_recipe['ID']), 'single-post-thumbnail'); ?>
                            <img src="<?php echo $image[0]; ?>" alt="<?php echo $get_recipe['post_title']; ?>" width="260" height="auto"/>
                        <?php } ?>
                            <input type="hidden" name="featured" id="feat-media" value="<?php echo (isset($get_recipe['ID']) && get_post_thumbnail_id($get_recipe['ID']) != 0) ? get_post_thumbnail_id($get_recipe['ID']) : ''; ?>">
                            <a href="#" class="ft-image <?php echo $get_recipe ? 'replace-img' : ''; ?>"><?php echo $get_recipe ? 'Replace Image' : 'Set Featured Image'; ?></a>
                        </div>
                        <div id="editor-term" class="post-term">
                            <label for="wp-term">Taxonomy:</label>
                            <input type="text" name="rp-term" placeholder="Serach or Add Terms" id="wp-term" data-terms="<?php echo (isset($get_recipe['ID']) && strip_tags( get_the_term_list( $get_recipe['ID'], 'recipe-category', '', ',') )) ? strip_tags( get_the_term_list( $get_recipe['ID'], 'recipe-category', '', ',') ) : ''; ?>">
                            <p class="info">Use a comma(,) for set terms.</p>
                            <?php
                                $get_terms = get_terms( array(
                                    'taxonomy'   => 'recipe-category',
                                    'hide_empty' => false,
                                ) );
                                if($get_terms){
                                    $term_list = isset($get_recipe['ID']) ? strip_tags( get_the_term_list( $get_recipe['ID'], 'recipe-category', '', ',' ) ) : "";
                                    $terms = $term_list ? explode(",",  $term_list) : array();
                                    ?>
                                    <div class="recipe-terms">
                                        <p>Choose Terms: </p>
                                        <div class="term-links">
                                    <?php
                                    foreach ($get_terms as $key => $term_obj) {
                                        $cls = (isset($terms) && in_array($term_obj->name, $terms)) ? "select" : "";
                                        ?>
                                            <a class="term-list <?php echo $cls; ?>" href="#" term="<?php echo $term_obj->term_id; ?>"><?php echo $term_obj->name; ?></a>
                                        <?php
                                    }
                                    ?>
                                    </div>
                                    </div>
                                    <?php
                                }
                            ?>
                        </div>
                        <input type="submit" name="save" value="<?php echo $get_recipe ? 'Update' : 'Publish'; ?>" class="sub-btn">
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<script type="text/javascript">
    jQuery(document).ready(function($) {
        // slug generate automatically
        $("body").on("click", function() {
            var title = $("#wp-title").val();
            var slug = $("#wp-slug").val();

            if (title && !slug) {
                var formattedTitle = title.toLowerCase().replace(/[^a-z0-9]+/g, '-');
                $("#wp-slug").val(formattedTitle);
            }
        });

        // Upload media jQuery
        var mediaUploader;

        $('.ft-image').click(function(e) {
            e.preventDefault();

            if (mediaUploader) {
                mediaUploader.open();
                return;
            }

            mediaUploader = wp.media.frames.file_frame = wp.media({
                title: 'Select or Upload a Media',
                button: {
                    text: 'Set Featured image'
                },
                multiple: false
            });

            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();    
                //console.log(attachment);
                if (attachment) {
                    $("#feat-media").val(attachment.id);

                    var imgTag = "<img src='" + attachment.url + "' alt='" + attachment.title + "' width='260' height='auto' >";

                    $('.ft-image').addClass("replace-img");
                    $('.ft-image').text("Replace Image");

                    var existingImg = $('.ft-image').siblings('img');
                    if (existingImg.length) {
                        existingImg.attr("src", attachment.url);
                        existingImg.attr("alt", attachment.title);
                    } else {
                        $('.ft-image').parent().append(imgTag);
                    }
                }
            });

            mediaUploader.open();
        });

        // Term search and inserted.
        $("#wp-term").keyup(function(event) {
            var inputVal = $(this).val().trim();
            var term = $(this).attr("data-terms");

            if (inputVal.indexOf(',') > -1 || event.key === "Enter") {
                $text = inputVal.split(',')[0];
                is_term = false;
                $(".term-list").each(function(){
                    if($text == $(this).text()){
                        $(this).addClass("select");
                        is_term = true;
                    }
                });

                if(!is_term){
                    $(this).parent().append('<p class="term-text">' + $text + ' <a class="term-remove">x</a></p>');
                }

                if (!term) {
                    $(this).attr("data-terms", $text);
                } else {
                    $(this).attr("data-terms", term + ',' + $text);
                }
                $(this).val('');
            }
        });

        // Terms remove
        $(document).on("click", ".term-remove", function(){
            var termText = $(this).closest(".term-text").contents().not(this).text().trim();
            var terms = $("#wp-term").attr("data-terms").split(',');

            const index = terms.indexOf(termText);
            if (index > -1) {
                terms.splice(index, 1);
                $("#wp-term").attr("data-terms", terms.toString());
                $(this).parent().remove();
                console.log(terms);
            }
        });

        // Submit form
        $("#recipe-form").on("submit", function(evt) {
            evt.preventDefault();
            
            var serializedData = $(this).serializeArray();

            var termField = serializedData.find(function(item) {
                return item.name === "rp-term";
            });

            if (termField && $("#wp-term").attr("data-terms")) {
                if($("#wp-term").val()){
                    termField.value = $("#wp-term").attr("data-terms") +','+ $("#wp-term").val();
                }else{
                    termField.value = $("#wp-term").attr("data-terms");
                }
            }
            //console.log(serializedData);
            $.post($(this).attr("ajax-url"), { recipe: serializedData, user: $(this).attr("user"), option: $(this).attr("option"), action: $(this).attr("handle") }, function(data) {
                console.log(data);
                console.log(serializedData);
                let res = JSON.parse(data);
                confirm(res.message);
                window.location.href = '<?php echo esc_url(home_url("admin")); ?>';
            });
        });

        $(document).on("click", ".term-list", function(){
            $(this).toggleClass("select");

            var terms_data = $("#wp-term").attr("data-terms");

            var terms = terms_data ? terms_data.split(",").map(function(term) {
                return term.trim();
            }) : [];

            $(".term-list").each(function(){
                $text = $(this).text();
                if($(this).hasClass("select")){
                    if (terms.indexOf($text.trim()) === -1) {
                        terms.push($text.trim());
                    }
                } else {
                    var index = terms.indexOf($text.trim());
                    if (index !== -1) {
                        terms.splice(index, 1);
                    }
                }
            });

            $("#wp-term").attr("data-terms", terms.join(", "));

            return false;
        });

    });
</script>

<?php wp_footer(); ?>