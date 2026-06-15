<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

include('../commonfiles/config.php');

// Default response
$response = [
    "status" => "error",
    "message" => "Invalid Request"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get POST values safely
    $fname = $_POST["Fname"] ?? '';
    $lname = $_POST["Lname"] ?? '';
    $dob = $_POST["DOB"] ?? '';
    $gender = $_POST["gender"] ?? '';
    $address = $_POST["address"] ?? '';
    $userrole = $_POST["user_roleid"] ?? '';
    $email = $_POST["E-Mail"] ?? '';
    $country = $_POST["country"] ?? '';
    $state = $_POST["state"] ?? '';
    $city = $_POST["city"] ?? '';
    $password = $_POST["Password"] ?? '';
    $contactno = $_POST["contactno"] ?? '';

    // Basic validation
    if ($fname == '' || $email == '' || $password == '') {
        $response["message"] = "Required fields missing";
        echo json_encode($response);
        exit;
    }

    // ✅ ADD THIS HERE
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response["message"] = "Invalid email format";
        echo json_encode($response);
        exit;
    }

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/', $password)) {
    $response["message"] = "Password must be at least 8 characters long and include uppercase, lowercase, number, and special character";
    echo json_encode($response);
    exit;
    }

    // Check email exists
    $check = mysqli_query($con, "SELECT user_emailid FROM user WHERE user_emailid='$email'");

    if (!$check) {
        $response["message"] = "Database Error";
        $response["error"] = mysqli_error($con);
        echo json_encode($response);
        exit;
    }

    if (mysqli_num_rows($check) > 0) {
        $response["message"] = "Email already registered";
        echo json_encode($response);
        exit;
    }

    // Image upload
    $imageName = "";

    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {

        $uploadDir = "../image/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $target = $uploadDir . $imageName;

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
            $response["message"] = "Image upload failed";
            echo json_encode($response);
            exit;
        }
    }

    // Password hash removed as requested
    $hashedPassword = $password;

    // Insert query
    $sql = "INSERT INTO user(
        user_roleid,
        user_fname,
        user_lname,
        user_dob,
        user_address,
        country_id,
        state_id,
        city_id,
        user_emailid,
        user_password,
        user_contactno,
        image,
        user_gender
    ) VALUES (
        '$userrole',
        '$fname',
        '$lname',
        '$dob',
        '$address',
        '$country',
        '$state',
        '$city',
        '$email',
        '$hashedPassword',
        '$contactno',
        '$imageName',
        '$gender'
    )";

    $insert = mysqli_query($con, $sql);

    if ($insert) {

        $response["status"] = "success";
        $response["message"] = "Account registered successfully";

    }
    else {

        $response["message"] = "Registration failed";
        $response["error"] = mysqli_error($con);
    }
}

echo json_encode($response);
?>