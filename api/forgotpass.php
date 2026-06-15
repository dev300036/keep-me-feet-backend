<?php
header('Content-Type: application/json');
include('../commonfiles/config.php');

$response = array("status" => "error", "message" => "Invalid Request");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!empty($data)) {
        $_POST = $data;
    }

    $pwd = isset($_POST['user_password']) ? mysqli_real_escape_string($con, $_POST['user_password']) : '';

    session_start();
    $user_id = isset($_POST['user_id']) ? mysqli_real_escape_string($con, $_POST['user_id']) : (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '');

    if ($user_id != '' && $pwd != '') {
        $update = "UPDATE user SET user_password = '$pwd' WHERE user_id = '$user_id'";
        $data_update = mysqli_query($con, $update);
        if ($data_update) {
            $response["status"] = "success";
            $response["message"] = "Password updated successfully..";
        }
        else {
            $response["message"] = "Could not update this data sorry";
        }
    }
    else {
        $response["message"] = "Missing user ID or new password";
    }
}
echo json_encode($response);
?>
