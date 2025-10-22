<?php
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Deans List System</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: radial-gradient(circle at top left, #000000ff, #2f0a0aff); /* 🔵 dark blue gradient */
        color: #fff;
        text-align: center;
        margin: 0;
        padding: 0;
    }

    header {
        padding: 30px 0;
        background: #2f0a0aff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.4);
    }

    h1 {
        color: #ffffffff;
        margin-bottom: 10px;
        font-size: 2.5em;
    }

    p {
        color: #b2b2b2ff;
        font-size: 1.1em;
    }

    .container {
        margin-top: 50px;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .card {
        background: #1e1e1e;
        width: 250px;
        height: 150px;
        border-radius: 15px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        box-shadow: 0 0 10px rgba(0,0,0,0.4);
        transition: transform 0.3s, background 0.3s;
        text-decoration: none;
        color: #fff;
    }

    .card:hover {
        transform: translateY(-5px);
        background: #ffffffff;
        color: #000000ff;
    }

    footer {
        position: fixed;
        bottom: 0;
        width: 100%;
        background: #2f0a0aff;
        padding: 10px;
        font-size: 0.9em;
        color: #aaa;
    }
</style>
</head>
<body>

<header>
    <h1>🏅 Dean’s List Management System</h1>
    <p>Welcome! Manage your Dean’s Listers, Students, and Departments easily.</p>
</header>

<div class="container">
    <a href="dashboard.php" class="card">
        <h2>📊 Dean’s List Dashboard</h2>
        <p>View top students by GPA</p>
    </a>

    <a href="students.php" class="card">
        <h2>👩‍🎓 Students</h2>
        <p>Manage student records</p>
    </a>

    <a href="departments.php" class="card">
        <h2>🏫 Departments</h2>
        <p>View and manage departments</p>
    </a>

    <a href="deans_list.php" class="card">
        <h2>⭐ Dean’s List</h2>
        <p>Add or update listers</p>
    </a>
</div>

<footer>
    &copy; <?php echo date("Y"); ?> Dean’s List System | Created by Joshua Funelas
</footer>

</body>
</html>
