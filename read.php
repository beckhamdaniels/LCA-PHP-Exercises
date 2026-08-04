 <?php
 
 include 'db_connect.php';

    $sql = 'SELECT * FROM users';
    $result = $conn->query($sql);

    if ($result->num_rows > 0){
      echo "
            <table border='1'>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Department</th>
            </tr>
      ";
      while ($row = $result->fetch_assoc()) {
        echo "
            <tr>
               <td>". $row['id'] ." </td>
               <td>". $row['name'] ." </td>
               <td>". $row['email'] ." </td>
               <td>". $row['department'] ." </td>
            </tr>
        ";
      }
      echo "</table>";
    }
    else {
      echo "No users found";
    }


    $conn->close();