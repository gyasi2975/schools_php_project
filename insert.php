<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = $_POST['name'];
    $indexNumber = $_POST['index_number'];
    $gender      = $_POST['gender'];
    $password    = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO student (name, index_number, gender, password)
            VALUES ('$name', '$indexNumber', '$gender', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Student record inserted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
