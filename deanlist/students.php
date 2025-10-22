<?php
include("connect.php");

// --- Add Student ---
if (isset($_POST['add'])) {
    $student_number = $_POST['student_number'];
    $name = $_POST['name'];
    $year_level = $_POST['year_level'];
    $section = $_POST['section'];
    $department_id = $_POST['department_id'];
    $gpa = $_POST['gpa'];
    $email = $_POST['email'];
    $contact_number = $_POST['contact_number'];

    $stmt = $conn->prepare("INSERT INTO students (student_number, name, year_level, section, department_id, gpa, email, contact_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssidss", $student_number, $name, $year_level, $section, $department_id, $gpa, $email, $contact_number);
    $stmt->execute();
    $stmt->close();

    header("Location: students.php");
    exit;
}

// --- Delete Student ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE student_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: students.php");
    exit;
}

// --- Update Student ---
if (isset($_POST['update'])) {
    $student_id = $_POST['student_id'];
    $student_number = $_POST['student_number'];
    $name = $_POST['name'];
    $year_level = $_POST['year_level'];
    $section = $_POST['section'];
    $department_id = $_POST['department_id'];
    $gpa = $_POST['gpa'];
    $email = $_POST['email'];
    $contact_number = $_POST['contact_number'];

    $stmt = $conn->prepare("UPDATE students SET student_number=?, name=?, year_level=?, section=?, department_id=?, gpa=?, email=?, contact_number=? WHERE student_id=?");
    $stmt->bind_param("ssssidssi", $student_number, $name, $year_level, $section, $department_id, $gpa, $email, $contact_number, $student_id);
    $stmt->execute();
    $stmt->close();

    header("Location: students.php");
    exit;
}

// --- Fetch All Students ---
$students = $conn->query("SELECT s.*, d.department_name FROM students s JOIN departments d ON s.department_id = d.department_id ORDER BY s.name ASC");

// --- Fetch Departments for Dropdown ---
$departments = $conn->query("SELECT * FROM departments ORDER BY department_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Students Management</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: radial-gradient(circle at top left, #3b0000, #120000);
    color: #fff;
    margin: 0;
    padding: 0;
}
header {
    text-align: center;
    padding: 20px;
    background: #400000;
    box-shadow: 0 2px 10px rgba(255, 0, 0, 0.5);
}
h1 { color: #ff4d4d; margin: 0; }

.form-box {
    background: #600000;
    width: 70%;
    margin: 20px auto;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(255,0,0,0.3);
}
form { display: flex; flex-wrap: wrap; gap: 10px; }
input, select {
    flex: 1 1 45%;
    padding:10px;
    border:none;
    border-radius:8px;
    background:#330000;
    color:#fff;
}
button {
    background:#ff4d4d;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;
    color:#fff;
    font-weight:bold;
}
button:hover { background:#ff1a1a; }

table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    background:#4d0000;
    border-radius:10px;
    overflow:hidden;
    box-shadow: 0 0 15px rgba(255,0,0,0.3);
}
th, td {
    padding:12px;
    border-bottom:1px solid #660000;
    text-align:center;
}
th {
    background:#800000;
    color:#fff;
}
tr:hover { background:#5c0000; }
a.btn {
    text-decoration:none;
    background: #cececeff;
    color:#fff;
    padding:6px 10px;
    border-radius:6px;
    font-weight:bold;
}
a.btn-delete {
    background:#ff5252;
    color:#fff;
}
</style>
</head>
<body>

<header>
    <h1>👩‍🎓 Students Management</h1>
</header>

<div class="form-box">
    <h2>Add New Student</h2>
    <form method="POST">
        <input type="text" name="student_number" placeholder="Student Number" required>
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="text" name="year_level" placeholder="Year Level" required>
        <input type="text" name="section" placeholder="Section" required>
        <select name="department_id" required>
            <option value="">Select Department</option>
            <?php while($d = $departments->fetch_assoc()): ?>
                <option value="<?php echo $d['department_id']; ?>"><?php echo htmlspecialchars($d['department_name']); ?></option>
            <?php endwhile; ?>
        </select>
        <input type="number" step="0.01" name="gpa" placeholder="GPA" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="contact_number" placeholder="Contact Number" required>
        <button type="submit" name="add">Add Student</button>
    </form>
</div>

<table>
    <tr>
        <th>Student Number</th>
        <th>Name</th>
        <th>Year</th>
        <th>Section</th>
        <th>Department</th>
        <th>GPA</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Actions</th>
    </tr>
    <?php while($row = $students->fetch_assoc()): ?>
    <tr>
        <form method="POST">
            <input type="hidden" name="student_id" value="<?php echo $row['student_id']; ?>">
            <td><input type="text" name="student_number" value="<?php echo htmlspecialchars($row['student_number']); ?>"></td>
            <td><input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>"></td>
            <td><input type="text" name="year_level" value="<?php echo htmlspecialchars($row['year_level']); ?>"></td>
            <td><input type="text" name="section" value="<?php echo htmlspecialchars($row['section']); ?>"></td>
            <td>
                <select name="department_id">
                    <?php 
                    $departments2 = $conn->query("SELECT * FROM departments ORDER BY department_name ASC");
                    while($d2 = $departments2->fetch_assoc()): ?>
                        <option value="<?php echo $d2['department_id']; ?>" <?php if($d2['department_id']==$row['department_id']) echo "selected"; ?>>
                            <?php echo htmlspecialchars($d2['department_name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </td>
            <td><input type="number" step="0.01" name="gpa" value="<?php echo htmlspecialchars($row['gpa']); ?>"></td>
            <td><input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>"></td>
            <td><input type="text" name="contact_number" value="<?php echo htmlspecialchars($row['contact_number']); ?>"></td>
            <td>
                <button type="submit" name="update">Update</button>
                <a href="students.php?delete=<?php echo $row['student_id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Remove</a>
            </td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
