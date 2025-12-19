$(document).ready(function() {

    function initFavorites() {
        let counter = $('#favorite_count');
        let counterRoute = counter.attr('route');

        $.ajax({
            method: 'GET',
            url: counterRoute,
            success: function(response) {
                counter.text(response.data);
            }
        });
    }

    initFavorites();

    $('.add-favorite').click(function() {
        let route = $(this).attr('route');

        $.ajax({
            method: 'POST',
            url: route,
            contentType: false,
            processData: false,
            success: function( response ) {
                Swal.fire({
                    icon: "success",
                    title: "Uğurlu",
                    text: response.message,
                });

                initFavorites();
            },
            error: function( response ) {
                Swal.fire({
                    icon: "error",
                    title: "Uğursuz",
                    text: "Bu məhsul səbətdə mövcuddur",
                });
            }
        });
    });

    $('.drop-favorite').click(function() {
        let route = $(this).attr('route');

        $.ajax({
            method: 'POST',
            url: route,
            contentType: false,
            processData: false,
            success: function( response ) {
                window.location.reload();
            },
            error: function( response ) {
                Swal.fire({
                    icon: "error",
                    title: "Uğursuz",
                    text: "XƏta baş verdi",
                });
            }
        });
    });
});