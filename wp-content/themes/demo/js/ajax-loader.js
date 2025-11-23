jQuery(document).ready(function($) {
    const servicesGrid = $('.services-grid');

    if (servicesGrid.length) {
        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: {
                action: 'load_services',
            },
            success: function(response) {
                servicesGrid.empty();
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
                    servicesGrid.html(html);
                } else {
                    servicesGrid.html('<p>No services found.</p>');
                }
            },
            error: function(error) {
                console.error('Error fetching services:', error);
                servicesGrid.html('<p>Error loading services.</p>');
            }
        });
    }
});