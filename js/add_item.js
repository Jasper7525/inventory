document.addEventListener('DOMContentLoaded', function() {
    const deviceTypeSelect = document.getElementById('deviceType');
    const specificFieldsDiv = document.getElementById('specificFields');
    const quantityInput = document.getElementById('quantity');
    const minusBtn = document.getElementById('minusBtn');
    const plusBtn = document.getElementById('plusBtn');
    const addItemForm = document.getElementById('addItemForm');
    const messageDiv = document.getElementById('message');

    deviceTypeSelect.addEventListener('change', function() {
        const selectedType = this.value;
        specificFieldsDiv.innerHTML = ''; 

        if (selectedType === 'Laptop') {
            specificFieldsDiv.innerHTML += `
                <label for="processor">Processor:</label>
                <input type="text" id="processor" name="processor">
                <label for="ramGb">RAM (GB):</label>
                <input type="number" id="ramGb" name="ramGb">
                <label for="storageGb">Storage (GB):</label>
                <input type="number" id="storageGb" name="storageGb">
                <label for="storageType">Storage Type:</label>
                <select id="storageType" name="storageType">
                    <option value="SSD">SSD</option>
                    <option value="HDD">HDD</option>
                </select>
            `;
        } else if (selectedType === 'Monitor') {
            specificFieldsDiv.innerHTML += `
                <label for="screenSizeInch">Screen Size (inch):</label>
                <input type="number" id="screenSizeInch" name="screenSizeInch">
            `;
        } else if (selectedType === 'Printer') {
            specificFieldsDiv.innerHTML += `
                <label for="printerType">Printer Type:</label>
                <input type="text" id="printerType" name="printerType">
            `;
        } else if (selectedType === 'UPS') {
            specificFieldsDiv.innerHTML += `
                <label for="capacityVa">Capacity (VA):</label>
                <input type="number" id="capacityVa" name="capacityVa">
            `;


        }
    });

    // Quantity controls
    plusBtn.addEventListener('click', () => {
        quantityInput.value = parseInt(quantityInput.value) + 1;
    });

    minusBtn.addEventListener('click', () => {
        if (parseInt(quantityInput.value) > 1) {
            quantityInput.value = parseInt(quantityInput.value) - 1;
        }
    });

    addItemForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(this);
        const data = {};
        formData.forEach((value, key) => {
            data[key] = value;
        });



        fetch('api/add_item_api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                messageDiv.textContent = result.message;
                messageDiv.style.color = 'green';
                addItemForm.reset(); 
                specificFieldsDiv.innerHTML = ''; 
                quantityInput.value = 1; 
            } else {
                messageDiv.textContent = result.message;
                messageDiv.style.color = 'red';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            messageDiv.textContent = 'An error occurred while adding the item.';
            messageDiv.style.color = 'red';
        });
    });
});