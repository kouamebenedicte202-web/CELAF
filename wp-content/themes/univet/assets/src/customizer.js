import './scss/customizer.scss';

(function ($) {

    // Custom Panel
    const customPanel = () => {
        const api = wp.customize;

        // Check is Submenu
        const isSubPanel = panel => {
            if (!panel || !panel.params) return false;

            const isCorrectType = panel.params.type === 'rs-custom-panel';
            const hasParentPanel = typeof panel.params.panel !== 'undefined';

            return isCorrectType && hasParentPanel;
        };

        // Reflow Panels after Customizer re-renders.
        api.bind('pane-contents-reflowed', () => {
            // Reflow nested panels
            const panels = [];

            api.panel.each(panel => {
                if (isSubPanel(panel)) {
                    panels.push(panel);
                }
            });

            panels.sort(api.utils.prioritySort).reverse();

            panels.forEach(panel => {
                const parent = $(`#sub-accordion-panel-${panel.params.panel}`);
                parent.children('.panel-meta').after(panel.headContainer);
            });
        });

        // Backup original Panel methods
        const originalPanelEmbed = wp.customize.Panel.prototype.embed;
        const originalPanelAttachEvents = wp.customize.Panel.prototype.attachEvents;
        const originalPanelIsActive = wp.customize.Panel.prototype.isContextuallyActive;

        // Extend Panel for nested (subpanel) support.
        wp.customize.Panel = wp.customize.Panel.extend({
            attachEvents() {
                originalPanelAttachEvents.call(this);

                if (!isSubPanel(this)) return;

                const panel = this;

                panel.expanded.bind(expanded => {
                    const parent = api.panel(panel.params.panel);
                    parent.contentContainer.toggleClass('current-panel-parent', expanded);
                });

                panel.container.find('.customize-panel-back')
                    .off('click keydown')
                    .on('click keydown', event => {
                        if (api.utils.isKeydownButNotEnterEvent(event)) return;
                        event.preventDefault();

                        if (panel.expanded()) {
                            api.panel(panel.params.panel).expand();
                        }
                    });
            },

            embed() {
                originalPanelEmbed.call(this);

                if (!isSubPanel(this)) return;

                const parent = $(`#sub-accordion-panel-${this.params.panel}`);
                parent.append(this.headContainer);
            },

            isContextuallyActive() {
                if (!isSubPanel(this)) {
                    return originalPanelIsActive.call(this);
                }

                const panel = this;
                const children = panel._children('panel', 'section');

                api.panel.each(child => {
                    if (child.params.panel === panel.id) {
                        children.push(child);
                    }
                });

                children.sort(api.utils.prioritySort);

                return children.some(child => child.active() && child.isContextuallyActive());
            }
        });
    }

    // Sortable Control
    const sortableControl = () => {
        wp.customize.controlConstructor['rs-sortable'] = wp.customize.Control.extend({
            ready() {
                const control = this;
                const $sortable = jQuery(control.container.find('ul.sortable').first());

                $sortable.sortable({
                    update: () => {
                        control.setting.set(control.getNewVal());
                    }
                }).disableSelection();

                $sortable.find('li').each((_, el) => {
                    const $li = jQuery(el);
                    const $eye = $li.find('i.visibility');

                    $eye.on('click', (e) => {
                        e.preventDefault();
                        $eye.toggleClass('dashicons-visibility-faint');
                        $li.toggleClass('invisible');
                    });

                    $li.on('click', () => {
                        control.setting.set(control.getNewVal());
                    });
                });
            },

            getNewVal() {
                const items = this.container.find('li');
                return [...items]
                    .filter(item => !jQuery(item).hasClass('invisible'))
                    .map(item => jQuery(item).data('value'));
            }
        });
    };

    // Dimensions Control
    const dimensionsControl = () => {
        wp.customize.controlConstructor['rs-dimensions'] = wp.customize.Control.extend({
            ready() {
                const control = this;
                const $wrapper = jQuery(control.container);

                const $inputs = $wrapper.find('.dimension-input');

                control.setting.bind(function (newVal) {
                    if (!newVal) {
                        $inputs.val('');
                        return;
                    }

                    const vals = newVal.split(' ');
                    ['top', 'right', 'bottom', 'left'].forEach((side, i) => {
                        const raw = vals[i] || '';
                        $wrapper.find(`.dimension-input[data-key="${side}"]`).val(raw.replace('px', ''));
                    });
                });

                $inputs.on('input change', function () {
                    let dimensions = [];

                    ['top', 'right', 'bottom', 'left'].forEach((side) => {
                        let val = $wrapper.find(`.dimension-input[data-key="${side}"]`).val().trim();
                        dimensions.push(val);
                    });

                    const allEmpty = dimensions.every(v => v === '');
                    let finalValue = '';

                    if (!allEmpty) {
                        finalValue = dimensions.map(v => v === '' ? '0px' : v + 'px').join(' ');
                    }

                    control.setting.set(finalValue);
                });
            }
        });
    };

    customPanel();
    sortableControl();
    dimensionsControl();
})(jQuery);
