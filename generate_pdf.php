<?php

$counter_file = 'refcounter.txt';
if (!file_exists($counter_file)) {
    file_put_contents($counter_file, '000');

}
$current_ref = file_get_contents($counter_file);
$new_number = str_pad((int)$current_ref + 1, 3, '0', STR_PAD_LEFT);
file_put_contents($counter_file, $new_number);
$new_ref = "KAB/IT/REC/" . $new_number;

use Dompdf\Dompdf;
use Dompdf\Options;

require_once 'dompdf/vendor/autoload.php'; 
include 'includes/db_connection.php';


$deployment_id = $_GET['deployment_id'] ?? null;

if (!$deployment_id) {
    die("Deployment ID not provided.");
}

$sql = "SELECT d.*, dev.device_type, dev.make_model, dev.serial_number
        FROM deployments d
        JOIN devices dev ON d.device_id = dev.device_id
        WHERE d.deployment_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $deployment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Deployment record not found.");
}

$deployment_data = $result->fetch_assoc();
$stmt->close();

$deployed_items = [
    [
        'device_type' => $deployment_data['device_type'],
        'make_model' => $deployment_data['make_model'],
        'serial_number' => $deployment_data['serial_number']
    ]
];

$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .container { width: 100%; margin: auto; padding: 10px; }
        .header { text-align: right; margin-bottom: 20px; }
        .header img { float: left; width: 80px; }
        h1 { text-align: center; font-size: 14pt; margin-bottom: 10px; }
        .section-header { font-weight: bold; margin-top: 15px; margin-bottom: 5px; background-color: #f0f0f0; padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #ccc; padding: 5px; text-align: left; }
        .signature-section { display: flex; justify-content: space-between; margin-top: 50px;line-height:0px; }
        .signature-block { width: 48%; }
        .signature-block p {  padding-top: 3px; margin-top: 20px;line-height:0px  }
        .remarks { margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
        <div style="float: left;display: flex; padding-top:0px"  >
      <img src="includes/KAB logo.jpg" alt="KAB Logo" style="width: 120px;"></div>
            <p>Ref. No: '.$new_ref.'</p>
            <p>Title: IT Equipment Allocation Form </p>
            <p>Issue date: 2025-09-26</p>
            <p>Revision No: 02</p>
        </div>

        <h1>IT Equipment Allocation Form</h1>

        <div style="clear:both;"></div>

        <div class="section-header">LOCATION: '.$deployment_data['location'].'</div>
        <div class="section-header">DEPARTMENT: '.$deployment_data['section'].'</div>
        <div class="section-header">DATE: '.date('d-m-Y', strtotime($deployment_data['deployment_date'])).'</div>

        <div class="section-header">Items:</div>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Make/Model</th>
                    <th>Serial no.</th>
                </tr>
            </thead>
            <tbody>';
            foreach ($deployed_items as $item) {
                $html .= '
                <tr>
                    <td>'.$item['device_type'].'</td>
                    <td>'.$item['make_model'].'</td>
                    <td>'.$item['serial_number'].'</td>
                </tr>';
            }
$html .= '
            </tbody>
        </table>

        <div class="section-header">Problem found before deployment:</div>
        <p>'.$deployment_data['problem'].'</p>
        <div class="section-header">Items deployed (details):</div>
        <p>Keyboard: </p>
        <p>Mouse: </p>
        <p>Power cables: </p>
        <p>Hard disk: </p>
        <p>RAM: </p>
        <p>Other Specify: '.$deployment_data['other'].' </p>

        <br>

        <div class="remarks">
            <div class="section-header">REMARKS:</div>
            <p>'.$deployment_data['remarks'].'</p>
        </div>

        <p>I certify that the equipment specified in this form was assigned to me and I am responsible for its safety/ good handling.</p>

        <div class="signature-section">
        <div class="signature-block" style="  float: left;">
           <p>..........................................................</p>
           <p>'.$deployment_data['deployed_to_user_name'].'</p>
           <p style="font-weight:bold;">USER </p>
        </div>
        <div class="signature-block" style=" margin-left: 200px; float: right;">
           <p>..........................................................</p>
           <p>'.$deployment_data['deployer_name'].'</p>
           <p style="font-weight:bold;">IT Personnel</p>
        </div>
        </div>
    </div>
</body>
</html>';

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="Deployment_Form_'.$deployment_data['deployed_to_user_name'].'.pdf"');
echo $dompdf->output();

$conn->close();
?>
