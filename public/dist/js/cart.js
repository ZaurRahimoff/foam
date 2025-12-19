$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function() {

    function initCart() {
        let cartCounter = Number($('.cart-counter').text());
        let route = $('.cart-counter').attr('route');

        $.ajax({
            method: 'GET',
            url: route,
            success: function(response) {
                $('.cart-counter').text(response.data.count)
                let modalFooter = $('.cart-modal-footer');
                let emptyCart = $('.empty-cart');

                if ( response.data.count > 0 ) {
                    modalFooter.css('display', 'initial');
                    emptyCart.css('display', 'none');
                } else {
                    modalFooter.css('display', 'none');
                    emptyCart.css('display', 'block');
                }
                
            }
        });

        let cartProductModal = $('.cart-modal');
        let cartProductsRoute = cartProductModal.attr('route');
        let cartProductList = $('.cart-modal-products');

        $.ajax({
            method: 'GET',
            url: cartProductsRoute,
            success: function(resposne) {
                cartProductList.html('');

                let totalPrice = 0;
                
                for ( item of resposne.data ) {
                    totalPrice += (Number(item.product.price) * item.quantity);
                    cartProductList.append(`
                        <div class="cart-modal-product">
                            <img src="${item.product.image}">
                            <div>
                                <a href="#">${item.product.title}</a>
                                <ul>
                                    <li>
                                        <span>${item.product.price} AZN x${item.quantity}</span>
                                    </li>
                                    <li>
                                        <span>${ Number(item.product.price) * item.quantity } AZN</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    `);
                }

                $('.total-cart').text(`Ümumi: ${totalPrice} AZN`);
            }
        });
    }

    initCart();

    $('.product-button').click(function() {
        
        let route = $(this).attr('route');

        $.ajax({
            method: 'POST',
            url: route,
            contentType: false,
            processData: false,
            success: function( response ) {
                const isMobile = window.matchMedia("(max-width: 768px)").matches;
                const position = isMobile ? "center" : "top-end";

                Swal.fire({
                    position: position,
                    icon: "success",
                    title: "Məhsul əlavə edildi",
                    showConfirmButton: false,
                    timer: 1500,
                    width: '200px',
                    customClass: {
                        popup: 'my-swal-popup',
                        title: 'my-swal-title',
                        icon: 'my-swal-icon'
                    }
                });
                initCart();
            }
        });
    });

    $('.product-button-short').click(function() {
        let route = $(this).attr('route');

        $.ajax({
            method: 'POST',
            url: route,
            contentType: false,
            processData: false,
            success: function( response ) {

                const isMobile = window.matchMedia("(max-width: 768px)").matches;
                const position = isMobile ? "center" : "top-end";

                Swal.fire({
                    position: position,
                    icon: "success",
                    title: "Məhsul əlavə edildi",
                    showConfirmButton: false,
                    timer: 1500,
                    width: '200px',
                    customClass: {
                        popup: 'my-swal-popup',
                        title: 'my-swal-title',
                        icon: 'my-swal-icon'
                    }
                });
                initCart();
            }
        });
    });

    $('.clear-cart').click(function() {
        let route = $(this).attr('route');

        $.ajax({
            method: 'GET',
            url: route,
            success: function(response) {

                const isMobile = window.matchMedia("(max-width: 768px)").matches;
                const position = isMobile ? "center" : "top-end";

                Swal.fire({
                    position: position,
                    icon: "success",
                    title: "Səbət təmizləndi",
                    showConfirmButton: false,
                    timer: 1500,
                    width: '200px',
                    customClass: {
                        popup: 'my-swal-popup',
                        title: 'my-swal-title',
                        icon: 'my-swal-icon'
                    }
                });
                initCart();
            }
        });
    });
});