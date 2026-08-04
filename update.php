<?php

include_once 'db_connect.php';


$message = "";
$employee = null;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $department = $_POST['department'] ?? '';

    if ($id) {
       
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, department = ? WHERE id = ?");
        
        if ($stmt === false) {
            die("SQL Prepare Error: " . $conn->error);
        }

        
        $stmt->bind_param("sssi", $name, $email, $department, $id);

        if ($stmt->execute()) {
            $message = "User updated successfully!";
        } else {
            $message = "Error updating record: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $message = "Error: Missing record ID for update.";
    }
}


if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    
    $stmt = $conn->prepare("SELECT id, name, email, department FROM users WHERE id = ?");
    
    if ($stmt === false) {
        die("SQL Prepare Error: " . $conn->error);
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        
        $employee = $result->fetch_assoc();
    } else {
        $message = "User ID #{$id} not found in database.";
    }

    $stmt->close();
} else if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $message = "No user ID specified in the URL. Please access this page with ?id=1";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TechVibe - Edit User</title>
</head>
<body>

    <h2>Edit User</h2>

   
    <?php if (!empty($message)): ?>
        <p><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>

    
    <?php if ($employee): ?>
    <form action="update.php?id=<?php echo htmlspecialchars($employee['id']); ?>" method="POST">
        
        
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($employee['id']); ?>">

        <div>
            <label for="name">Full Name:</label><br>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required>
        </div>
        <br>
        <div>
            <label for="email">Email Address:</label><br>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>" required>
        </div>
        <br>
        <div>
            <label for="department">Department:</label><br>
            <input type="text" id="department" name="department" value="<?php echo htmlspecialchars($employee['department']); ?>" required>
        </div>
        <br>
        <button type="submit">Update User</button>
        <a href="index.php">Cancel</a>
    </form>
    <?php endif; ?>

</body>
</html>