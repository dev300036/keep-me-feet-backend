<?php
/*
 * Pay Now API
 * -----------
 * POST {user_id, diet_id, package_id, amount, currency} → INSERT INTO payments, mark dietplan paid
 */
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
include('../commonfiles/config.php');
ob_clean();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$response = ["status" => "error", "message" => "Invalid Request"];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
if (!empty($data))
    $_POST = $data;

$user_id = intval($_POST['user_id'] ?? 0);
$diet_id = intval($_POST['diet_id'] ?? 0);
$package_id = mysqli_real_escape_string($con, $_POST['package_id'] ?? '');
$amount = floatval($_POST['amount'] ?? 0);
$currency = mysqli_real_escape_string($con, $_POST['currency'] ?? 'INR');

if ($user_id <= 0 || $amount <= 0) {
    $response['message'] = 'user_id and amount are required';
    echo json_encode($response);
    exit;
}

// Generate a transaction id
$txn_id = 'TXN' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 12));

$sql = "INSERT INTO payments(item_number, txn_id, payment_gross, currency_code, payment_status)
        VALUES('$package_id', '$txn_id', $amount, '$currency', 'Completed')";

if (mysqli_query($con, $sql)) {
    $response = [
        "status" => "success",
        "message" => "Payment successful!",
        "txn_id" => $txn_id,
        "amount" => $amount,
    ];
}
else {
    $response['message'] = 'DB error: ' . mysqli_error($con);
}

echo json_encode($response);
?>
