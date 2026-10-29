/**
 * Accessible Tabs keyboard interaction.
 *
 * @author Khalid Sookia <khalid.sookia@iknsa.com>
 */
function accessibleTabsInit() {
  document.querySelectorAll('[data-accessible-tabs]').forEach(function (root) {
    const tabs = Array.from(root.querySelectorAll('[role="tab"]'));
    function activate(tab, moveFocus) {
      tabs.forEach(function (item) {
        const selected = item === tab;
        item.setAttribute('aria-selected', selected ? 'true' : 'false');
        item.tabIndex = selected ? 0 : -1;
        const panel = root.ownerDocument.getElementById(item.getAttribute('aria-controls'));
        if (panel) panel.hidden = !selected;
      });
      if (moveFocus !== false) tab.focus();
    }
    tabs.forEach(function (tab, index) {
      tab.addEventListener('click', function () { activate(tab); });
      tab.addEventListener('keydown', function (event) {
        if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        const next = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1 : (index + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
        activate(tabs[next]);
      });
  });
  if (tabs.length) activate(tabs[0], false);
  });
}

// Selon la version de WordPress, ce script est servi dans l'en-tête ou en pied de
// page : l'initialisation attend donc que le document soit construit, sans quoi
// aucun panneau ne serait replié et tous s'afficheraient à la fois.
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', accessibleTabsInit);
} else {
  accessibleTabsInit();
}
