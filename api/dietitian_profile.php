<?php
/*
 * Dietitian Profile API
 * GET ?user_id=X  → returns user + dietitian profile info
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request"];

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($user_id <= 0) {
    $response['message'] = 'user_id is required';
    echo json_encode($response);
    exit;
}

// Fetch user basic info
$sql = "SELECT user_id, user_fname, user_lname, user_emailid, user_contactno, user_address, image
        FROM user WHERE user_id = '$user_id' LIMIT 1";
$result = mysqli_query($con, $sql);
if (!$result || mysqli_num_rows($result) === 0) {
    $response['message'] = 'User not found';
    echo json_encode($response);
    exit;
}
$user = mysqli_fetch_assoc($result);

// Build image URL
$imageUrl = '';
if (!empty($user['image'])) {
    $imageUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/image/' . $user['image'];
}

// Fetch dietitian speciality rows
$dSql = "SELECT dietitian_id, disease_name, education, experience, description
         FROM dietitian WHERE user_id = '$user_id'";
$dResult = mysqli_query($con, $dSql);
$specialities = [];
while ($row = mysqli_fetch_assoc($dResult)) {
    $specialities[] = $row;
}

$response = [
    "status" => "success",
    "message" => "Profile fetched",
    "profile" => [
        "user_id" => $user['user_id'],
        "first_name" => $user['user_fname'],
        "last_name" => $user['user_lname'],
        "full_name" => trim($user['user_fname'] . ' ' . $user['user_lname']),
        "email" => $user['user_emailid'],
        "contact" => $user['user_contactno'],
        "address" => $user['user_address'],
        "image" => $user['image'],
        "image_url" => $imageUrl,
        "specialities" => $specialities,
    ]
];

echo json_encode($response);
?>
