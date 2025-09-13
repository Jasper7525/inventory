



document.addEventListener('DOMContentLoaded', function() {
    fetchDashboardData();
});

function fetchDashboardData() {
    fetch('api/dashboard_api.php')
        .then(response => response.json())
        .then(data => {
            // Update dashboard metrics
            document.getElementById('totalDevices').textContent = data.totalDevices;
            document.getElementById('inStockDevices').textContent = data.inStockDevices;
            document.getElementById('deployedDevices').textContent = data.deployedDevices;

            // Update inventory breakdown
            const inventoryBreakdown = document.getElementById('inventoryBreakdown');
            inventoryBreakdown.innerHTML = ''; // Clear previous data

            for (const type in data.breakdown) {
                const itemDiv = document.createElement('div');
                itemDiv.classList.add('inventory-item');
                itemDiv.innerHTML = `
                    <h4>${type}</h4>
                    <p>In Stock: ${data.breakdown[type].inStock}</p>
                    <p>Deployed: ${data.breakdown[type].deployed}</p>
                `;
                inventoryBreakdown.appendChild(itemDiv);
            }

            // Update "Items Currently In Stock" table
            const inStockItemsTableBody = document.getElementById('inStockItemsTableBody');
            inStockItemsTableBody.innerHTML = ''; // Clear previous data

            if (data.inStockItems && data.inStockItems.length > 0) {
                data.inStockItems.forEach(item => {
                    const row = inStockItemsTableBody.insertRow();
                    row.insertCell().textContent = item.device_type;
                    row.insertCell().textContent = item.make_model;
                    row.insertCell().textContent = item.serial_number;
                });
            } else {
                const row = inStockItemsTableBody.insertRow();
                const cell = row.insertCell();
                cell.colSpan = 3; // Span across all columns
                cell.textContent = 'No items currently in stock.';
                cell.style.textAlign = 'center';
                cell.style.fontStyle = 'italic';
            }

        })
        .catch(error => console.error('Error fetching dashboard data:', error));
}
