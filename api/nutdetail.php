<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);
include('../commonfiles/config.php');
ob_clean();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$response = array("status" => "error", "message" => "Invalid Request");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!empty($data)) {
        $_POST = $data;
    }

    if (isset($_POST["dietitian_id"]) && isset($_POST["user_id"])) {
        $dietitian_id = mysqli_real_escape_string($con, $_POST["dietitian_id"]);
        $user_id = mysqli_real_escape_string($con, $_POST["user_id"]);
        $package_id = isset($_POST["package_id"]) ? mysqli_real_escape_string($con, $_POST["package_id"]) : '';
        $package_dur = isset($_POST["package_dur"]) ? mysqli_real_escape_string($con, $_POST["package_dur"]) : '';

        // dietplan table columns: diet_id, dietitian_id, user_id, package_id, package_dur
        $sql = "INSERT INTO dietplan(dietitian_id, user_id, package_id, package_dur) VALUES('$dietitian_id', '$user_id', '$package_id', '$package_dur')";
        $abc = mysqli_query($con, $sql);

        if ($abc) {
            $response["status"] = "success";
            $response["message"] = "Booked successfully!";
        }
        else {
            $response["message"] = "Failed to book: " . mysqli_error($con);
        }
    }
    else {
        $response["message"] = "Missing parameters.";
    }
}
echo json_encode($response);
?>
