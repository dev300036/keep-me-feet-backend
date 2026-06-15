<?php
/*
 * Health Detail API
 * -----------------
 * GET  ?user_id=X          → fetch client health record
 * POST {user_id, age, height, weight, bloodgroup, disease_name} → insert / update
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request"];

// ── GET ──────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    if ($user_id <= 0) {
        $response['message'] = 'user_id is required';
        echo json_encode($response);
        exit;
    }

    $result = mysqli_query($con, "SELECT * FROM client WHERE user_id = $user_id ORDER BY client_id DESC LIMIT 1");
    if (!$result) {
        $response['message'] = 'Database error';
        $response['error'] = mysqli_error($con);
        echo json_encode($response);
        exit;
    }

    if (mysqli_num_rows($result) === 0) {
        $response = ["status" => "not_found", "message" => "No health record found", "data" => null];
    }
    else {
        $row = mysqli_fetch_assoc($result);
        $response = [
            "status" => "success",
            "message" => "Health record fetched",
            "data" => [
                "client_id" => $row['client_id'],
                "user_id" => $row['user_id'],
                "age" => $row['user_age'],
                "height" => $row['user_height'],
                "weight" => $row['user_weight'],
                "blood_group" => $row['user_bloodgroup'],
                "disease" => $row['user_disease'],
            ]
        ];
    }
    echo json_encode($response);
    exit;
}

// ── POST ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!empty($data))
        $_POST = $data;

    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $age = mysqli_real_escape_string($con, trim($_POST['age'] ?? ''));
    $height = mysqli_real_escape_string($con, trim($_POST['height'] ?? ''));
    $weight = mysqli_real_escape_string($con, trim($_POST['weight'] ?? ''));
    $bldgrp = mysqli_real_escape_string($con, trim($_POST['bloodgroup'] ?? ''));
    $disease = mysqli_real_escape_string($con, trim($_POST['disease_name'] ?? ''));

    if ($user_id <= 0) {
        $response['message'] = 'user_id is required';
        echo json_encode($response);
        exit;
    }

    // Check if record exists
    $check = mysqli_query($con, "SELECT client_id FROM client WHERE user_id = $user_id LIMIT 1");
    if (mysqli_num_rows($check) > 0) {
        $r = mysqli_fetch_assoc($check);
        $cid = $r['client_id'];
        $sql = "UPDATE client SET
                    user_age='$age', user_height='$height', user_weight='$weight',
                    user_bloodgroup='$bldgrp', user_disease='$disease'
                WHERE client_id=$cid";
    }
    else {
        $sql = "INSERT INTO client(user_id,user_age,user_height,user_weight,user_bloodgroup,user_disease)
                VALUES('$user_id','$age','$height','$weight','$bldgrp','$disease')";
    }

    $ok = mysqli_query($con, $sql);
    if ($ok) {
        $response = ["status" => "success", "message" => "Health record saved successfully"];
    }
    else {
        $response['message'] = 'Database error';
        $response['error'] = mysqli_error($con);
    }
    echo json_encode($response);
    exit;
}

echo json_encode($response);
?>
