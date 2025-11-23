jQuery(document).ready(function($) {
    const servicesContainer = $('.services-cards');

    if (servicesContainer.length) {
        $.ajax({
            url: home_ajax_obj.ajax_url,
            type: 'POST',
            data: {
                action: 'get_featured_services',
                nonce: home_ajax_obj.nonce,
            },
            success: function(response) {
                servicesContainer.empty(); // Clear the loader
                if (response.success && response.data.length > 0) {
                    let html = '';
                    response.data.forEach(function(service) {
                        html += '<div class="service-item">';
                        if (service.thumbnail) {
                            html += '<img src="' + service.thumbnail + '" alt="' + service.title + '" class="service-thumbnail">';
                        }
                        html += '<h3>' + service.title + '</h3>';
                        html += '<div class="service-excerpt">' + service.excerpt + '</div>';
                        html += '<a href="' + service.permalink + '" class="btn-primary">Learn More</a>';
                        html += '</div>';
                    });
                    servicesContainer.html(html);
                } else {
                    servicesContainer.html('<p>No featured services found.</p>');
                }
            },
            error: function(error) {
                console.error('Error fetching services:', error);
                servicesContainer.html('<p>Error loading services.</p>');
            }
        });
    }
});
