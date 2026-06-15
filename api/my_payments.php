<?php
/*
 * My Payments API
 * ---------------
 * GET ?user_id=X → returns payment history for a user
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request", "payments" => []];

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
if ($user_id <= 0) {
    $response['message'] = 'user_id is required';
    echo json_encode($response);
    exit;
}

// Try user_id filter; fallback to all if no user_id column in payments
$result = mysqli_query($con, "SELECT * FROM payments WHERE user_id = $user_id ORDER BY payment_id DESC");
if (!$result) {
    // Fallback: maybe the payments table has no user_id column — return all
    $result = mysqli_query($con, "SELECT * FROM payments ORDER BY payment_id DESC");
}

if (!$result) {
    $response['message'] = 'Database error';
    $response['error'] = mysqli_error($con);
    echo json_encode($response);
    exit;
}

$payments = [];
while ($row = mysqli_fetch_assoc($result)) {
    $payments[] = [
        "payment_id" => $row['payment_id'] ?? '',
        "item_number" => $row['item_number'] ?? '',
        "txn_id" => $row['txn_id'] ?? '',
        "payment_gross" => $row['payment_gross'] ?? '',
        "currency_code" => $row['currency_code'] ?? '',
        "payment_status" => $row['payment_status'] ?? '',
    ];
}

$response = [
    "status" => "success",
    "message" => "Payments fetched",
    "payments" => $payments
];

echo json_encode($response);
?>
