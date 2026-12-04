<?php
require '../../constants/db_config.php';
require '../constants/check-login.php';
$training = ucwords($_POST['training']);
$institution = ucwords($_POST['institution']);
$timeframe = ucwords($_POST['timeframe']);

// Check if a file was actually uploaded
if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {
    // Check file size before trying to read it
    if ($_FILES["certificate"]["size"] > 1000000) {
        header("location:../training.php?r=2290"); // File too large error
        exit();
    }
    $certificate = addslashes(file_get_contents($_FILES['certificate']['tmp_name']));
} else {
    $certificate = null;
}

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    if ($certificate === null) {
        // Insert without certificate
        $stmt = $conn->prepare("INSERT INTO tbl_training (member_no, training, institution, timeframe) 
                              VALUES (:member, :training, :institution, :timeframe)");
    } else {
        // Insert with certificate
        $stmt = $conn->prepare("INSERT INTO tbl_training (member_no, training, institution, timeframe, certificate) 
                              VALUES (:member, :training, :institution, :timeframe, :certificate)");
        $stmt->bindParam(':certificate', $certificate);
    }
    
    $stmt->bindParam(':member', $myid);
    $stmt->bindParam(':training', $training);
    $stmt->bindParam(':institution', $institution);
    $stmt->bindParam(':timeframe', $timeframe);
    $stmt->execute();
    
    header("location:../training.php?r=1964"); // Success
    exit();
    
} catch(PDOException $e) {
    // Log error and redirect with error message
    error_log($e->getMessage());
    header("location:../training.php?r=2342"); // Database error
    exit();
}
?>