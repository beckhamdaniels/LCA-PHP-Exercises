<?php 

    include 'db_connect.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $department = $_POST['department'];

        
        $stmt = $conn->prepare("INSERT INTO users (name, email, department) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $department);

        if ($stmt->execute()) {
            echo "New user added successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }

        
        $stmt->close();
        $conn->close();
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TechVibe - Add Employee</title>
</head>
<body>

    <h2>Add New Employee</h2>
  

    <!-- Form sending data to itself via POST -->
    <form action="create.php" method="POST">
        <div>
            <label for="name">Full Name:</label><br>
            <input type="text"  name="name" required>
        </div>
        <br>
        <div>
            <label for="email">Email Address:</label><br>
            <input type="email" name="email" required>
        </div>
        <br>
        <div>
            <label for="department">Department:</label><br>
            <input type="text" name="department" required>
        </div>
        <br>
        <button type="submit">Save Employee</button>
    </form>

</body>
</html>
    