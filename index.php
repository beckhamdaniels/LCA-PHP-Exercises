<?php

include_once 'db_connect.php';


$sql = "SELECT id, name, email, department FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TechVibe - Employee Directory</title>
</head>
<body>

    <h2>TechVibe Employee Directory</h2>

    
    <p><a href="create.php">+ Add New Employee</a></p>

    
    <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
        <p style="color: red;"><strong>Employee record deleted successfully.</strong></p>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['department']); ?></td>
                        <td>
                            
                            <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                            <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this employee?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No employees found in the database.</p>
    <?php endif; ?>

    <?php 
    
    $conn->close(); 
    ?>

</body>
</html>