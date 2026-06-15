<?php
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($email === '' || $password === '') {
        $response['message'] = 'Email and password are required';
        echo json_encode($response);
        exit;
    }

    $email_escaped = mysqli_real_escape_string($con, $email);
    // Query the separate admin table
    $sql = "SELECT id, name, email, password FROM admin WHERE email = '$email_escaped' LIMIT 1";
    $result = mysqli_query($con, $sql);

    if (!$result) {
        $response['message'] = 'Database error';
        $response['error'] = mysqli_error($con);
        echo json_encode($response);
        exit;
    }

    if (mysqli_num_rows($result) === 0) {
        $response['message'] = 'Admin account not found with this email';
        echo json_encode($response);
        exit;
    }

    $admin = mysqli_fetch_assoc($result);

    // Ensure we handle both plain text or hashed. The original PHP login used plain text equality `==`
    if ($password !== $admin['password'] && !password_verify($password, $admin['password'])) {
        $response['message'] = 'Incorrect password';
        echo json_encode($response);
        exit;
    }

    // Success (role_id 99 is assigned locally for Flutter session logic)
    $response = [
        "status" => "success",
        "message" => "Admin Login successful",
        "user" => [
            "id" => $admin['id'],
            "first_name" => $admin['name'],
            "last_name" => "Admin",
            "email" => $admin['email'],
            "role_id" => "99",
            "image" => "default.png",
            "contact" => ""
        ]
    ];
}

echo json_encode($response);
?>
