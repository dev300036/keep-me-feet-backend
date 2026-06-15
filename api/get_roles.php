<?php
header('Content-Type: application/json');
include('../commonfiles/config.php');

$response = [
    "status" => "error",
    "message" => "Failed to fetch roles",
    "data" => []
];

$query = "SELECT * FROM user_role";
$result = mysqli_query($con, $query);

if ($result) {
    while ($row = mysqli_fetch_row($result)) {
        $response["data"][] = [
            "id" => $row[0],
            "name" => $row[1]
        ];
    }
    $response["status"] = "success";
    $response["message"] = "Roles fetched successfully";
}
else {
    $response["error"] = mysqli_error($con);
}

echo json_encode($response);
?>
