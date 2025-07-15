<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "blood_donation";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $F_Name = $_POST['F_Name'];
    $L_Name = $_POST['L_Name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $sql = "INSERT INTO login (F_Name, L_Name, email, password)
            VALUES ('$F_Name', '$L_Name', '$email', '$password')";
    
    if($conn->query($sql)===TRUE){
        echo "<script type='text/javascript'>alert('Register Successfully');window.location = '/Blood-Bank-And-Donation-Management-System-master/login.html';</script>";
    }else{
        echo "Error:".$sql."<br>".$conn->error;
    }

}

$conn->close();
?>