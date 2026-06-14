$(function () {
    var $toast = $('<div class="toast"></div>').appendTo('body');

    function showToast(message) {
        $toast.text(message).addClass('show');
        setTimeout(function () { $toast.removeClass('show'); }, 2500);
    }

    function updateCartCount(count) {
        $('#cart-count').text(count);
    }

    // Mobile nav
    $('#nav-toggle').on('click', function () {
        $('.main-nav').toggleClass('open');
    });

    // Add to cart (listing cards)
    $(document).on('click', '.add-to-cart', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var id = $btn.data('id');

        $btn.prop('disabled', true);

        $.post('api/cart.php', { action: 'add', id: id, quantity: 1 }, function (res) {
            if (res.success) {
                updateCartCount(res.count);
                showToast(res.message);
            } else {
                showToast(res.message || 'Error adding to cart');
            }
        }, 'json').fail(function () {
            showToast('Something went wrong');
        }).always(function () {
            $btn.prop('disabled', false);
        });
    });

    // Add to cart (detail page)
    $('.add-to-cart-detail').on('click', function () {
        var $btn = $(this);
        var id = $btn.data('id');
        var qty = parseInt($('#quantity').val(), 10) || 1;

        $btn.prop('disabled', true);

        $.post('api/cart.php', { action: 'add', id: id, quantity: qty }, function (res) {
            if (res.success) {
                updateCartCount(res.count);
                showToast(res.message);
            } else {
                showToast(res.message || 'Error adding to cart');
            }
        }, 'json').fail(function () {
            showToast('Something went wrong');
        }).always(function () {
            $btn.prop('disabled', false);
        });
    });

    // Quantity buttons (detail page)
    $('.add-to-cart-form .qty-btn').on('click', function () {
        var $input = $('#quantity');
        var val = parseInt($input.val(), 10) || 1;
        var max = parseInt($input.attr('max'), 10) || 99;

        if ($(this).data('action') === 'increase' && val < max) {
            $input.val(val + 1);
        } else if ($(this).data('action') === 'decrease' && val > 1) {
            $input.val(val - 1);
        }
    });

    // Cart quantity update
    $(document).on('click', '.cart-qty', function () {
        var $row = $(this).closest('tr');
        var $input = $row.find('.cart-quantity');
        var val = parseInt($input.val(), 10) || 1;
        var id = $row.data('id');

        if ($(this).data('action') === 'increase') {
            val++;
        } else if (val > 1) {
            val--;
        }

        $input.val(val);
        updateCartItem(id, val, $row);
    });

    $(document).on('change', '.cart-quantity', function () {
        var $row = $(this).closest('tr');
        var val = Math.max(1, parseInt($(this).val(), 10) || 1);
        $(this).val(val);
        updateCartItem($row.data('id'), val, $row);
    });

    function updateCartItem(id, qty, $row) {
        $.post('api/cart.php', { action: 'update', id: id, quantity: qty }, function (res) {
            if (res.success) {
                updateCartCount(res.count);
                $('#cart-total').text('$' + res.total);
                var price = parseFloat($row.find('td').eq(1).text().replace('$', ''));
                $row.find('.cart-subtotal').text('$' + (price * qty).toFixed(2));
            } else {
                showToast(res.message || 'Could not update');
            }
        }, 'json');
    }

    // Remove from cart
    $(document).on('click', '.cart-remove', function () {
        var id = $(this).data('id');
        var $row = $(this).closest('tr');

        $.post('api/cart.php', { action: 'remove', id: id }, function (res) {
            if (res.success) {
                updateCartCount(res.count);
                $row.fadeOut(300, function () {
                    $(this).remove();
                    if ($('.cart-table tbody tr').length === 0) {
                        location.reload();
                    } else {
                        $('#cart-total').text('$' + res.total);
                    }
                });
            }
        }, 'json');
    });
});
