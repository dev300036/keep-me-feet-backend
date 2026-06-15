<?php
header('Content-Type: application/json');
include('../commonfiles/config.php');

$response = [
    "status" => "error",
    "message" => "Invalid request",
    "data" => []
];

$type = $_GET['type'] ?? '';

if ($type === 'countries') {
    $query = $con->query("SELECT * FROM countries WHERE status = 1 ORDER BY country_name ASC");
    if ($query) {
        if ($query->num_rows > 0) {
            while ($row = $query->fetch_assoc()) {
                $response["data"][] = [
                    "id" => $row['country_id'],
                    "name" => $row['country_name']
                ];
            }
            $response["status"] = "success";
            $response["message"] = "Countries fetched successfully";
        }
        else {
            $response["message"] = "No countries found";
        }
    }
    else {
        $response["error"] = $con->error;
    }
}
elseif ($type === 'states') {
    $country_id = $_GET['country_id'] ?? '';
    if (!empty($country_id)) {
        $stmt = $con->prepare("SELECT * FROM states WHERE country_id = ? AND status = 1 ORDER BY state_name ASC");
        $stmt->bind_param("i", $country_id);
        $stmt->execute();
        $query = $stmt->get_result();

        if ($query) {
            if ($query->num_rows > 0) {
                while ($row = $query->fetch_assoc()) {
                    $response["data"][] = [
                        "id" => $row['state_id'],
                        "name" => $row['state_name']
                    ];
                }
                $response["status"] = "success";
                $response["message"] = "States fetched successfully";
            }
            else {
                $response["message"] = "No states found";
            }
        }
        else {
            $response["error"] = $con->error;
        }
    }
    else {
        $response["message"] = "Country ID is required";
    }
}
elseif ($type === 'cities') {
    $state_id = $_GET['state_id'] ?? '';
    if (!empty($state_id)) {
        $stmt = $con->prepare("SELECT * FROM cities WHERE state_id = ? AND status = 1 ORDER BY city_name ASC");
        $stmt->bind_param("i", $state_id);
        $stmt->execute();
        $query = $stmt->get_result();

        if ($query) {
            if ($query->num_rows > 0) {
                while ($row = $query->fetch_assoc()) {
                    $response["data"][] = [
                        "id" => $row['city_id'],
                        "name" => $row['city_name']
                    ];
                }
                $response["status"] = "success";
                $response["message"] = "Cities fetched successfully";
            }
            else {
                $response["message"] = "No cities found";
            }
        }
        else {
            $response["error"] = $con->error;
        }
    }
    else {
        $response["message"] = "State ID is required";
    }
}

echo json_encode($response);
?>
