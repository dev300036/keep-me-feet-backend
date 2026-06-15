<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

include('../commonfiles/config.php');

$response = [
    "status" => "error",
    "message" => "Invalid Request"
];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    // Total Clients (role_id = 1)
    $resClients = mysqli_query($con, "SELECT COUNT(user_id) as total FROM user WHERE user_roleid = '1'");
    $clientsCount = ($resClients && $row = mysqli_fetch_assoc($resClients)) ? $row['total'] : 0;

    // Total Dietitians (role_id = 2)
    $resDietitians = mysqli_query($con, "SELECT COUNT(user_id) as total FROM user WHERE user_roleid = '2'");
    $dietitiansCount = ($resDietitians && $row = mysqli_fetch_assoc($resDietitians)) ? $row['total'] : 0;

    // Total Packages
    $resPackages = mysqli_query($con, "SELECT COUNT(package_id) as total FROM package");
    $packagesCount = ($resPackages && $row = mysqli_fetch_assoc($resPackages)) ? $row['total'] : 0;

    // Total Inquiries
    $resInquiries = mysqli_query($con, "SELECT COUNT(inquiry_id) as total FROM inquiry");
    $inquiriesCount = ($resInquiries && $row = mysqli_fetch_assoc($resInquiries)) ? $row['total'] : 0;

    $response = [
        "status" => "success",
        "data" => [
            "clients" => $clientsCount,
            "dietitians" => $dietitiansCount,
            "packages" => $packagesCount,
            "inquiries" => $inquiriesCount
        ]
    ];
}

echo json_encode($response);
?>
