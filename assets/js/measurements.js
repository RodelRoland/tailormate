document.addEventListener('DOMContentLoaded', () => {
    const customerSelect = document.getElementById('customer_id');
    const garmentSelect = document.getElementById('garment_type');
    const measurementFields = document.querySelectorAll('[data-field-name]');

    if (!customerSelect || !garmentSelect) {
        return;
    }

    const garmentGroups = {
        Male: ['Shirt', 'Kaftan', 'Suit', 'Trousers'],
        Female: ['Dress', 'Blouse', 'Skirt', 'Trousers'],
        Other: ['Shirt', 'Kaftan', 'Suit', 'Dress', 'Blouse', 'Skirt', 'Trousers']
    };

    const fieldMap = {
        Shirt: [
            'neck', 'chest', 'shoulder', 'sleeve_length', 'armhole',
            'bicep', 'wrist', 'shirt_length', 'waist', 'hip'
        ],
        Kaftan: [
            'neck', 'chest', 'shoulder', 'sleeve_length', 'armhole',
            'bicep', 'wrist', 'shirt_length', 'waist', 'hip'
        ],
        Suit: [
            'neck', 'chest', 'shoulder', 'sleeve_length', 'armhole',
            'bicep', 'wrist', 'shirt_length', 'waist', 'hip',
            'thigh', 'knee', 'trouser_length', 'trouser_bottom'
        ],
        Trousers: [
            'waist', 'hip', 'thigh', 'knee', 'trouser_length',
            'trouser_bottom'
        ],
        Dress: [
            'bust', 'under_bust', 'bust_span', 'shoulder_to_bust',
            'shoulder', 'sleeve_length', 'armhole', 'bicep', 'wrist',
            'waist', 'hip', 'dress_length', 'waist_to_knee'
        ],
        Blouse: [
            'bust', 'under_bust', 'bust_span', 'shoulder_to_bust',
            'shoulder', 'sleeve_length', 'armhole', 'bicep', 'wrist',
            'waist', 'hip', 'blouse_length'
        ],
        Skirt: [
            'waist', 'hip', 'skirt_length', 'waist_to_knee'
        ]
    };

    function selectedGender() {
        const option = customerSelect.options[customerSelect.selectedIndex];
        return option ? option.dataset.gender || 'Other' : 'Other';
    }

    function filterGarments() {
        const gender = selectedGender();
        const allowed = garmentGroups[gender] || garmentGroups.Other;
        const currentValue = garmentSelect.value;

        Array.from(garmentSelect.options).forEach((option) => {
            if (option.value === '') {
                option.hidden = false;
                return;
            }

            option.hidden = !allowed.includes(option.value);
        });

        if (currentValue && !allowed.includes(currentValue)) {
            garmentSelect.value = '';
        }
    }

    function showRelevantFields() {
        const garment = garmentSelect.value;
        const allowedFields = fieldMap[garment] || [];

        measurementFields.forEach((wrapper) => {
            const fieldName = wrapper.dataset.fieldName;
            const input = wrapper.querySelector('input');

            if (allowedFields.includes(fieldName)) {
                wrapper.hidden = false;
            } else {
                wrapper.hidden = true;

                if (input) {
                    input.value = '';
                }
            }
        });
    }

    customerSelect.addEventListener('change', () => {
        filterGarments();
        showRelevantFields();
    });

    garmentSelect.addEventListener('change', showRelevantFields);

    filterGarments();
    showRelevantFields();
});
