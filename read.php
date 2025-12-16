<?php
    include "connect.php";

    $sql="SELECT * FROM blog";
    $result=$conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Users list</h2>
    <a href="create.php">Add new user</a>

<table border="1" cellpadding="5">
            
                <tr>
                    <th>ID</th>
                     <th>NAME</th>
                      <th>LASTNAME</th>
                       <th>EMAIL</th>
                       <th>ACTIONS</th>
                </tr>

        <?php
if ($result->num_rows > 0): 
    while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['lastname']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td>
                 <a href="update.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="3">No users found</td>
    </tr>
<?php endif; ?>
</table>


</body>
</html>