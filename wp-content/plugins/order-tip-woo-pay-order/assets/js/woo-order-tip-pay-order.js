(function($){

    var WooOrderTipPayOrder = {
        applyTipOnOrderPay: function() {

            setTimeout( function(){
                jQuery('.woocommerce').block({message: ''});
            }, 1000);

            jQuery.ajax({
                type: 'POST',
                url: wootippy.au,
                dataType: 'html',
                data: ({
                    action: 'apply_tip_existing_order',
                    orderId: wootippy.oid,
                    sessionTip: wootippy.stip,
                    security: wootippy.n3
                }),
                success: function (tipApplied) {
                    location.reload(true);
                }
            });

        },
        remoteTipFromOrder: function() {

            setTimeout( function(){
                jQuery('.woocommerce').block({message: ''});
            }, 1000);

            jQuery.ajax({
                type: 'POST',
                url: wootippy.au,
                dataType: 'html',
                data: ({
                    action: 'remove_tip_existing_order',
                    orderId: wootippy.oid,
                    security: wootippy.n4
                }),
                success: function (tipApplied) {
                    location.reload(true);
                }
            });

        }
    }

    jQuery(function($){
        jQuery(document).on('wootipplaced', function(evt){
            WooOrderTipPayOrder.applyTipOnOrderPay();
        });
        jQuery(document).on('wootipremove', function(evt){
            WooOrderTipPayOrder.remoteTipFromOrder();
        });
    });

})(jQuery);