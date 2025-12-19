function requestHandler() {
    $('form').on('submit', function() {
        
        const route = $(this).attr('route');
        const method = $(this).attr('method');
        const formObject = new FormData(this);

        $.ajax({
            url: route,
            method: method,
            data: formObject,
            processData: false,
            contentType: false,
            success: function(response) {
                window.location.href = response.redirect_url;
            }
        });
    });
}