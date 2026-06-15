<?php
/*
 * Dietitian Diet Plan & Schedule API
 *
 * GET  ?diet_id=X        → returns diet plan details (package, client email, duration, price)
 * POST schedule data     → INSERT INTO schedule
 */
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
include('../commonfiles/config.php');
ob_clean();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');


$response = ["status" => "error", "message" => "Invalid Request"];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $diet_id = isset($_GET['diet_id']) ? intval($_GET['diet_id']) : 0;
    if ($diet_id <= 0) {
        $response['message'] = 'diet_id is required';
        echo json_encode($response);
        exit;
    }

    // Fetch diet plan
    $dpSql = "SELECT dp.diet_id, dp.user_id, dp.package_id, dp.package_dur,
                     p.package_name, p.package_price,
                     u.user_emailid, u.user_fname, u.user_lname
              FROM dietplan dp
              JOIN package  p ON p.package_id = dp.package_id
              JOIN user     u ON u.user_id    = dp.user_id
              WHERE dp.diet_id = '$diet_id'
              LIMIT 1";
    $res = mysqli_query($con, $dpSql);
    if (!$res || mysqli_num_rows($res) === 0) {
        $response['message'] = 'Diet plan not found';
        echo json_encode($response);
        exit;
    }
    $dp = mysqli_fetch_assoc($res);

    // Compute actual price for plan duration
    $price = floatval($dp['package_price']);
    $dur = intval($dp['package_dur']);
    $calcPrice = $dur > 0 ? round($price * $dur / 180, 2) : $price;

    $response = [
        "status" => "success",
        "dietplan" => [
            "diet_id" => $dp['diet_id'],
            "user_id" => $dp['user_id'],
            "package_id" => $dp['package_id'],
            "package_name" => $dp['package_name'],
            "package_price" => $calcPrice,
            "package_dur" => $dp['package_dur'],
            "client_email" => $dp['user_emailid'],
            "client_name" => trim($dp['user_fname'] . ' ' . $dp['user_lname']),
        ]
    ];

}
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dietitian_id = intval($_POST['dietitian_id'] ?? 0);
    $client_id = intval($_POST['client_id'] ?? 0);
    $date = mysqli_real_escape_string($con, trim($_POST['date'] ?? ''));
    $time = mysqli_real_escape_string($con, trim($_POST['time'] ?? ''));

    if ($dietitian_id <= 0 || $client_id <= 0 || $date === '' || $time === '') {
        $response['message'] = 'dietitian_id, client_id, date, and time are required';
        echo json_encode($response);
        exit;
    }

    $sql = "INSERT INTO schedule(dietitian_id, client_id, issue_date, time)
            VALUES('$dietitian_id','$client_id','$date','$time')";
    if (mysqli_query($con, $sql)) {
        $response = ["status" => "success", "message" => "Schedule sent successfully"];
    }
    else {
        $response['message'] = 'DB error: ' . mysqli_error($con);
    }
}

echo json_encode($response);
?>
