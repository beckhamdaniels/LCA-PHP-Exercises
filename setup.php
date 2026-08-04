<?php 

    include 'db_connect.php';

    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT(25) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL,
        department VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    if($conn ->query($sql) === TRUE){
        echo "Table 'users' created successfully <br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }
    $conn->close();