<?php
/*
 * Get Diseases API
 * ----------------
 * GET → returns all diseases from disease table
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request", "diseases" => []];

$result = mysqli_query($con, "SELECT * FROM disease ORDER BY disease_name ASC");
if (!$result) {
    $response['message'] = 'Database error';
    $response['error'] = mysqli_error($con);
    echo json_encode($response);
    exit;
}

$diseases = [];
while ($row = mysqli_fetch_assoc($result)) {
    $diseases[] = [
        "id" => $row['disease_id'] ?? $row[0] ?? '',
        "name" => $row['disease_name'] ?? $row[1] ?? '',
    ];
}

$response = [
    "status" => "success",
    "message" => "Diseases fetched successfully",
    "diseases" => $diseases
];

echo json_encode($response);
?>
