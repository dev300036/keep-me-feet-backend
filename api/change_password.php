<?php
/*
 * Change Password API
 * -------------------
 * Method : POST
 * Fields : user_id, old_password, new_password, confirm_password
 * Returns: JSON success/error
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = [
    "status" => "error",
    "message" => "Invalid Request"
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$old_password = $_POST['old_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validations
if ($user_id <= 0) {
    $response['message'] = 'user_id is required';
    echo json_encode($response);
    exit;
}
if ($old_password === '' || $new_password === '' || $confirm_password === '') {
    $response['message'] = 'All password fields are required';
    echo json_encode($response);
    exit;
}
if ($new_password !== $confirm_password) {
    $response['message'] = 'New password and confirm password do not match';
    echo json_encode($response);
    exit;
}
if (strlen($new_password) < 6) {
    $response['message'] = 'New password must be at least 6 characters';
    echo json_encode($response);
    exit;
}

// Fetch current password hash
$fetch = mysqli_query($con, "SELECT user_password FROM user WHERE user_id = $user_id LIMIT 1");

if (!$fetch || mysqli_num_rows($fetch) === 0) {
    $response['message'] = 'User not found';
    echo json_encode($response);
    exit;
}

$user = mysqli_fetch_assoc($fetch);
$storedHash = $user['user_password'];

// Verify old password (supports both hashed and plain-text stored passwords)
$isValid = password_verify($old_password, $storedHash) || ($old_password === $storedHash);

if (!$isValid) {
    $response['message'] = 'Old password is incorrect';
    echo json_encode($response);
    exit;
}

// Hash and save new password
$newHash = password_hash($new_password, PASSWORD_DEFAULT);
$newHash = mysqli_real_escape_string($con, $newHash);

$update = mysqli_query($con, "UPDATE user SET user_password = '$newHash' WHERE user_id = $user_id");

if (!$update) {
    $response['message'] = 'Database error';
    $response['error'] = mysqli_error($con);
    echo json_encode($response);
    exit;
}

$response = [
    "status" => "success",
    "message" => "Password changed successfully"
];

echo json_encode($response);
?>
