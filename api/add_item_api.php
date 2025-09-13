<?php
include '../includes/db_connection.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

$data = json_decode(file_get_contents('php://input'), true);

$deviceType = $data['deviceType'] ?? '';
$makeModel = $data['makeModel'] ?? '';
$serialNumber = $data['serialNumber'] ?? '';
$quantity = $data['quantity'] ?? 1;

if (empty($deviceType) || empty($makeModel) || empty($serialNumber)) {
    $response['message'] = 'Please fill in all required fields (Device Type, Make/Model, Serial Number).';
    echo json_encode($response);
    $conn->close();
    exit();
}

try {
    $conn->begin_transaction();

    $stmt = $conn->prepare("INSERT INTO devices (device_type, make_model, serial_number, processor, ram_gb, storage_gb, storage_type, screen_size_inch, printer_type, capacity_va, capacity_gb, interface_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    for ($i = 0; $i < $quantity; $i++) {
        $currentSerialNumber = $serialNumber;
        if ($quantity > 1) {
            $currentSerialNumber .= "-" . ($i + 1); 
        }

        $processor = $ramGb = $storageGb = $storageType = $screenSizeInch = $printerType = $capacityVa = $capacityGb = $interfaceType = NULL;

        if ($deviceType === 'Laptop') {
            $processor = $data['processor'] ?? NULL;
            $ramGb = $data['ramGb'] ?? NULL;
            $storageGb = $data['storageGb'] ?? NULL;
            $storageType = $data['storageType'] ?? NULL;
        } elseif ($deviceType === 'Monitor') {
            $screenSizeInch = $data['screenSizeInch'] ?? NULL;
        } elseif ($deviceType === 'Printer') {
            $printerType = $data['printerType'] ?? NULL;
        } elseif ($deviceType === 'UPS') {
            $capacityVa = $data['capacityVa'] ?? NULL;
        } elseif ($deviceType === 'Hard Disk' || $deviceType === 'RAM') {
            $capacityGb = $data['capacityGb'] ?? NULL;
            $interfaceType = $data['interfaceType'] ?? NULL;
        }

        $stmt->bind_param("sssiiisisiis",
            $deviceType,
            $makeModel,
            $currentSerialNumber,
            $processor,
            $ramGb,
            $storageGb,
            $storageType,
            $screenSizeInch,
            $printerType,
            $capacityVa,
            $capacityGb,
            $interfaceType
        );

        if (!$stmt->execute()) {
            
            if ($conn->errno == 1062) {
                throw new Exception("Duplicate serial number: " . $currentSerialNumber . ". Please use a unique serial number.");
            } else {
                throw new Exception("Error adding device: " . $stmt->error);
            }
        }
    }

    $conn->commit();
    $response['success'] = true;
    $response['message'] = "Item(s) added successfully!";

} catch (Exception $e) {
    $conn->rollback();
    $response['message'] = $e->getMessage();
}

$stmt->close();
$conn->close();
echo json_encode($response);
?>