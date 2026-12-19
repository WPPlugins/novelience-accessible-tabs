/**
 * Accessible Tabs editor component.
 *
 * The editor shows the tabs as they appear on the page: choose a tab in the strip, then edit its title and content below.
 *
 * @author Novelience
 */
(function (blocks, element, components, i18n, blockEditor) {
  const el = element.createElement;
  const __ = i18n.__;
  const domain = 'novelience-accessible-tabs';

  blocks.registerBlockType('accessible-tabs/tabs', {
    edit: function (props) {
      const tabs = props.attributes.tabs || [];
      const state = element.useState(0);
      const active = Math.min(state[0], Math.max(tabs.length - 1, 0));
      const setActive = state[1];
      const blockProps = blockEditor.useBlockProps({className: 'novelience-tabs-editor'});
      const current = tabs[active] || {title: '', content: ''};
      const update = function (field, value) {
        const next = tabs.slice();
        next[active] = Object.assign({}, current, {[field]: value});
        props.setAttributes({tabs: next});
      };
      const label = function (tab, index) {
        /* translators: %d: position of the tab in the group. */
        return tab.title || i18n.sprintf(__('Tab %d', domain), index + 1);
      };

      return el('div', blockProps,
        el('div', {className: 'novelience-tabs-editor__strip', role: 'group', 'aria-label': __('Choose the tab to edit', domain)},
          tabs.map(function (tab, index) {
            return el('button', {
              key: index,
              type: 'button',
              className: 'novelience-tabs-editor__tab' + (tab.title ? '' : ' is-untitled'),
              'aria-pressed': index === active ? 'true' : 'false',
              onClick: function () { setActive(index); }
            }, label(tab, index));
          }),
          el(components.Button, {
            variant: 'secondary',
            className: 'novelience-tabs-editor__add',
            onClick: function () {
              props.setAttributes({tabs: tabs.concat({title: '', content: ''})});
              setActive(tabs.length);
            }
          }, __('Add tab', domain))
        ),
        el('div', {className: 'novelience-tabs-editor__panel'},
          el(components.TextControl, {
            label: __('Title', domain),
            value: current.title || '',
            help: current.title ? undefined : __('A tab without a title is not shown on the page.', domain),
            onChange: function (value) { update('title', value); }
          }),
          el(components.TextareaControl, {
            label: __('Content', domain),
            value: current.content || '',
            rows: 5,
            help: __('Separate paragraphs with an empty line. Simple HTML such as links is kept.', domain),
            onChange: function (value) { update('content', value); }
          }),
          el(components.Button, {
            isDestructive: true,
            variant: 'tertiary',
            disabled: tabs.length < 2,
            onClick: function () {
              props.setAttributes({tabs: tabs.filter(function (_, itemIndex) { return itemIndex !== active; })});
              setActive(Math.max(active - 1, 0));
            }
          }, __('Remove tab', domain))
        )
      );
    },
    save: function () { return null; }
  });

  // The metadata default stays in English for already saved blocks without
  // explicit attributes. Only newly inserted blocks receive localized text.
  const localizedTabs = [{
    title: __('First tab', domain),
    content: __('Content', domain)
  }];
  blocks.registerBlockVariation('accessible-tabs/tabs', {
    name: 'novelience-localized-default',
    title: __('Novelience Accessible Tabs', domain),
    isDefault: true,
    scope: ['inserter'],
    attributes: {tabs: localizedTabs},
    example: {
      attributes: {
        tabs: localizedTabs.concat({
          /* translators: %d: position of the tab in the group. */
          title: i18n.sprintf(__('Tab %d', domain), 2),
          content: __('Content', domain)
        })
      }
    }
  });
})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.i18n, window.wp.blockEditor);
