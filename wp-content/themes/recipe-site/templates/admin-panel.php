<?php
/*Template name: Admin Panel*/
get_header(); ?>
<section class="recipe-posts full-width">
    <div class="container">
        <div class="rp-rows">
            <div class="rp-col-4 rp-sm-12">
                <ul class="links">
                    <li><a href="/admin" link="true">All Recipes</a></li>
                    <li><a href="/admin/add-recipe/">Add Recipe</a></li>
                    <li><a href="/admin/taxonomy">Taxonomies</a></li>
                </ul>
            </div>
            <div class="rp-col-8 rp-sm-12">
                <div id="recipes" class="show-post">
                </div>
                <div id="error-msg" class="blank-post" style="display:none">
                    <p>Sorry, no recipes were found!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    jQuery(document).ready(function($){
        let recipe = '<?php echo home_url()."/wp-json/wp/v2/recipe"; ?>';
        var recipe_html = "";
    
        async function fetchRecipeData() {
            try {
                let response = await fetch(recipe);
                let posts = await response.json();
                //console.log(posts);
                if(!posts.length > 0) $('#error-msg').show();
                for (let data of posts) {
                    let mediaUrl = '/wp-content/uploads/2025/01/Image-Not-Found.jpg';

                    if (data.featured_media) {
                        let mediaResponse = await fetch('<?php echo home_url(); ?>/wp-json/wp/v2/media/' + data.featured_media);
                        let media = await mediaResponse.json();
                        mediaUrl = media.source_url;
                    }

                    let content = `${data.content.rendered ? data.content.rendered : data.excerpt.rendered}`;

                    recipe_html += `
                    <div class="article">
                        <div class="post-img">
                            <img src="${mediaUrl}" alt="${data.title.rendered}" />
                        </div>
                        <div class="post-content">
                            <div class="post-title">
                                <h2>${data.title.rendered}</h2>
                            </div>
                            <div class="post-excerpt">
                                ${data.excerpt.rendered}
                            </div>
                        </div>
                        <div class="post-action">
                            <a href="${data.link}" class="view" title="View"><span class="dashicons dashicons-admin-site"></span></a>
                            <a href="/admin/edit-recipe/?id=${data.id}" class="edit" title="Edit"><span class="dashicons dashicons-edit-page"></span></a>
                            <a href="#" onclick="recipe_delete(this);" data-id="${data.id}" ajax-url="<?php echo admin_url('admin-ajax.php'); ?>" user="<?php echo get_current_user_id(); ?>" class="delete" title="Delete"><span class="dashicons dashicons-trash"></span></a>
                        </div>
                    </div>`;
                }

            $('#recipes').append(recipe_html);
            } catch (error) {
                console.error('Error fetching posts or media:', error);
            }
        }

        fetchRecipeData();
    });

    function recipe_delete(el) {
        var element = jQuery(el);
        var id = element.data("id");
        var user = element.attr("user");
        var ajaxUrl = element.attr("ajax-url");
        var homeUrl = '<?php echo esc_url(home_url("admin")); ?>';

        jQuery.post(ajaxUrl, { recipe_id: id, user: user, action: "delete_request" }, function(data) {
            console.log(data);
            let res = JSON.parse(data);
            confirm(res.message);
            window.location.href = homeUrl;
        });
        return false;
    }

</script>
<?php get_footer(); ?>