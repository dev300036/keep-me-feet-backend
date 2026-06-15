<?php
/*
 * Dietitian Speciality API
 * GET  ?user_id=X           → list speciality rows for that dietitian
 * POST action=add            → INSERT INTO dietitian
 * POST action=delete         → DELETE FROM dietitian WHERE dietitian_id=X
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request"];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
    if ($user_id <= 0) {
        $response['message'] = 'user_id is required';
        echo json_encode($response);
        exit;
    }
    $sql = "SELECT dietitian_id, disease_name, education, experience, description FROM dietitian WHERE user_id='$user_id'";
    $result = mysqli_query($con, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    $response = ["status" => "success", "specialities" => $rows];

}
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add') {
        $user_id = intval($_POST['user_id'] ?? 0);
        $disease_name = mysqli_real_escape_string($con, trim($_POST['disease_name'] ?? ''));
        $education = mysqli_real_escape_string($con, trim($_POST['education'] ?? ''));
        $experience = mysqli_real_escape_string($con, trim($_POST['experience'] ?? ''));
        $description = mysqli_real_escape_string($con, trim($_POST['description'] ?? ''));

        if ($user_id <= 0 || $disease_name === '') {
            $response['message'] = 'user_id and disease_name are required';
            echo json_encode($response);
            exit;
        }

        $sql = "INSERT INTO dietitian(user_id, disease_name, education, experience, description)
                VALUES('$user_id','$disease_name','$education','$experience','$description')";
        if (mysqli_query($con, $sql)) {
            $response = ["status" => "success", "message" => "Speciality added"];
        }
        else {
            $response['message'] = 'DB error: ' . mysqli_error($con);
        }

    }
    elseif ($action === 'delete') {
        $dietitian_id = intval($_POST['dietitian_id'] ?? 0);
        if ($dietitian_id <= 0) {
            $response['message'] = 'dietitian_id is required';
            echo json_encode($response);
            exit;
        }
        $sql = "DELETE FROM dietitian WHERE dietitian_id='$dietitian_id'";
        if (mysqli_query($con, $sql)) {
            $response = ["status" => "success", "message" => "Speciality deleted"];
        }
        else {
            $response['message'] = 'DB error: ' . mysqli_error($con);
        }
    }
    else {
        $response['message'] = 'Invalid action';
    }
}

echo json_encode($response);
?>
