;(function ($) {
    'use strict';
    //preloader
    $(window).on('load', function () {
        const preloaderEl = $('.univet-preloader');
        if (preloaderEl.length) {
            preloaderEl.delay(10).fadeOut(300);
        }
    });

    $(function () {
        const $window = $(window);
        
        // Page Scroll Progress
        if ($('.rs-page-scroll-progress').length) {
            const $items = $('.rs-page-scroll-progress');
            function updateScrollProgress() {
                const scrollTop = $window.scrollTop();
                const docHeight = $(document).height() - $window.height();
                const ratio = docHeight > 0 ? (scrollTop / docHeight) : 0;
                $items.each(function () {
                    const $el = $(this);
                    const max = parseFloat($el.data('max')) || 100;
                    const unit = $el.data('unit') || '%';
                    const reverse = $el.data('reverse') === true || $el.data('reverse') === 'true';
                    let progress = ratio * max;
                    if (reverse) {
                        progress = max - progress;
                    }
                    progress = Math.max(0, Math.min(progress, max));
                    $el.css('--rs-page-scroll-progress', progress + unit);
                });
            }
            $window.on('scroll', updateScrollProgress);
            $window.on('load resize', updateScrollProgress);
            updateScrollProgress();
        }

        // Scroll to top
        var totop = $('#rs-scroll-to-top');
        $window.on('scroll', function () {
            var scrollTop = $window.scrollTop();
            if (scrollTop > 150) {
                totop.fadeIn();
            } else {
                totop.fadeOut();
            }
        });
        totop.on('click', function () {
            $("html,body").animate({
                scrollTop: 0
            }, 500);
        });

        // Woocommerce quantity style
        if (!String.prototype.getDecimals) {
            String.prototype.getDecimals = function () {
                var num = this,
                    match = ('' + num).match(/(?:\.(\d+))?(?:[eE]([+-]?\d+))?$/);
                if (!match) {
                    return 0;
                }
                return Math.max(0, (match[1] ? match[1].length : 0) - (match[2] ? +match[2] : 0));
            }
        }

        // woocommerce Quantity "plus" and "minus" buttons
        $(document.body).on('click', '.plus, .minus', function () {
            var $qty = $(this).closest('.quantity').find('.qty'),
                currentVal = parseFloat($qty.val()),
                max = parseFloat($qty.attr('max')),
                min = parseFloat($qty.attr('min')),
                step = $qty.attr('step');
            // Format values
            if (!currentVal || currentVal === '' || currentVal === 'NaN') currentVal = 0;
            if (max === '' || max === 'NaN') max = '';
            if (min === '' || min === 'NaN') min = 0;
            if (step === 'any' || step === '' || step === undefined || parseFloat(step) === 'NaN') step = 1;

            // Change the value
            if ($(this).is('.plus')) {
                if (max && (currentVal >= max)) {
                    $qty.val(max);
                } else {
                    $qty.val((currentVal + parseFloat(step)).toFixed(step.getDecimals()));
                }
            } else {
                if (min && (currentVal <= min)) {
                    $qty.val(min);
                } else if (currentVal > 0) {
                    $qty.val((currentVal - parseFloat(step)).toFixed(step.getDecimals()));
                }
            }

            // Trigger change event
            $qty.trigger('change');
        });
    });
})(jQuery);