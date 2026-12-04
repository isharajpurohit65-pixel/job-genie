<?php
// System/app/register-process.php
include('../constants/db_config.php');
session_start();

header('Content-Type: application/json');
$response = array();

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get form data
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $role = $_POST['role']; // This should be 'jobseeker' or 'employer'
    $member_no = uniqid(); // Generate unique member number
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM tbl_users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($result['count'] > 0) {
        $response['status'] = 'error';
        $response['message'] = 'Email already exists!';
        echo json_encode($response);
        exit();
    }
    
    // If email doesn't exist, proceed with registration
    $stmt = $conn->prepare("INSERT INTO tbl_users (member_no, first_name, last_name, email, password, role, created_at) 
                          VALUES (:member_no, :first_name, :last_name, :email, :password, :role, NOW())");
    
    if($stmt->execute([
        ':member_no' => $member_no,
        ':first_name' => $first_name,
        ':last_name' => $last_name,
        ':email' => $email,
        ':password' => $password,
        ':role' => $role
    ])) {
        $response['status'] = 'success';
        $response['message'] = 'Registration successful!';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Registration failed. Please try again.';
    }
    
} catch(PDOException $e) {
    $response['status'] = 'error';
    $response['message'] = 'Database error: ' . $e->getMessage();
}

echo json_encode($response);
$conn = null;
?>