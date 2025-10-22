<?php
include("connect.php");

// --- Add Record ---
if (isset($_POST['add'])) {
    $student_id = $_POST['student_id'];
    $semester = $_POST['semester'];
    $school_year = $_POST['school_year'];
    $gpa = $_POST['gpa'];

    $sql = "INSERT INTO deans_list (student_id, semester, school_year, gpa) 
            VALUES ('$student_id', '$semester', '$school_year', '$gpa')";
    $conn->query($sql);
    header("Location: deans_list.php");
    exit;
}

// --- Delete Record ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM deans_list WHERE list_id = $id");
    header("Location: deans_list.php");
    exit;
}

// --- Update Record ---
if (isset($_POST['update'])) {
    $list_id = $_POST['list_id'];
    $semester = $_POST['semester'];
    $school_year = $_POST['school_year'];
    $gpa = $_POST['gpa'];

    $sql = "UPDATE deans_list SET semester='$semester', school_year='$school_year', gpa='$gpa' WHERE list_id=$list_id";
    $conn->query($sql);
    header("Location: deans_list.php");
    exit;
}

// --- Fetch All Records ---
$sql = "SELECT dl.list_id, s.name, d.department_name, dl.semester, dl.school_year, dl.gpa, dl.remarks
        FROM deans_list dl
        JOIN students s ON dl.student_id = s.student_id
        JOIN departments d ON s.department_id = d.department_id
        ORDER BY dl.gpa ASC";
$result = $conn->query($sql);

// --- Fetch students for dropdown ---
$students = $conn->query("SELECT student_id, name FROM students ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dean’s List Management</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: radial-gradient(circle at top left, #4a0000, #1a0000); /* 🔴 dark red gradient background */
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
        background: #2b0000; /* darker red form box */
        width: 60%;
        margin: 30px auto;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }
    form { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; }
    select, input[type="text"], input[type="number"] {
        flex: 1 1 45%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        background: #3a0000;
        color: #fff;
    }
    button {
        background: #8b0000;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        color: #000;
        font-weight: bold;
    }
    button:hover { background: #ac0202ff; }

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
    th { background: #8b0000; color: #000; }
    tr:hover { background: #802929ff; }
    a.btn {
        text-decoration: none;
        background: #8b0000;
        color: #000;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: bold;
    }
    a.btn-delete { background: #ff5252; color: #fff; }

    #backButton {
        position: fixed;
        top: -50px;
        left: 20px;
        transition: top 0.3s;
        z-index: 1000;
    }

    #backButton a {
        text-decoration:none;
        background: #ff5252;
        color: #000;
        padding:10px 15px;
        border-radius:8px;
        font-weight:bold;
    }
</style>
</head>
<body>
    
<div id="backButton">
    <a href="index.php">← Back</a>
</div>

<header>
    <h1>⭐ Dean’s List Management</h1>
</header>

<div class="form-box">
    <h2>Add New Dean’s Lister</h2>
    <form method="POST">
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php while ($s = $students->fetch_assoc()): ?>
                <option value="<?php echo $s['student_id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
            <?php endwhile; ?>
        </select>

        <input type="text" name="semester" placeholder="Semester (e.g. 1st Semester)" required>
        <input type="text" name="school_year" placeholder="School Year (e.g. 2025-2026)" required>
        <input type="number" step="0.01" name="gpa" placeholder="GPA" required>
        <button type="submit" name="add">Add Record</button>
    </form>
</div>

<table>
    <tr>
        <th>Student Name</th>
        <th>Department</th>
        <th>Semester</th>
        <th>School Year</th>
        <th>GPA</th>
        <th>Remarks</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <form method="POST">
            <input type="hidden" name="list_id" value="<?php echo $row['list_id']; ?>">
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['department_name']); ?></td>
            <td><input type="text" name="semester" value="<?php echo htmlspecialchars($row['semester']); ?>"></td>
            <td><input type="text" name="school_year" value="<?php echo htmlspecialchars($row['school_year']); ?>"></td>
            <td><input type="number" step="0.01" name="gpa" value="<?php echo htmlspecialchars($row['gpa']); ?>"></td>
            <td><?php echo htmlspecialchars($row['remarks']); ?></td>
            <td>
                <button type="submit" name="update">Update</button>
                <a href="deans_list.php?delete=<?php echo $row['list_id']; ?>" class="btn btn-delete" onclick="return confirm('Are you sure?')">Remove</a>
            </td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>

<div style="text-align:center; margin:20px;">
    <form method="POST" style="display:inline-block; margin-right:10px;">
        <button type="submit" name="add_all" style="background: #ff7043; color:#fff; padding:10px 15px; border:none; border-radius:8px; cursor:pointer;">
            ➕ Add All Eligible Students
        </button>
    </form>

    <form method="GET" action="deans_list.php" style="display:inline-block;">
        <button style="background: #ff7043; color:#000; padding:10px 15px; border:none; border-radius:8px; cursor:pointer;">
            🔄 Refresh Table
        </button>
    </form>
</div>

</body>
</html>
