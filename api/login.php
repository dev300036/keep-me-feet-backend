<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include('../commonfiles/config.php');

// Default response
$response = [
    "status" => "error",
    "message" => "Invalid Request"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Accept fields from Flutter (user_emailid + Password)
    // or from web form (user_emailid + user_password)
    $email = isset($_POST['user_emailid']) ? trim($_POST['user_emailid']) : '';
    $password = isset($_POST['Password']) ? $_POST['Password']
        : (isset($_POST['user_password']) ? $_POST['user_password'] : '');

    // Basic validation
    if ($email === '' || $password === '') {
        $response['message'] = 'Email and password are required';
        echo json_encode($response);
        exit;
    }

    // Fetch user by email
    $email_escaped = mysqli_real_escape_string($con, $email);
    $sql = "SELECT user_id, user_fname, user_lname, user_emailid,
                      user_password, user_roleid, image, user_contactno
               FROM user
               WHERE user_emailid = '$email_escaped'
               LIMIT 1";
    $result = mysqli_query($con, $sql);

    if (!$result) {
        $response['message'] = 'Database error';
        $response['error'] = mysqli_error($con);
        echo json_encode($response);
        exit;
    }

    if (mysqli_num_rows($result) === 0) {
        $response['message'] = 'No account found with this email';
        echo json_encode($response);
        exit;
    }

    $user = mysqli_fetch_assoc($result);

    // Verify password (supports both hashed and plain-text passwords)
    $passwordValid = password_verify($password, $user['user_password'])
        || ($password === $user['user_password']);

    if (!$passwordValid) {
        $response['message'] = 'Incorrect password';
        echo json_encode($response);
        exit;
    }

    // Login successful — return user data (never return the password)
    $response = [
        "status" => "success",
        "message" => "Login successful",
        "user" => [
            "id" => $user['user_id'],
            "first_name" => $user['user_fname'],
            "last_name" => $user['user_lname'],
            "email" => $user['user_emailid'],
            "role_id" => $user['user_roleid'],
            "image" => $user['image'],
            "contact" => $user['user_contactno']
        ]
    ];
}

echo json_encode($response);
?>