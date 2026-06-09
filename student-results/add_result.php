<?php
require 'auth.php';

$error = "";
$success = "";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Invalid request.";
    } else {

        $name   = htmlspecialchars(trim($_POST['name']));
        $course = htmlspecialchars(trim($_POST['course']));
        $marks  = trim($_POST['marks']);

        if (empty($name) || empty($course) || empty($marks)) {
            $error = "All fields are required.";
        } elseif (!is_numeric($marks) || $marks < 0 || $marks > 100) {
            $error = "Marks must be a number between 0 and 100.";
        } else {

            if ($marks >= 70) {
                $grade = "A";
            } elseif ($marks >= 60) {
                $grade = "B";
            } elseif ($marks >= 50) {
                $grade = "C";
            } elseif ($marks >= 40) {
                $grade = "D";
            } else {
                $grade = "F";
            }

            $results = json_decode(file_get_contents('data/results.json'), true);

            $results[] = [
                "name"   => $name,
                "course" => $course,
                "marks"  => $marks,
                "grade"  => $grade
            ];

            file_put_contents('data/results.json', json_encode($results, JSON_PRETTY_PRINT));

            $success = "Result added successfully!";
        }
    }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Add Result - Student Result System</title>
    <link rel="stylesheet" type="text/css" href="assets/style.css" />
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Add New Result</h2>
        <a href="dashboard.php" class="logout-btn">Back</a>
    </div>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <form method="post" action="add_result.php" id="addForm">
        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>" />

        <label>Student Name</label>
        <input type="text" name="name" id="name" placeholder="Enter student name" />

        <label>Course</label>
        <input type="text" name="course" id="course" placeholder="Enter course name" />

        <label>Marks (0 - 100)</label>
        <input type="number" name="marks" id="marks" placeholder="Enter marks" />

        <button type="submit" onclick="return validateForm()">Add Result</button>
    </form>
</div>

<script type="text/javascript" src="assets/script.js"></script>
</body>
</html>