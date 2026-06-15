<?php
/*
 * Dietitian Clients API
 *
 * Mode 1: GET ?dietitian_user_id=X
 *   → returns all clients that have a dietplan assigned by this dietitian
 *
 * Mode 2: GET ?client_user_id=X
 *   → returns full profile for one client (user + client tables)
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = ["status" => "error", "message" => "Invalid Request"];

if (isset($_GET['client_user_id'])) {
    // ── Mode 2: Single client profile ──────────────────────────────
    $client_user_id = intval($_GET['client_user_id']);
    if ($client_user_id <= 0) {
        $response['message'] = 'client_user_id is required';
        echo json_encode($response);
        exit;
    }

    $uSql = "SELECT user_id, user_fname, user_lname, user_emailid, user_contactno, user_address, image
             FROM user WHERE user_id='$client_user_id' LIMIT 1";
    $uRes = mysqli_query($con, $uSql);
    if (!$uRes || mysqli_num_rows($uRes) === 0) {
        $response['message'] = 'Client not found';
        echo json_encode($response);
        exit;
    }
    $user = mysqli_fetch_assoc($uRes);

    $cSql = "SELECT user_age, user_height, user_weight, user_bloodgroup, user_disease
             FROM client WHERE user_id='$client_user_id' LIMIT 1";
    $cRes = mysqli_query($con, $cSql);
    $client = $cRes ? mysqli_fetch_assoc($cRes) : [];

    $imgUrl = '';
    if (!empty($user['image'])) {
        $imgUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/image/' . $user['image'];
    }

    $response = [
        "status" => "success",
        "client" => [
            "user_id" => $user['user_id'],
            "first_name" => $user['user_fname'],
            "last_name" => $user['user_lname'],
            "full_name" => trim($user['user_fname'] . ' ' . $user['user_lname']),
            "email" => $user['user_emailid'],
            "contact" => $user['user_contactno'],
            "address" => $user['user_address'],
            "image" => $user['image'],
            "image_url" => $imgUrl,
            "age" => $client['user_age'] ?? '',
            "height" => $client['user_height'] ?? '',
            "weight" => $client['user_weight'] ?? '',
            "blood_group" => $client['user_bloodgroup'] ?? '',
            "disease" => $client['user_disease'] ?? '',
        ]
    ];

}
elseif (isset($_GET['dietitian_user_id'])) {
    // ── Mode 1: List clients for this dietitian ─────────────────────
    $dietitian_user_id = intval($_GET['dietitian_user_id']);
    if ($dietitian_user_id <= 0) {
        $response['message'] = 'dietitian_user_id is required';
        echo json_encode($response);
        exit;
    }

    // Get dietitian_id from dietitian table
    $dSql = "SELECT dietitian_id FROM dietitian WHERE user_id='$dietitian_user_id' LIMIT 1";
    $dRes = mysqli_query($con, $dSql);
    $dRow = $dRes ? mysqli_fetch_assoc($dRes) : null;
    $dietitian_id = $dRow ? $dRow['dietitian_id'] : 0;

    // Get all diet plans for this dietitian (via package.user_id = dietitian user_id)
    $sql = "SELECT DISTINCT u.user_id, u.user_fname, u.user_lname, u.user_emailid,
                   u.user_contactno, u.image, dp.diet_id, dp.package_dur,
                   p.package_name, p.package_price
            FROM dietplan dp
            JOIN package  p  ON p.package_id = dp.package_id
            JOIN user     u  ON u.user_id    = dp.user_id
            WHERE p.user_id = '$dietitian_user_id'
            ORDER BY u.user_fname";
    $result = mysqli_query($con, $sql);
    $clients = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $imgUrl = '';
        if (!empty($row['image'])) {
            $imgUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/image/' . $row['image'];
        }
        $clients[] = [
            "user_id" => $row['user_id'],
            "first_name" => $row['user_fname'],
            "last_name" => $row['user_lname'],
            "full_name" => trim($row['user_fname'] . ' ' . $row['user_lname']),
            "email" => $row['user_emailid'],
            "contact" => $row['user_contactno'],
            "image" => $row['image'],
            "image_url" => $imgUrl,
            "diet_id" => $row['diet_id'],
            "package_name" => $row['package_name'],
            "package_price" => $row['package_price'],
            "package_dur" => $row['package_dur'],
        ];
    }
    $response = ["status" => "success", "clients" => $clients];
}
else {
    $response['message'] = 'Missing parameter: dietitian_user_id or client_user_id';
}

echo json_encode($response);
?>
