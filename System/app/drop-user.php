<?php
require '../../constants/settings.php';
require '../constants/check-login.php';

if ($user_online == "true") {
    if ($myrole == "admin") {
        if (isset($_GET['id'])) {
            $user_id = $_GET['id'];
            try {
                $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                $stmt = $conn->prepare("DELETE FROM tbl_users WHERE member_no = :id");
                $stmt->bindParam(':id', $user_id);
                $stmt->execute();
                
                header("location:../manage-users.php?r=0123");
            } catch(PDOException $e) {
                header("location:../manage-users.php?r=4567");
            }
        }
    } else {
        header("location:../../");
    }
} else {
    header("location:../../");
}
?>