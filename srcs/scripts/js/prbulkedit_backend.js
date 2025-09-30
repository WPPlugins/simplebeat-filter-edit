document.addEventListener("DOMContentLoaded", function () {
   toggleByRadioValueMap('woopy_sale_mod', {'set': '#woopy_set_slpr'});
});

 /**
   * Show/Hide multiple elements from selected value of radio input
   * @param {string} radioName - name of radio inputs
   * @param {Object} valueToSelectorMap - object with radio selector and value
   */
  function toggleByRadioValueMap(radioName, valueToSelectorMap) {
      const radios = document.querySelectorAll(`input[name="${radioName}"]`);
      const allSelectors = Object.values(valueToSelectorMap).map(sel => document.querySelector(sel)).filter(el => el);

      function updateDisplay() {
          const selected = document.querySelector(`input[name="${radioName}"]:checked`);
          const selectedValue = selected ? selected.value : null;

          allSelectors.forEach(el => {
            el.style.display = 'none';
          });

          if (selectedValue && valueToSelectorMap[selectedValue]) {
            const el = document.querySelector(valueToSelectorMap[selectedValue]);
            if (el) el.style.display = 'block';
          }
      }

      // default
      updateDisplay();

      // Listeners
      radios.forEach(radio => {
        radio.addEventListener('change', updateDisplay);
      });
  } 

// enable Select2 library
jQuery(document).ready(function($) {
    jQuery('#filter_pr_cat').select2();
    jQuery('#filter_pr_tag').select2();
    jQuery('#remove_pr_cat').select2();
    jQuery('#add_pr_cat').select2();
    jQuery('#remove_pr_tag').select2();
    jQuery('#add_pr_tag').select2();
});