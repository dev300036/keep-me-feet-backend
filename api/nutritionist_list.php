<?php
/*
 * Nutritionist List API
 * ---------------------
 * GET → returns all active nutritionists (role_id = 3) with dietitian profile + avg rating
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request", "nutritionists" => []];

$sql = "SELECT
            u.user_id,
            u.user_fname,
            u.user_lname,
            u.user_emailid,
            u.user_contactno,
            u.user_address,
            u.image,
            d.disease_name  AS speciality,
            d.education,
            d.experience,
            d.description,
            COALESCE(ROUND(AVG(r.rating_count), 1), 0) AS avg_rating,
            COUNT(r.rating_id) AS rating_count
        FROM user u
        LEFT JOIN dietitian d ON d.user_id = u.user_id
        LEFT JOIN rating r    ON r.dietitian_id = u.user_id
        WHERE u.user_roleid = 2
        GROUP BY 
            u.user_id,
            u.user_fname,
            u.user_lname,
            u.user_emailid,
            u.user_contactno,
            u.user_address,
            u.image,
            d.disease_name,
            d.education,
            d.experience,
            d.description
        ORDER BY avg_rating DESC";

$result = mysqli_query($con, $sql);
if (!$result) {
    $response['message'] = 'Database error';
    $response['error'] = mysqli_error($con);
    echo json_encode($response);
    exit;
}

$list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $imageUrl = '';
    if (!empty($row['image'])) {
        $imageUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/image/' . $row['image'];
    }
    $list[] = [
        "user_id" => $row['user_id'],
        "first_name" => $row['user_fname'],
        "last_name" => $row['user_lname'],
        "full_name" => trim($row['user_fname'] . ' ' . $row['user_lname']),
        "email" => $row['user_emailid'],
        "contact" => $row['user_contactno'],
        "address" => $row['user_address'],
        "image" => $row['image'],
        "image_url" => $imageUrl,
        "speciality" => $row['speciality'] ?? '',
        "education" => $row['education'] ?? '',
        "experience" => $row['experience'] ?? '',
        "description" => $row['description'] ?? '',
        "avg_rating" => floatval($row['avg_rating']),
        "rating_count" => intval($row['rating_count']),
    ];
}

$response = [
    "status" => "success",
    "message" => "Nutritionists fetched successfully",
    "nutritionists" => $list
];

echo json_encode($response);
?>
