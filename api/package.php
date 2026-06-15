<?php
/*
 * Package API
 * -----------
 * GET  ?dietitian_id=X  → list packages for a nutritionist
 * POST {description}    → original insert logic (kept for web compatibility)
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request"];

// ── GET: list packages by dietitian ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $dietitian_id = isset($_GET['dietitian_id']) ? intval($_GET['dietitian_id']) : 0;
    if ($dietitian_id <= 0) {
        $response['message'] = 'dietitian_id is required';
        echo json_encode($response);
        exit;
    }
    $result = mysqli_query($con, "SELECT * FROM package WHERE user_id = $dietitian_id");
    if (!$result) {
        $response['message'] = 'Database error';
        $response['error'] = mysqli_error($con);
        echo json_encode($response);
        exit;
    }
    $packages = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $imgUrl = '';
        if (!empty($row['package_image'])) {
            $imgUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/upload/' . $row['package_image'];
        }
        $packages[] = [
            "package_id" => $row['package_id'],
            "package_name" => $row['package_name'],
            "package_image_url" => $imgUrl,
            "price" => $row['price'] ?? '',
        ];
    }
    $response = ["status" => "success", "message" => "Packages fetched", "packages" => $packages];
    echo json_encode($response);
    exit;
}

// ── POST: original insert (kept for web) ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    if (!empty($data))
        $_POST = $data;

    if (isset($_POST["description"])) {
        $description = mysqli_real_escape_string($con, $_POST["description"]);
        $sql = "INSERT INTO dietitian(description) VALUES('$description')";
        $abc = mysqli_query($con, $sql);
        $response = $abc
            ? ["status" => "success", "message" => "Package description added successfully."]
            : ["status" => "error", "message" => "Failed to add package."];
    }
    else {
        $response['message'] = "Description is required.";
    }
}

echo json_encode($response);
?>
