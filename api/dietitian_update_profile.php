<?php
/*
 * Dietitian Update Profile API
 * POST user_id, address, contactno → UPDATE user table
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request"];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$address = isset($_POST['address']) ? mysqli_real_escape_string($con, trim($_POST['address'])) : '';
$contactno = isset($_POST['contactno']) ? mysqli_real_escape_string($con, trim($_POST['contactno'])) : '';

if ($user_id <= 0) {
    $response['message'] = 'user_id is required';
    echo json_encode($response);
    exit;
}

$sql = "UPDATE user SET user_address='$address', user_contactno='$contactno' WHERE user_id=$user_id";
$ok = mysqli_query($con, $sql);

if ($ok) {
    $response = ["status" => "success", "message" => "Profile updated successfully"];
}
else {
    $response['message'] = 'Database error: ' . mysqli_error($con);
}

echo json_encode($response);
?>
