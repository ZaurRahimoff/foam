$(document).ready(function() {

    var price = Number($('.total-order-price').text());

    var dts = $('.delivery_type_selected');
    if ( price >= 50 ) {

        if ( dts.attr('type-id') == 1 ) {
            $('#cargo-price').text( 0.00 );
        } else {
            $('#cargo-price').text( $(dts).attr('type-price') );
        }
    } else {
        $('#cargo-price').text( $(dts).attr('type-price') );
    }

    function initTotalPrice() {
        let currentTypePrice = Number($('.delivery_type_selected').attr('type-price'));

        if ( price >= 50 ) {
            if ( $('.delivery_type_selected').attr('type-id') == 2 ) {
                $('.total-order-price').text( price + currentTypePrice );
            } else {
                $('.total-order-price').text( price + 0 );
            }
            
        } else {
            $('.total-order-price').text( price + currentTypePrice );
        }
    }

    initTotalPrice();

    $('.delivery_type').click(function() {
        $('.delivery_type').removeClass('delivery_type_selected');
        $('.delivery_type').addClass('delivery_type_unselected');

        $(this).removeClass('delivery_type_unselected');
        $(this).addClass('delivery_type_selected');

        $('#delivery_type_id').val( $(this).attr('type-id') );
        
        $('#cargo-price').text( (
            price >= 50
            ? (
                $('.delivery_type_selected').attr('type-id') == 2
                ? $('.delivery_type_selected').attr('type-price')
                : 0.00
            )
            : $('.delivery_type_selected').attr('type-price')
        ) );

        initTotalPrice();
    });

    function handleOrder(payload) {
        $.ajax({
            method: 'POST',
            url: '/order/submit',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            success:function(response){
                Swal.fire({
                    icon: "success",
                    title: "Uğurlu",
                    text: response.message,
                    confirmButtonText: "OK"
                }).then((result) => {
                    if ( result.isConfirmed ) {
                        window.location.href = '/account/page/orders'
                    }
                });
            },
            error: function() {
                Swal.fire({
                    icon: "error",
                    title: "Xəta baş verdi",
                    text: "Zəhmət olmasa bütün xanaları doldurun!",
                });
            }
        });
    }

    $('#city').change(function() {
        
        const regionSelector = $('#region-selector');

        if ( $(this).val() === 'Bakı'  ) {
            regionSelector.show();
            $('.via_card').show();
        } else {
            regionSelector.val('');
            regionSelector.hide();
            $('.via_card').hide();
            $('#payment-type').val( 'card' );
        }
    });

    $('.payment_type').click(function() {
        $('.payment_type').removeClass('payment_type_selected');
        $('.payment_type').addClass('payment_type_unselected');

        $('#payment-type').val( $(this).attr('action-type') );

        $(this).removeClass('payment_type_unselected');
        $(this).addClass('payment_type_selected');
    });

    $('#submit-order').click(function() {

        const address           = $('#address').val();
        const city              = $('#city').val();
        const region            = $('#region').val();
        const phone             = $('#phone').val();
        const note              = $('#note').val();
        const paymentType       = $('#payment-type').val();
        const deliveryTypeId    = $('#delivery_type_id').val();
        const route             = $(this).attr('route');

        const payload = {
            delivery: {},
            note: null,
            phone: null
        }

        const onlinePayment = {
            // 'card': '/order/request-epoint', 
            'wallet': '/order/request-wallet',
            'card': '/order/request-msol',
            'bonus': '/account/check-bonus'
        }

        let paymentTypeIsCash = (paymentType === 'cash');

        if ( address != '' )        { payload['delivery']['address'] = address; }
        
        if ( note != '' )           { payload['note'] = note; }
        if ( phone != ' ')          { payload['phone'] = phone; }
        if ( paymentType != '' )    { payload['payment_type'] = paymentType; }
        if ( deliveryTypeId != '' ) { payload['delivery_type_id'] = deliveryTypeId; }

        if ( city != '' ) {

            if ( city === 'Bakı' ) {
                payload['delivery']['city'] = city;

                if ( region != '' ) {
                    payload['delivery']['region'] = region;
                }
            } else {
                payload['delivery']['city'] = city; 
            }
            
        }

        if ( city !== 'Bakı' && deliveryTypeId == '2' ) {

            Swal.fire({
                icon: "error",
                title: "Uğursuz",
                text: "Paytaxt olmayan regiona express kuryer xidməti mümkün deyil",
            });

            return;
        }

        if ( city !== 'Bakı' && paymentType === 'cash' ) {

            Swal.fire({
                icon: "error",
                title: "Uğursuz",
                text: "Paytaxt olmayan qapıda ödəmə mümkün deyil",
            });

            return;
        }

        if ( paymentType === 'cash' ) {
            handleOrder(payload);
        } else if ( paymentType === 'wallet' ) {

            $.ajax({
                type: 'POST',
                url: onlinePayment['msol'],
                data: {
                    amount: $('.total-order-price').text()
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function( response ) {
                    if ( response.data.status === 'success' ) {
                        Swal.fire({
                            title: 'Apple/Google Pay',
                            html: `<iframe
                                src="${response.data.payment_url}"
                                width="100%" height="400px"
                                style="border:none;"
                                allow="payment *; fullscreen; autoplay"
                                sandbox="allow-forms allow-scripts allow-same-origin allow-popups"
                            ></iframe>`,
                            width: 600,
                            showCloseButton: false,
                            showConfirmButton: false,
                            allowOutsideClick: false,
                            backdrop: true
                        });

                        window.addEventListener('message', function(event) {
                            
                            if ( event.data.status === 'success' ) {
                                handleOrder(payload);
                            } else {
                                alert('Xəta');
                            }
                        });
                    }
                },
                complete: function() {
                    $('#loader').hide();
                }
            });
        } else if ( paymentType === 'bonus' ) {

            $.ajax({
                type: 'POST',
                url: onlinePayment[paymentType],
                data: {
                    total_order: $('.total-order-price').text()
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function( response ) {
                    if ( response.success == false ) {
                        Swal.fire({
                            icon: "error",
                            title: "Uğursuz",
                            text: "Bonus balansında kifayət qədər məbləğ yoxdur",
                        });
                    } else {
                        handleOrder(payload);
                    }
                },
                complete: function() {
                    $('#loader').hide();
                }
            });
            
        } else if (paymentType === 'card')  {

            $.ajax({
                type: 'POST',
                url: onlinePayment[paymentType],
                data: {
                    amount: $('.total-order-price').text()
                },
                beforeSend: function() {
                    $('#loader').show();
                },
                success: function( response ) {
                    const transactionId = response.transactionId;

                    payload['transaction_id'] = transactionId;
                    payload['order_id'] = response.order_id;

                    Swal.fire({
                        title: 'Ödəniş Pəncərəsi',
                        html: `<iframe src="${response.url}" width="100%" height="400px" style="border:none;"></iframe>`,
                        width: 600,
                        showCloseButton: false,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        backdrop: true
                    });

                    const checkStatusInterval = setInterval(() => {
                        $.ajax({
                            type: 'GET',
                            url: `/check-status/${transactionId}`,
                            // data: {transaction: transactionId},
                            success: function( statusResponse ) {

                                if ( statusResponse.status === 'success' ) {
                                    handleOrder(payload);
                                }
                            }
                        });
                    }, 3000);
                },
                complete: function() {
                    $('#loader').hide();
                }
            });
        }
    });
});