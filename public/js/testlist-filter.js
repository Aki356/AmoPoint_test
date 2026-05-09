(function () {
    'use strict';

    function findTypeSelect() {
        var selects = Array.prototype.slice.call(document.querySelectorAll('select'));

        return selects.find(function (select) {
            var name = (select.getAttribute('name') || '').toLowerCase();
            var id = (select.getAttribute('id') || '').toLowerCase();
            var label = findLabelText(select).toLowerCase();

            return name.includes('type') || name.includes('tip') || name.includes('тип') ||
                id.includes('type') || id.includes('tip') || id.includes('тип') ||
                label.includes('тип');
        }) || selects[0] || null;
    }

    function findLabelText(field) {
        if (field.id) {
            var labelByFor = document.querySelector('label[for="' + CSS.escape(field.id) + '"]');
            if (labelByFor) {
                return labelByFor.textContent || '';
            }
        }

        var parentLabel = field.closest('label');
        return parentLabel ? parentLabel.textContent || '' : '';
    }

    function findFieldWrapper(field) {
        return field.closest('.form-group, .field, .row, label, p, div') || field.parentElement || field;
    }

    function filterFields() {
        var typeSelect = findTypeSelect();

        if (!typeSelect) {
            return;
        }

        var selectedValue = String(typeSelect.value || '').trim();
        var fields = document.querySelectorAll('input[name], textarea[name], select[name]');

        fields.forEach(function (field) {
            if (field === typeSelect) {
                return;
            }

            var fieldName = field.getAttribute('name') || '';
            var shouldShow = selectedValue !== '' && fieldName.includes(selectedValue);
            var wrapper = findFieldWrapper(field);

            wrapper.style.display = shouldShow ? '' : 'none';
        });
    }

    function init() {
        var typeSelect = findTypeSelect();

        if (!typeSelect) {
            return;
        }

        typeSelect.addEventListener('change', filterFields);
        filterFields();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
