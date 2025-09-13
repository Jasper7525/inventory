document.addEventListener('DOMContentLoaded', function() {
    const itemSearchInput = document.getElementById('itemSearch');
    const searchResultsDiv = document.getElementById('searchResults');
    const selectedItemsDiv = document.getElementById('selectedItems');
    const deploymentForm = document.getElementById('deploymentForm');
    const messageDiv = document.getElementById('message');
    const deployedItemsSummaryDiv = document.getElementById('deployedItemsSummary');

    let selectedDevices = []; // To hold device_id and other details of selected items

    itemSearchInput.addEventListener('input', debounce(function() {
        const query = this.value.trim();
        if (query.length > 1) { // Minimum 3 characters to search
            fetch(`api/data_api.php?action=searchAvailableDevices&query=${query}`)
                .then(response => response.json())
                .then(data => {
                    searchResultsDiv.innerHTML = '';
                    if (data.length > 0) {
                        data.forEach(device => {
                            // Check if the device is already selected
                            if (!selectedDevices.some(d => d.device_id === device.device_id)) {
                                const deviceDiv = document.createElement('div');
                                deviceDiv.innerHTML = `
                                    <span>${device.device_type} - ${device.make_model} (S/N: ${device.serial_number})</span>
                                    <button type="button" class="add-item-btn" data-device-id="${device.device_id}"
                                            data-device-type="${device.device_type}"
                                            data-make-model="${device.make_model}"
                                            data-serial-number="${device.serial_number}">Add</button>
                                `;
                                searchResultsDiv.appendChild(deviceDiv);
                            }
                        });
                    } else {
                        searchResultsDiv.innerHTML = '<p>No items found.</p>';
                    }
                })
                .catch(error => console.error('Error searching items:', error));
        } else {
            searchResultsDiv.innerHTML = '';
        }
    }, 300)); // Debounce to prevent too many requests

    searchResultsDiv.addEventListener('click', function(event) {
        if (event.target.classList.contains('add-item-btn')) {
            const btn = event.target;
            const device = {
                device_id: parseInt(btn.dataset.deviceId),
                device_type: btn.dataset.deviceType,
                make_model: btn.dataset.makeModel,
                serial_number: btn.dataset.serialNumber
            };
            selectedDevices.push(device);
            renderSelectedItems();
            itemSearchInput.value = ''; // Clear search input
            searchResultsDiv.innerHTML = ''; // Clear search results
        }
    });

    selectedItemsDiv.addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-item-btn')) {
            const deviceIdToRemove = parseInt(event.target.dataset.deviceId);
            selectedDevices = selectedDevices.filter(d => d.device_id !== deviceIdToRemove);
            renderSelectedItems();
        }
    });

    function renderSelectedItems() {
        selectedItemsDiv.innerHTML = '';
        deployedItemsSummaryDiv.innerHTML = ''; // Clear summary too

        if (selectedDevices.length === 0) {
            selectedItemsDiv.innerHTML = '<p>No items selected for deployment.</p>';
            deployedItemsSummaryDiv.innerHTML = '<p>No items selected.</p>';
            return;
        }

        const counts = {};
        selectedDevices.forEach(device => {
            const deviceDiv = document.createElement('div');
            deviceDiv.innerHTML = `
                <span>${device.device_type} - ${device.make_model} (S/N: ${device.serial_number})</span>
                <button type="button" class="remove-item-btn" data-device-id="${device.device_id}">Remove</button>
            `;
            selectedItemsDiv.appendChild(deviceDiv);

            // For the "Items Deployed (Details)" section
            counts[device.device_type] = (counts[device.device_type] || 0) + 1;
        });

        // Render summary
        for (const type in counts) {
            const summaryDiv = document.createElement('p');
            summaryDiv.textContent = `${type}: ${counts[type]} item(s)`;
            deployedItemsSummaryDiv.appendChild(summaryDiv);
        }
    }

    deploymentForm.addEventListener('submit', function(event) {
        event.preventDefault();

        if (selectedDevices.length === 0) {
            messageDiv.textContent = 'Please select at least one item for deployment.';
            messageDiv.style.color = 'red';
            return;
        }

        const formData = new FormData(this);
        const deploymentData = {};
        formData.forEach((value, key) => {
            deploymentData[key] = value;
        });
        deploymentData.selectedDevices = selectedDevices.map(d => d.device_id); // Only send device IDs

        fetch('api/deploy_api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(deploymentData)
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                messageDiv.textContent = result.message;
                messageDiv.style.color = 'green';
                deploymentForm.reset();
                selectedDevices = [];
                renderSelectedItems(); // Clear selected items display
                // Trigger PDF download
                window.open(`generate_pdf.php?deployment_id=${result.deployment_id}`, '_blank');
            } else {
                messageDiv.textContent = result.message;
                messageDiv.style.color = 'red';
            }
        })
        .catch(error => {
            console.error('Error deploying items:', error);
            messageDiv.textContent = 'An error occurred during deployment.';
            messageDiv.style.color = 'red';
        });
    });

    // Debounce function
    function debounce(func, delay) {
        let timeout;
        return function(...args) {
            const context = this;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), delay);
        };
    }

});