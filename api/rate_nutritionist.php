<?php
/*
 * Rate Nutritionist API
 * ---------------------
 * POST {user_id, dietitian_id, rating_count} → insert into rating table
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

$data = json_decode(file_get_contents("php://input"), true);
if (!empty($data))
    $_POST = $data;

$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$dietitian_id = isset($_POST['dietitian_id']) ? intval($_POST['dietitian_id']) : 0;
$rating_count = isset($_POST['rating_count']) ? intval($_POST['rating_count']) : 0;

if ($user_id <= 0 || $dietitian_id <= 0 || $rating_count < 1 || $rating_count > 5) {
    $response['message'] = 'user_id, dietitian_id and rating_count (1-5) are required';
    echo json_encode($response);
    exit;
}

// Upsert — update if already rated, else insert
$check = mysqli_query($con, "SELECT rating_id FROM rating WHERE user_id=$user_id AND dietitian_id=$dietitian_id LIMIT 1");
if (mysqli_num_rows($check) > 0) {
    $r = mysqli_fetch_assoc($check);
    $rid = $r['rating_id'];
    $sql = "UPDATE rating SET rating_count=$rating_count WHERE rating_id=$rid";
}
else {
    $sql = "INSERT INTO rating(user_id, dietitian_id, rating_count) VALUES($user_id, $dietitian_id, $rating_count)";
}

$ok = mysqli_query($con, $sql);
if ($ok) {
    // Return new avg
    $avgRes = mysqli_query($con, "SELECT ROUND(AVG(rating_count),1) AS avg_r FROM rating WHERE dietitian_id=$dietitian_id");
    $avgRow = mysqli_fetch_assoc($avgRes);
    $response = [
        "status" => "success",
        "message" => "Rating submitted",
        "avg_rating" => floatval($avgRow['avg_r'])
    ];
}
else {
    $response['message'] = 'Database error';
    $response['error'] = mysqli_error($con);
}

echo json_encode($response);
?>
