<?php
/*
 * Dietitian Packages API
 * GET  ?user_id=X           → list packages for this dietitian
 * POST action=add            → INSERT INTO package
 * POST action=edit           → UPDATE package
 * POST action=delete         → DELETE FROM package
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
    $sql = "SELECT package_id, package_name, package_description, package_image, package_date, package_price
               FROM package WHERE user_id='$user_id'";
    $result = mysqli_query($con, $sql);
    $pkgs = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $imgUrl = '';
        if (!empty($row['package_image'])) {
            $imgUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/upload/' . $row['package_image'];
        }
        $row['image_url'] = $imgUrl;
        $pkgs[] = $row;
    }
    $response = ["status" => "success", "packages" => $pkgs];

}
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    if ($action === 'add') {
        $user_id = intval($_POST['user_id'] ?? 0);
        $name = mysqli_real_escape_string($con, trim($_POST['package_name'] ?? ''));
        $description = mysqli_real_escape_string($con, trim($_POST['package_description'] ?? ''));
        $date = mysqli_real_escape_string($con, trim($_POST['package_date'] ?? ''));
        $price = mysqli_real_escape_string($con, trim($_POST['package_price'] ?? 0));

        if ($user_id <= 0 || $name === '') {
            $response['message'] = 'user_id and package_name are required';
            echo json_encode($response);
            exit;
        }
        $sql = "INSERT INTO package(user_id, package_name, package_description, package_date, package_price)
                VALUES('$user_id','$name','$description','$date','$price')";
        if (mysqli_query($con, $sql)) {
            $response = ["status" => "success", "message" => "Package added"];
        }
        else {
            $response['message'] = 'DB error: ' . mysqli_error($con);
        }

    }
    elseif ($action === 'edit') {
        $package_id = intval($_POST['package_id'] ?? 0);
        $name = mysqli_real_escape_string($con, trim($_POST['package_name'] ?? ''));
        $description = mysqli_real_escape_string($con, trim($_POST['package_description'] ?? ''));
        $date = mysqli_real_escape_string($con, trim($_POST['package_date'] ?? ''));
        $price = mysqli_real_escape_string($con, trim($_POST['package_price'] ?? 0));

        if ($package_id <= 0) {
            $response['message'] = 'package_id is required';
            echo json_encode($response);
            exit;
        }
        $sql = "UPDATE package SET package_name='$name', package_description='$description',
                package_date='$date', package_price='$price' WHERE package_id='$package_id'";
        if (mysqli_query($con, $sql)) {
            $response = ["status" => "success", "message" => "Package updated"];
        }
        else {
            $response['message'] = 'DB error: ' . mysqli_error($con);
        }

    }
    elseif ($action === 'delete') {
        $package_id = intval($_POST['package_id'] ?? 0);
        if ($package_id <= 0) {
            $response['message'] = 'package_id is required';
            echo json_encode($response);
            exit;
        }
        $sql = "DELETE FROM package WHERE package_id='$package_id'";
        if (mysqli_query($con, $sql)) {
            $response = ["status" => "success", "message" => "Package deleted"];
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
