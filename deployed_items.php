<?php
include 'includes/db_connection.php'; // Ensure this path is correct

/**
 * Retrieves all deployed IT items from the database.
 * Items must have a status of 'Deployed'.
 *
 * @param mysqli $conn The database connection object.
 * @return array An array of deployed items, or an empty array if none found or on error.
 */
function getAllItemsDeployed($conn) {
    $sql = "SELECT dep.*, d.device_type, d.make_model, d.serial_number, d.status
            FROM deployments dep
            JOIN devices d ON dep.device_id = d.device_id
            WHERE d.status = 'Deployed'
            ORDER BY dep.deployment_date DESC";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log("Failed to prepare deployed items statement: " . $conn->error);
        return [];
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $items = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $items;
    } else {
        $stmt->close();
        return [];
    }
}


function getAllItemsInStock($conn) {
    $sql = "SELECT device_id, device_type, make_model, serial_number, status
            FROM devices
            WHERE status = 'In Stock'
            ORDER BY device_type, make_model";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        error_log("Failed to prepare in-stock items statement: " . $conn->error);
        return [];
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $items = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $items;
    } else {
        $stmt->close();
        return [];
    }
}

$deployed = getAllItemsDeployed($conn);
$in_stock = getAllItemsInStock($conn);
$conn->close(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Items Log</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: rgba(151, 144, 243, 0.7);
            margin: 0;
            font-family: sans-serif;
        }
        .containerr {
            width: 1000px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            position: relative; 
            z-index: 1; 
        }

      
        .toggle-buttons {
            text-align: center;
            margin-bottom: 20px;
        }
        .toggle-buttons button {
            padding: 10px 20px;
            margin: 0 10px;
            font-size: 16px;
            cursor: pointer;
            border: 1px solid #06a513ff;
            border-radius: 5px;
            background-color: #fff;
            color: #007bff;
            transition: background-color 0.3s, color 0.3s;
        }
        .toggle-buttons button.active {
            background-color: #04b41bff;
            color: #fff;
        }
        .toggle-buttons button:hover:not(.active) {
            background-color: #e6f7ff;
        }

        
        .table-scroll-container {
            max-height: 400px; 
            overflow-y: auto;
            border: 1px solid #ccc;
            border-radius: 5px;
            position: relative; 
            box-shadow: inset 0 0 5px rgba(0,0,0,0.05); 
        }
        .deployed-table, .in-stock-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0; 
        }
        .deployed-table th, .in-stock-table th {
            background-color: #f2f2f2;
            position: sticky; 
            top: 0; 
            z-index: 2; 
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1); 
        }
        .deployed-table th, .deployed-table td,
        .in-stock-table th, .in-stock-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        

    </style>
</head>
<body style="background: rgba(151, 144, 243, 0.7);">
    <div class="containerr">
                <div style="float: left;display: flex; padding-top:0px"  >
      <img src="includes/KAB logo.jpg" alt="KAB Logo" style="width: 120px;"></div>
        <h1>IT Items Log</h1>
        <nav>
            <ul>
                <li><a href="Dash.php">Dashboard</a></li>
                <li><a href="add_item.php">Add New Item</a></li>
                <li><a href="deploy_item.php">Deploy Item</a></li>
                <li><a href="deployed_items.php"> IT Items Log</a></li>
            </ul>
        </nav>
<hr>
        <div class="toggle-buttons">
            <button id="showDeployedBtn" class="active">Deployed Items</button>
            <button id="showInStockBtn">Items In Stock</button>
        </div>

        <div id="deployedItemsSection">

            <div class="table-scroll-container">
                <table class="deployed-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Item Type</th>
                            <th>Make/Model</th>
                            <th>Serial No.</th>
                            <th>Deployed To</th>
                            <th>Deployed By (IT)</th>
                            <th>Department</th>
                            <th>Deployment Date</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody >
                        <?php
                        if (!empty($deployed)) {
                           $i = 0; foreach ($deployed as $item) {  $i++;
                                echo '<tr>';
                                echo '<td>' . $i . '</td>';
                                echo '<td>' . htmlspecialchars($item['device_type']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['make_model']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['serial_number']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['deployed_to_user_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['deployer_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['section']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['deployment_date']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['location']) . '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="8">No items currently deployed.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="inStockItemsSection" style="display: none;">
            <div class="table-scroll-container">
                <table class="in-stock-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Item Type</th>
                            <th>Make/Model</th>
                            <th>Serial No.</th>
                        </tr>
                    </thead>
                    <tbody id="inStockItemsList">
                        <?php
                        if (!empty($in_stock)) {
                            $i = 0; foreach ($in_stock as $item) { $i++;
                                echo '<tr>';
                                echo '<td>' . $i . '</td>';
                                echo '<td>' . htmlspecialchars($item['device_type']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['make_model']) . '</td>';
                                echo '<td>' . htmlspecialchars($item['serial_number']) . '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="3">No items currently in stock.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const showDeployedBtn = document.getElementById('showDeployedBtn');
            const showInStockBtn = document.getElementById('showInStockBtn');
            const deployedItemsSection = document.getElementById('deployedItemsSection');
            const inStockItemsSection = document.getElementById('inStockItemsSection');

            showDeployedBtn.addEventListener('click', function() {
                deployedItemsSection.style.display = 'block';
                inStockItemsSection.style.display = 'none';
                showDeployedBtn.classList.add('active');
                showInStockBtn.classList.remove('active');
            });

            showInStockBtn.addEventListener('click', function() {
                inStockItemsSection.style.display = 'block';
                deployedItemsSection.style.display = 'none';
                showInStockBtn.classList.add('active');
                showDeployedBtn.classList.remove('active');
            });
        });
    </script>
</body>
</html>