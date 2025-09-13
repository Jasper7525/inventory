<?php
include '../includes/db_connection.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'deployment_id' => null];

$data = json_decode(file_get_contents('php://input'), true);

$selectedDeviceIds = $data['selectedDevices'] ?? [];
$location = $data['location'] ?? '';
$department = $data['department'] ?? '';
$date = $data['date'] ?? '';
$problemBeforeDeployment = $data['problemBeforeDeployment'] ?? '';
$userName = $data['userName'] ?? '';
$itPersonnelName = $data['itPersonnelName'] ?? '';
$remarks = $data['remarks'] ?? '';
$other = $data['other'] ?? '';
$problem = $data['problem'] ?? '';


if (empty($selectedDeviceIds) || empty($userName) || empty($itPersonnelName) || empty($date)) {
    $response['message'] = 'Please select items and fill in user/IT personnel names and date.';
    echo json_encode($response);
    $conn->close();
    exit();
}

try {
    $conn->begin_transaction();

    $inserted_deployment_id = null;

    foreach ($selectedDeviceIds as $deviceId) {
        $check_stmt = $conn->prepare("SELECT status FROM devices WHERE device_id = ?");
        $check_stmt->bind_param("i", $deviceId);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        if ($check_row = $check_result->fetch_assoc()) {
            if ($check_row['status'] !== 'In Stock') {
                throw new Exception("Device (ID: $deviceId) is not in stock or already deployed.");
            }
        } else {
            throw new Exception("Device (ID: $deviceId) not found.");
        }
        $check_stmt->close();

        // Update device status
        $update_stmt = $conn->prepare("UPDATE devices SET status = 'Deployed' WHERE device_id = ?");
        $update_stmt->bind_param("i", $deviceId);
        if (!$update_stmt->execute()) {
            throw new Exception("Error updating device status: " . $update_stmt->error);
        }
        $update_stmt->close();

        if ($inserted_deployment_id === null) {
  
            $insert_deployment_stmt = $conn->prepare("INSERT INTO deployments (device_id, deployed_to_user_name, deployer_name, deployment_date, section, problem,remarks, location, other) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $insert_deployment_stmt->bind_param("issssssss", $deviceId, $userName, $itPersonnelName, $date, $department, $problem, $remarks, $location, $other); 
            if (!$insert_deployment_stmt->execute()) {
                throw new Exception("Error inserting deployment record: " . $insert_deployment_stmt->error);
            }
            $inserted_deployment_id = $insert_deployment_stmt->insert_id;
            $insert_deployment_stmt->close();
        } else {

             $insert_deployment_stmt = $conn->prepare("INSERT INTO deployments (device_id, deployed_to_user_name, deployer_name, deployment_date, section, remarks) VALUES (?, ?, ?, ?, ?, ?)");
             $insert_deployment_stmt->bind_param("isssss", $deviceId, $userName, $itPersonnelName, $date, $department, $remarks);
             if (!$insert_deployment_stmt->execute()) {
                 throw new Exception("Error inserting subsequent deployment record: " . $insert_deployment_stmt->error);
             }
             $insert_deployment_stmt->close();
        }
    }

    $conn->commit();
    $response['success'] = true;
    $response['message'] = "Items deployed successfully!";
    $response['deployment_id'] = $inserted_deployment_id;
} catch (Exception $e) {
    $conn->rollback();
    $response['message'] = $e->getMessage();
}

$conn->close();
echo json_encode($response);
?>