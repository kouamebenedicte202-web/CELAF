// Import styles
import './scss/woocommerce.scss';

(($) => {
    const getNumber = (value, fallback = 0) => {
        const number = parseFloat(value);
        return Number.isNaN(number) ? fallback : number;
    };

    const normalizeQty = ($qty) => {
        const min = getNumber($qty.attr('min'), 0);
        const max = getNumber($qty.attr('max'), Infinity);
        const step = getNumber($qty.attr('step'), 1);

        let value = getNumber($qty.val(), min);

        // Snap to step
        value = Math.round(value / step) * step;

        // Clamp value
        value = Math.min(Math.max(value, min), max);

        $qty.val(value);
    };

    /* Plus / Minus buttons */
    $(document).on('click', '.qty-plus, .qty-minus', function () {
        const $button = $(this);
        const $qty = $button.closest('.quantity').find('input.qty');

        if (!$qty.length) return;

        const current = getNumber($qty.val());
        const min = getNumber($qty.attr('min'), 0);
        const max = getNumber($qty.attr('max'), Infinity);
        const step = getNumber($qty.attr('step'), 1);

        const newValue = $button.hasClass('qty-plus')
            ? Math.min(current + step, max)
            : Math.max(current - step, min);

        if (newValue !== current) {
            $qty.val(newValue).trigger('change');
        }
    });

    /* Block non-numeric input */
    $(document).on('input', 'input.qty', function () {
        this.value = this.value.replace(/[^0-9.]/g, '');
    });

    /* Normalize on blur & change */
    $(document).on('blur change', 'input.qty', function () {
        normalizeQty($(this));
    });
})(jQuery);
