<?php
/*
 * Nutritionist Detail API
 * -----------------------
 * GET ?dietitian_id=X → full profile + packages + avg rating
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request"];

$dietitian_id = isset($_GET['dietitian_id']) ? intval($_GET['dietitian_id']) : 0;
if ($dietitian_id <= 0) {
    $response['message'] = 'dietitian_id is required';
    echo json_encode($response);
    exit;
}

// Fetch user + dietitian profile
$sql = "SELECT
            u.user_id, u.user_fname, u.user_lname, u.user_emailid,
            u.user_contactno, u.user_address, u.image,
            d.disease_name AS speciality, d.education, d.experience, d.description
        FROM user u
        LEFT JOIN dietitian d ON d.user_id = u.user_id
        WHERE u.user_id = $dietitian_id
        LIMIT 1";

$result = mysqli_query($con, $sql);
if (!$result || mysqli_num_rows($result) === 0) {
    $response['message'] = 'Nutritionist not found';
    echo json_encode($response);
    exit;
}

$row = mysqli_fetch_assoc($result);
$imageUrl = '';
if (!empty($row['image'])) {
    $imageUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/image/' . $row['image'];
}

// Fetch packages
$pkgSql = mysqli_query($con, "SELECT * FROM package WHERE user_id = $dietitian_id");
$packages = [];
while ($p = mysqli_fetch_assoc($pkgSql)) {
    $pkgImg = '';
    if (!empty($p['package_image'])) {
        $pkgImg = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/upload/' . $p['package_image'];
    }
    $packages[] = [
        "package_id" => $p['package_id'],
        "package_name" => $p['package_name'],
        "package_image" => $pkgImg,
        "price" => $p['price'] ?? '',
    ];
}

// Avg rating
$rSql = mysqli_query($con, "SELECT AVG(rating_count) AS avg_r, COUNT(*) AS cnt FROM rating WHERE dietitian_id = $dietitian_id");
$rRow = mysqli_fetch_assoc($rSql);
$avgRating = round(floatval($rRow['avg_r']), 1);

$response = [
    "status" => "success",
    "message" => "Nutritionist details fetched",
    "data" => [
        "user_id" => $row['user_id'],
        "first_name" => $row['user_fname'],
        "last_name" => $row['user_lname'],
        "full_name" => trim($row['user_fname'] . ' ' . $row['user_lname']),
        "email" => $row['user_emailid'],
        "contact" => $row['user_contactno'],
        "address" => $row['user_address'],
        "image_url" => $imageUrl,
        "speciality" => $row['speciality'] ?? '',
        "education" => $row['education'] ?? '',
        "experience" => $row['experience'] ?? '',
        "description" => $row['description'] ?? '',
        "avg_rating" => $avgRating,
        "rating_count" => intval($rRow['cnt']),
        "packages" => $packages,
    ]
];

echo json_encode($response);
?>
