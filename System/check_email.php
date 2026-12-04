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
    
    // Check if email exists
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM (
        SELECT email FROM job_seekers WHERE email = :email 
        UNION ALL 
        SELECT email FROM employers WHERE email = :email
    ) as combined");
    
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
    $stmt = $conn->prepare("INSERT INTO job_seekers (email, password, created_at) VALUES (:email, :password, NOW())");
    
    if($stmt->execute([
        ':email' => $email,
        ':password' => $password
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