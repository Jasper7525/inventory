<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include '../includes/db_connection.php';
header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'searchAvailableDevices') {
    $query = $_GET['query'] ?? '';
    $devices = [];

    if (!empty($query)) {
        $stmt = $conn->prepare("SELECT device_id, device_type, make_model, serial_number FROM devices WHERE status = 'In Stock' AND (make_model LIKE ? OR serial_number LIKE ?) LIMIT 20");
        $searchQuery = '%' . $query . '%';
        $stmt->bind_param("ss", $searchQuery, $searchQuery);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $devices[] = $row;
        }
        $stmt->close();
    }
    echo json_encode($devices);
}







if ($action === 'getDeployedItems') {
    $response = [
        'totalDeployed' => 0,
        'breakdown' => [],
        'deployedList' => []
    ];

    // Total deployed count
    $sql_total_deployed = "SELECT COUNT(*) AS total FROM deployments";
    $result_total = $conn->query($sql_total_deployed);
    if ($result_total && $row = $result_total->fetch_assoc()) {
        $response['totalDeployed'] = $row['total'];
    }

    // Breakdown by device type
    $sql_breakdown = "SELECT d.device_type, COUNT(*) AS count
                      FROM deployments dep
                      JOIN devices d ON dep.device_id = d.device_id
                      GROUP BY d.device_type";
    $result_breakdown = $conn->query($sql_breakdown);
    if ($result_breakdown) {
        while ($row = $result_breakdown->fetch_assoc()) {
            $response['breakdown'][$row['device_type']] = (int)$row['count'];
        }
    }

    // Detailed deployed list
    $sql_list = "SELECT dep.*, d.device_type, d.make_model, d.serial_number
                 FROM deployments dep
                 JOIN devices d ON dep.device_id = d.device_id
                 ORDER BY dep.deployment_date DESC";
    $result_list = $conn->query($sql_list);
    if ($result_list) {
        while ($row = $result_list->fetch_assoc()) {
            $response['deployedList'][] = $row;
        }
    }
    echo json_encode($response);
}


$conn->close();

?>