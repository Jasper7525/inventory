<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> IT Inventory Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
        .in-stock-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .in-stock-table th, .in-stock-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .in-stock-table th {
            background-color: #f2f2f2;
        }
.containerr {
    width: 900px;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
    </style>
</head>
<body style="background: rgba(151, 144, 243, 0.7);">
    <div class="containerr">
                <div style="float: left;display: flex; padding-top:0px"  >
      <img src="includes/KAB logo.jpg" alt="KAB Logo" style="width: 100px;"></div>
        <h1>IT INVENTORY SYSTEM</h1>

        <nav>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="add_item.php">Add New Item</a></li>
                <li><a href="deploy_item.php">Deploy Item</a></li>
                <li><a href="deployed_items.php">IT Items Log</a></li>
                <li><a href="logout.php">logout</a></li>
            </ul>
        </nav>
<hr>
        <div class="dashboard-metrics">
            <div class="metric-card">
                <h3>Total Devices</h3>
                <p id="totalDevices">0</p>
            </div>
            <div class="metric-card">
                <h3>Devices In Stock</h3>
                <p id="inStockDevices">0</p>
            </div>
            <div class="metric-card">
                <h3>Devices Deployed</h3>
                <p id="deployedDevices">0</p>
            </div>
        </div>
        
        <h2>Inventory Breakdown </h2>
        <div id="inventoryBreakdown" class="inventory-grid">
            
        </div>



    </div>
    <script src="js/main.js"></script>
</body>
</html>
