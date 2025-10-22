<?php
include("connect.php");

// --- Stats ---
$total_students = $conn->query("SELECT COUNT(*) AS total FROM students")->fetch_assoc()['total'];
$total_departments = $conn->query("SELECT COUNT(*) AS total FROM departments")->fetch_assoc()['total'];
$total_deans = $conn->query("SELECT COUNT(*) AS total FROM deans_list")->fetch_assoc()['total'];

// --- Dean’s List Table ---
$search = $_GET['search'] ?? '';
$sql = "
    SELECT s.name, s.year_level, s.section, d.department_name, dl.semester, dl.school_year, dl.gpa, dl.remarks
    FROM deans_list dl
    JOIN students s ON dl.student_id = s.student_id
    JOIN departments d ON s.department_id = d.department_id
    WHERE s.name LIKE '%$search%' OR d.department_name LIKE '%$search%'
    ORDER BY dl.gpa ASC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Deans List Dashboard</title>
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
    h1 { 
        color: #ff4d4d; 
        margin: 0; 
    }

    .stats {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin: 20px;
    }
    .card {
        background: #600000;
        padding: 20px;
        border-radius: 12px;
        width: 200px;
        text-align: center;
        box-shadow: 0 0 10px rgba(255, 0, 0, 0.4);
    }
    .card h2 { 
        margin: 10px 0; 
        color: #ffffffff; 
    }

    .search-bar {
        text-align: center;
        margin: 20px;
    }
    input[type="text"] {
        padding: 10px;
        width: 300px;
        border-radius: 6px;
        border: none;
        outline: none;
        background: #330000;
        color: #fff;
    }

    table {
        width: 90%;
        margin: 20px auto;
        border-collapse: collapse;
        background: #4d0000;
        border-radius: 10px;
        overflow: hidden;
    }
    th, td {
        padding: 12px;
        border-bottom: 1px solid #660000;
        text-align: center;
    }
    th {
        background: #800000;
        color: #fff;
    }
    tr:hover { background: #5c0000; }
</style>
</head>
<body>

<header>
    <h1>🏅 Dean’s List Dashboard</h1>
</header>

<div class="stats">
    <div class="card">
        <h2><?php echo $total_students; ?></h2>
        <p>Total Students</p>
    </div>
    <div class="card">
        <h2><?php echo $total_departments; ?></h2>
        <p>Departments</p>
    </div>
    <div class="card">
        <h2><?php echo $total_deans; ?></h2>
        <p>Dean’s Listers</p>
    </div>
</div>

<div class="search-bar">
    <form method="get">
        <input type="text" name="search" placeholder="Search by student or department..." value="<?php echo htmlspecialchars($search); ?>">
    </form>
</div>

<table>
    <tr>
        <th>Student Name</th>
        <th>Year</th>
        <th>Section</th>
        <th>Department</th>
        <th>Semester</th>
        <th>School Year</th>
        <th>GPA</th>
        <th>Remarks</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['year_level']); ?></td>
                <td><?php echo htmlspecialchars($row['section']); ?></td>
                <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                <td><?php echo htmlspecialchars($row['semester']); ?></td>
                <td><?php echo htmlspecialchars($row['school_year']); ?></td>
                <td><?php echo htmlspecialchars($row['gpa']); ?></td>
                <td><?php echo htmlspecialchars($row['remarks']); ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="8">No records found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
