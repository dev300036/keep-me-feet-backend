<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');

include('../commonfiles/config.php');

$response = [
    "status" => "error",
    "message" => "Invalid Request"
];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // List all inquiries
    $sql = "SELECT * FROM inquiry ORDER BY inquiry_id DESC";
    $result = mysqli_query($con, $sql);

    if (!$result) {
        $response['message'] = "Database error";
        $response['error'] = mysqli_error($con);
        echo json_encode($response);
        exit;
    }

    $inquiries = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $inquiries[] = $row;
    }

    $response = [
        "status" => "success",
        "data" => $inquiries
    ];
}
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete inquiry
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $inquiry_id = isset($_POST['inquiry_id']) ? intval($_POST['inquiry_id']) : 0;

    if ($action === 'delete' && $inquiry_id > 0) {
        $sql = "DELETE FROM inquiry WHERE inquiry_id = '$inquiry_id'";
        $result = mysqli_query($con, $sql);

        if ($result) {
            $response = [
                "status" => "success",
                "message" => "Inquiry deleted successfully"
            ];
        }
        else {
            $response['message'] = "Failed to delete inquiry";
            $response['error'] = mysqli_error($con);
        }
    }
    else {
        $response['message'] = "Invalid action or inquiry_id";
    }
}

echo json_encode($response);
?>
