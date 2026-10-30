/**
 * Accessible Tabs editor component.
 *
 * @author Novelience
 */
(function (blocks, element, components, i18n) {
  const el = element.createElement;
  blocks.registerBlockType('accessible-tabs/tabs', {
    edit: function (props) {
      const tabs = props.attributes.tabs || [];
      return el('div', {}, tabs.map(function (tab, index) {
        /* translators: %d: position of the tab in the group. */
        const tabLabel = i18n.sprintf(i18n.__('Tab %d', 'novelience-accessible-tabs'), index + 1);
        return el('fieldset', {key: index},
          el('legend', {}, tabLabel),
          el(components.TextControl, {label: i18n.__('Title', 'novelience-accessible-tabs'), value: tab.title, onChange: function (value) {
            const next = tabs.slice(); next[index] = Object.assign({}, tab, {title: value}); props.setAttributes({tabs: next});
          }}),
          el(components.TextareaControl, {label: i18n.__('Content', 'novelience-accessible-tabs'), value: tab.content, onChange: function (value) {
            const next = tabs.slice(); next[index] = Object.assign({}, tab, {content: value}); props.setAttributes({tabs: next});
          }}),
          el(components.Button, {
            isDestructive: true,
            variant: 'tertiary',
            disabled: tabs.length < 2,
            onClick: function () { props.setAttributes({tabs: tabs.filter(function (_, itemIndex) { return itemIndex !== index; })}); }
          }, i18n.__('Remove tab', 'novelience-accessible-tabs'))
        );
      }).concat(el(components.Button, {variant: 'secondary', onClick: function () { props.setAttributes({tabs: tabs.concat({title: '', content: ''})}); }}, i18n.__('Add tab', 'novelience-accessible-tabs'))));
    },
    save: function () { return null; }
  });

  // The metadata default stays in English for already saved blocks without
  // explicit attributes. Only newly inserted blocks receive localized text.
  blocks.registerBlockVariation('accessible-tabs/tabs', {
    name: 'novelience-localized-default',
    title: i18n.__('Novelience Accessible Tabs', 'novelience-accessible-tabs'),
    isDefault: true,
    scope: ['inserter'],
    attributes: {
      tabs: [{
        title: i18n.__('First tab', 'novelience-accessible-tabs'),
        content: i18n.__('Content', 'novelience-accessible-tabs')
      }]
    }
  });
})(window.wp.blocks, window.wp.element, window.wp.components, window.wp.i18n);
