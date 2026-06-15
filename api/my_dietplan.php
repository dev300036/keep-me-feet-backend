<?php
/*
 * My Diet Plans API
 * -----------------
 * GET ?user_id=X → returns user's booked diet plans
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request", "plans" => []];

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
if ($user_id <= 0) {
    $response['message'] = 'user_id is required';
    echo json_encode($response);
    exit;
}

$sql = "SELECT
            dp.dietplan_id,
            dp.package_dur,
            dp.description,
            u.user_fname AS dietitian_fname,
            u.user_lname AS dietitian_lname,
            u.image      AS dietitian_image,
            pk.package_name,
            pk.package_image
        FROM dietplan dp
        LEFT JOIN user u   ON u.user_id   = dp.dietitian_id
        LEFT JOIN package pk ON pk.package_id = dp.package_id
        WHERE dp.user_id = $user_id
        ORDER BY dp.dietplan_id DESC";

$result = mysqli_query($con, $sql);
if (!$result) {
    $response['message'] = 'Database error';
    $response['error'] = mysqli_error($con);
    echo json_encode($response);
    exit;
}

$plans = [];
while ($row = mysqli_fetch_assoc($result)) {
    $dImgUrl = '';
    if (!empty($row['dietitian_image'])) {
        $dImgUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/image/' . $row['dietitian_image'];
    }
    $pImgUrl = '';
    if (!empty($row['package_image'])) {
        $pImgUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/upload/' . $row['package_image'];
    }
    $plans[] = [
        "dietplan_id" => $row['dietplan_id'],
        "dietitian_name" => trim($row['dietitian_fname'] . ' ' . $row['dietitian_lname']),
        "dietitian_image_url" => $dImgUrl,
        "package_name" => $row['package_name'] ?? '',
        "package_image_url" => $pImgUrl,
        "package_dur" => $row['package_dur'],
        "description" => $row['description'],
    ];
}

$response = [
    "status" => "success",
    "message" => "Diet plans fetched",
    "plans" => $plans
];

echo json_encode($response);
?>
