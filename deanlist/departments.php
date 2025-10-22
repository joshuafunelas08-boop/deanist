<?php
include("connect.php");

// --- Add Department ---
if (isset($_POST['add'])) {
    $name = $_POST['department_name'];
    $head = $_POST['department_head'];

    $stmt = $conn->prepare("INSERT INTO departments (department_name, department_head) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $head);
    $stmt->execute();
    $stmt->close();

    header("Location: departments.php");
    exit;
}

// --- Delete Department ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM departments WHERE department_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: departments.php");
    exit;
}

// --- Update Department ---
if (isset($_POST['update'])) {
    $id = $_POST['department_id'];
    $name = $_POST['department_name'];
    $head = $_POST['department_head'];

    $stmt = $conn->prepare("UPDATE departments SET department_name=?, department_head=? WHERE department_id=?");
    $stmt->bind_param("ssi", $name, $head, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: departments.php");
    exit;
}

// --- Fetch All Departments ---
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Departments Management</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: radial-gradient(circle at top left, #4a0000, #1a0000); /* 🔴 dark red gradient */
    color: #fff;
    margin: 0;
    padding: 0;
}
header {
    text-align: center;
    padding: 20px;
    background: #8b0000; /* deep red header */
    color: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
}
h1 { color: #fff; margin: 0; }

.form-box {
    background: #2b0000; /* darker red box */
    width: 60%;
    margin: 20px auto;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.4);
}
form { display: flex; flex-wrap: wrap; gap: 10px; }
input {
    flex: 1 1 45%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    background: #3a0000;
    color: #fff;
}
button {
    background: #4d0101ff;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    color: #ffffffff;
    font-weight: bold;
}
button:hover { background: #5b0000ff; }

table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    background: #2b0000;
    border-radius: 10px;
    overflow: hidden;
}
th, td {
    padding: 12px;
    border-bottom: 1px solid #400000;
    text-align: center;
}
th { background: #4d0101ff; color: #ffffffff; }
tr:hover { background: #3a0000; }

a.btn-delete {
    text-decoration: none;
    background: #ff5252;
    color: #fff;
    padding: 6px 10px;
    border-radius: 6px;
    font-weight: bold;
}
#backButton {
    position: fixed;
    top: -50px;
    left: 50%;
    transform: translateX(-50%);
    transition: top 0.3s;
    z-index: 1000;
}
#backButton a {
    text-decoration: none;
    background: #4d0101ff;
    color: #000;
    padding: 10px 15px;
    border-radius: 8px;
    font-weight: bold;
}
</style>
</head>
<body>

<header>
    <h1>🏫 Departments Management</h1>
</header>

<div class="form-box">
    <h2>Add New Department</h2>
    <form method="POST">
        <input type="text" name="department_name" placeholder="Department Name" required>
        <input type="text" name="department_head" placeholder="Department Head" required>
        <button type="submit" name="add">Add Department</button>
    </form>
</div>

<table>
    <tr>
        <th>Department Name</th>
        <th>Department Head</th>
        <th>Action</th>
    </tr>
    <?php while($row = $departments->fetch_assoc()): ?>
    <tr>
        <form method="POST">
            <input type="hidden" name="department_id" value="<?php echo $row['department_id']; ?>">
            <td><input type="text" name="department_name" value="<?php echo htmlspecialchars($row['department_name']); ?>"></td>
            <td><input type="text" name="department_head" value="<?php echo htmlspecialchars($row['department_head']); ?>"></td>
            <td>
                <button type="submit" name="update">Update</button>
                <a href="departments.php?delete=<?php echo $row['department_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Remove</a>
            </td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>

<div id="backButton">
    <a href="index.php">← Back</a>
</div>

</body>
</html>
