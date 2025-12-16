
<?php 
include "connect.php";

// Get ID from URL
$id = $_GET['id'] ?? 0;
if (!$id) {
    die("Invalid ID.");
}

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM blog WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Record not found.");
}

$blog = $result->fetch_assoc();

// Initialize variables for the form
$name = $blog['name'] ?? '';
$lastname = $blog['lname'] ?? '';
$email = $blog['email'] ?? '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $lastname = $_POST['lname'] ?? '';
    $email = $_POST['email'] ?? '';

    $updateStmt = $conn->prepare("UPDATE blog SET name=?, lastname=?, email=? WHERE id=?");
    $updateStmt->bind_param("sssi", $name, $lastname, $email, $id);

    if ($updateStmt->execute()) {
        header("Location: read.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form method="post" action="">
        <input type="text" name="name" 
               value="<?php echo htmlspecialchars($name); ?>" 
               placeholder="Enter Name" required><br><br>

        <input type="text" name="lname" 
               value="<?php echo htmlspecialchars($lastname); ?>" 
               placeholder="Enter Lastname" required><br><br>

        <input type="email" name="email" 
               value="<?php echo htmlspecialchars($email); ?>" 
               placeholder="Enter Email" required><br><br>

        <button type="submit">Update User</button>
    </form>
</body>
</html>
