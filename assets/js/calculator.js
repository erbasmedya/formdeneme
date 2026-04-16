document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('calculator-form');
    const widthInput = document.getElementById('width');
    const heightInput = document.getElementById('height');
    const priceDisplay = document.getElementById('calculated-price');
    const basePrice = parseFloat(document.getElementById('base_price').value);

    function calculate() {
        let total = basePrice;
        const w = parseFloat(widthInput.value) / 100; // cm to m
        const h = parseFloat(heightInput.value) / 100; // cm to m
        const area = w * h;
        const perimeter = (w + h) * 2;

        // Base price can be considered as price for 1m2 if we want to mirror bipencere
        // In this implementation, basePrice is the minimum cost.

        const optionInputs = document.querySelectorAll('.option-input');
        optionInputs.forEach(input => {
            if (input.type === 'radio' && !input.checked) return;

            let selectedOption;
            if (input.tagName === 'SELECT') {
                selectedOption = input.options[input.selectedIndex];
            } else {
                selectedOption = input;
            }

            if (selectedOption && selectedOption.dataset.price) {
                const modifier = parseFloat(selectedOption.dataset.price);
                const type = selectedOption.dataset.type;

                if (type === 'fixed') {
                    total += modifier;
                } else if (type === 'percent') {
                    total += basePrice * (modifier / 100);
                } else if (type === 'per_m2') {
                    total += modifier * area;
                }
            }
        });

        // Simple area based scaling if needed (optional adjustment)
        // If 100x100 is base, and 120x100 is +20%
        // We can use: total = total * (area / 1.0) or similar.
        // For now, let's keep it simple as defined by modifiers.

        priceDisplay.textContent = new Intl.NumberFormat('tr-TR', { style: 'currency', currency: 'TRY' }).format(total);
    }

    form.addEventListener('input', calculate);
    calculate(); // Initial calculation
});
