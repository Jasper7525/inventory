
<?php
include '../includes/db_connection.php';
header('Content-Type: application/json');

$response = [
    'totalDevices' => 0,
    'inStockDevices' => 0,
    'deployedDevices' => 0,
    'breakdown' => [],
    'inStockItems' => [] 
];

// Total devices
$sql_total = "SELECT COUNT(*) AS total FROM devices";
$result_total = $conn->query($sql_total);
if ($result_total && $row = $result_total->fetch_assoc()) {
    $response['totalDevices'] = $row['total'];
}

// In stock devices count
$sql_in_stock_count = "SELECT COUNT(*) AS in_stock FROM devices WHERE status = 'In Stock'";
$result_in_stock_count = $conn->query($sql_in_stock_count);
if ($result_in_stock_count && $row = $result_in_stock_count->fetch_assoc()) {
    $response['inStockDevices'] = $row['in_stock'];
}

// Deployed devices count
$sql_deployed_count = "SELECT COUNT(*) AS deployed FROM devices WHERE status = 'Deployed'";
$result_deployed_count = $conn->query($sql_deployed_count);
if ($result_deployed_count && $row = $result_deployed_count->fetch_assoc()) {
    $response['deployedDevices'] = $row['deployed'];
}

// Breakdown by device type (In Stock vs. Deployed)
$sql_breakdown = "SELECT device_type,
                         SUM(CASE WHEN status = 'In Stock' THEN 1 ELSE 0 END) AS inStock,
                         SUM(CASE WHEN status = 'Deployed' THEN 1 ELSE 0 END) AS deployed
                  FROM devices
                  GROUP BY device_type";
$result_breakdown = $conn->query($sql_breakdown);
if ($result_breakdown) {
    while ($row = $result_breakdown->fetch_assoc()) {
        $response['breakdown'][$row['device_type']] = [
            'inStock' => (int)$row['inStock'],
            'deployed' => (int)$row['deployed']
        ];
    }
}


echo json_encode($response);
$conn->close();
?>

