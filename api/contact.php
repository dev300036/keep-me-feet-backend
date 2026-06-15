<?php
header('Content-Type: application/json');
include('../commonfiles/config.php');

$response = array("status" => "error", "message" => "Invalid Request");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Support JSON or Form Data
    $data = json_decode(file_get_contents("php://input"), true);
    if (!empty($data)) {
        $_POST = $data;
    }

    if (isset($_POST["E-Mail"]) && isset($_POST["message"])) {
        $email = mysqli_real_escape_string($con, $_POST["E-Mail"]);
        $contactno = isset($_POST["contactno"]) ? mysqli_real_escape_string($con, $_POST["contactno"]) : '';
        $msg = mysqli_real_escape_string($con, $_POST["message"]);

        $sql = "INSERT INTO Inquiry(email_id,contact_no,message) VALUES('$email','$contactno','$msg')";

        $abc = mysqli_query($con, $sql);
        if ($abc) {
            $response["status"] = "success";
            $response["message"] = "Your Inquiry submitted successfully..";
        }
        else {
            $response["message"] = "Failed to submit inquiry.";
        }
    }
    else {
        $response["message"] = "Email and message are required.";
    }
}
echo json_encode($response);
?>
