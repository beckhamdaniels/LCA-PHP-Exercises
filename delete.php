<?php

include_once 'db_connect.php';

$id=$_GET['id'] ?? null;

if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $id = $_GET['id'];
    
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");

    if ($stmt === false) {
        die("SQL Prepare Error: " . $conn->error);
    }

   
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();

        
    } else {
        echo "Error deleting record: " . $stmt->error;
        $stmt->close();
        $conn->close();
    }
} 
?>