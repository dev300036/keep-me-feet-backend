<?php
/*
 * Dietitian Payments API
 * GET → returns all payment records
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request"];

$sql = "SELECT payment_id, item_number, txn_id, payment_gross, currency_code, payment_status FROM payments";
$result = mysqli_query($con, $sql);

if (!$result) {
    $response['message'] = 'DB error: ' . mysqli_error($con);
    echo json_encode($response);
    exit;
}

$payments = [];
while ($row = mysqli_fetch_assoc($result)) {
    $payments[] = $row;
}

$response = ["status" => "success", "payments" => $payments];
echo json_encode($response);
?>
