<?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "blood_donation";


    $conn = new mysqli($servername,$username,$password,$dbname);

    if ($conn->connect_error) {
        die("connection failed:". $conn->connect_error);
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
         $email=$_POST['email'];
         $password=$_POST['password'];
    
        $sql = "SELECT * FROM login WHERE email =? AND password = ?"; 
    
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $password);
    // Execute the statement     
        $stmt->execute();
    
    // Get result
        $result = $stmt->get_result();
    
    // Check if there's a row with the given email and password
    
    if ($result -> num_rows == 1) {
        // Login successful
        // Redirect to the home page or wherever you want
        // $_SESSION["email"] = $email;  Store user email in session for further use
        //    echo'login successfull';
        header("Location: home.php?email=" . urlencode($email));
        exit();
    } else {
        // Login failed
        // echo "Invalid email or password. Please try again.";
        $message = "Inval password and username";
        // header("Location: login.html");
        echo "<script type='text/javascript'>alert('$message');window.location = '/Blood-Bank-And-Donation-Management-System-master/login.html';</script>";
    }
 
    // Close statement
    $stmt->close();
}

?>