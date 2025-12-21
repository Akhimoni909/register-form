<?php
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$password = $_POST['password'];


//database connention
$conn = new mysqli('localhost','root','','html');
if($conn->connect_error){
    die('Connection Failed :'.$conn->connect_error);

}
else{
    $stmt = $conn->prepare("insert into registration(firstName, lastName, gender, email, password) 
    values(?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi",$firstName, $lastName, $gender, $email, $password);
    $stmt->execute();
    echo '<script>alert("Registered Succesfully")</script>';
    $stmt->close();
    $conn->close();
}




?>