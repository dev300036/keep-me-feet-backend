<?php
/*
 * GET Profile API
 * ---------------
 * Method : GET or POST
 * Param  : user_id (required)
 * Returns: user profile data as JSON
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = [
    "status" => "error",
    "message" => "Invalid Request"
];

// Accept user_id from GET or POST
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id'])
    : (isset($_POST['user_id']) ? intval($_POST['user_id']) : 0);

if ($user_id <= 0) {
    $response['message'] = 'user_id is required';
    echo json_encode($response);
    exit;
}

// Fetch user
$sql = "SELECT user_id, user_fname, user_lname, user_emailid,
               user_address, user_contactno, user_dob,
               user_gender, image, user_roleid
        FROM user
        WHERE user_id = $user_id
        LIMIT 1";

$result = mysqli_query($con, $sql);

if (!$result) {
    $response['message'] = 'Database error';
    $response['error'] = mysqli_error($con);
    echo json_encode($response);
    exit;
}

if (mysqli_num_rows($result) === 0) {
    $response['message'] = 'User not found';
    echo json_encode($response);
    exit;
}

$user = mysqli_fetch_assoc($result);

// Build image URL (adjust base URL as needed)
$imageUrl = '';
if (!empty($user['image'])) {
    $imageUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/image/' . $user['image'];
}

$response = [
    "status" => "success",
    "message" => "Profile fetched successfully",
    "profile" => [
        "user_id" => $user['user_id'],
        "first_name" => $user['user_fname'],
        "last_name" => $user['user_lname'],
        "full_name" => trim($user['user_fname'] . ' ' . $user['user_lname']),
        "email" => $user['user_emailid'],
        "address" => $user['user_address'],
        "contact" => $user['user_contactno'],
        "dob" => $user['user_dob'],
        "gender" => $user['user_gender'],
        "image" => $user['image'],
        "image_url" => $imageUrl,
        "role_id" => $user['user_roleid']
    ]
];

echo json_encode($response);
?>
