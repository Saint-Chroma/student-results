<?php
require 'auth.php';

$results = json_decode(file_get_contents('data/results.json'), true);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Dashboard - Student Result System</title>
    <link rel="stylesheet" type="text/css" href="assets/style.css" />
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Student Result System</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <h3>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>

    <a href="add_result.php" class="add-btn">+ Add New Result</a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Course</th>
                <th>Marks</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($results)): ?>
                <tr>
                    <td colspan="5">No results found. Add some!</td>
                </tr>
            <?php else: ?>
                <?php foreach ($results as $index => $result): ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td><?php echo htmlspecialchars($result['name']); ?></td>
                    <td><?php echo htmlspecialchars($result['course']); ?></td>
                    <td><?php echo htmlspecialchars($result['marks']); ?></td>
                    <td><?php echo htmlspecialchars($result['grade']); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script type="text/javascript" src="assets/script.js"></script>
</body>
</html>