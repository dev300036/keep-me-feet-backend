<?php
/*
 * Update Profile API
 * -------------------
 * Method : POST
 * Fields : user_id, fname, lname, address, email (E-Mail), contactno, image (file, optional)
 * Returns: JSON success/error
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

$response = [
    "status" => "error",
    "message" => "Invalid Request"
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode($response);
    exit;
}

// Required field
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
if ($user_id <= 0) {
    $response['message'] = 'user_id is required';
    echo json_encode($response);
    exit;
}

// Accept both 'email' and 'E-Mail' keys (web form uses E-Mail, Flutter uses email)
$fname = mysqli_real_escape_string($con, trim($_POST['fname'] ?? ($_POST['Fname'] ?? '')));
$lname = mysqli_real_escape_string($con, trim($_POST['lname'] ?? ($_POST['Lname'] ?? '')));
$address = mysqli_real_escape_string($con, trim($_POST['address'] ?? ''));
$email = mysqli_real_escape_string($con, trim($_POST['email'] ?? ($_POST['E-Mail'] ?? '')));
$contactno = mysqli_real_escape_string($con, trim($_POST['contactno'] ?? ''));

// Handle image upload (optional)
$imageUpdate = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = '../image/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $target = $uploadDir . $imageName;

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $imageUpdate = ", image='$imageName'";
    }
    else {
        $response['message'] = 'Image upload failed';
        echo json_encode($response);
        exit;
    }
}

// Build update query
$sql = "UPDATE user SET
            user_fname     = '$fname',
            user_lname     = '$lname',
            user_address   = '$address',
            user_emailid   = '$email',
            user_contactno = '$contactno'
            $imageUpdate
        WHERE user_id = $user_id";

$result = mysqli_query($con, $sql);

if (!$result) {
    $response['message'] = 'Database error';
    $response['error'] = mysqli_error($con);
    echo json_encode($response);
    exit;
}

// Fetch updated profile to return
$fetch = mysqli_query($con, "SELECT user_id, user_fname, user_lname, user_emailid,
                                    user_address, user_contactno, user_dob,
                                    user_gender, image
                             FROM user WHERE user_id = $user_id LIMIT 1");
$updated = mysqli_fetch_assoc($fetch);

// Build image URL
$imageUrl = '';
if (!empty($updated['image'])) {
    $imageUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/client_project/image/' . $updated['image'];
}

$response = [
    "status" => "success",
    "message" => "Profile updated successfully",
    "profile" => [
        "user_id" => $updated['user_id'],
        "first_name" => $updated['user_fname'],
        "last_name" => $updated['user_lname'],
        "full_name" => trim($updated['user_fname'] . ' ' . $updated['user_lname']),
        "email" => $updated['user_emailid'],
        "address" => $updated['user_address'],
        "contact" => $updated['user_contactno'],
        "dob" => $updated['user_dob'],
        "gender" => $updated['user_gender'],
        "image" => $updated['image'],
        "image_url" => $imageUrl
    ]
];

echo json_encode($response);
?>
