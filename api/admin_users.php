<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('../commonfiles/config.php');

$response = [
    "status" => "error",
    "message" => "Invalid Request"
];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $role_id = isset($_GET['role_id']) ? intval($_GET['role_id']) : 0;

    if ($role_id == 0) {
        $response['message'] = "role_id is required";
        echo json_encode($response);
        exit;
    }

    $sql = "SELECT user_id, user_fname, user_lname, user_address, user_emailid, user_contactno, image 
            FROM user WHERE user_roleid = '$role_id' ORDER BY user_id DESC";

    $result = mysqli_query($con, $sql);

    if (!$result) {
        $response['message'] = "Database error";
        $response['error'] = mysqli_error($con);
        echo json_encode($response);
        exit;
    }

    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row['image'])) {
            $row['image_url'] = "http://10.0.2.2/client_project/image/" . $row['image'];
        }
        else {
            $row['image_url'] = null;
        }
        $users[] = $row;
    }

    $response = [
        "status" => "success",
        "data" => $users
    ];
}

echo json_encode($response);
?>
