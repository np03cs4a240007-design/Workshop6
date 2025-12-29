<?php
include 'db.php';

$stmt = $conn->prepare("SELECT * FROM students");
$stmt->execute();
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <style>
        table { border-collapse: collapse; width: 70%; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
    </style>
    <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Add Student</h2>
<form action="add.php" method="post">
    Name: <input type="text" name="name" required>
    Email: <input type="email" name="email" required>
    Course: <input type="text" name="course" required>
    <button type="submit">Add</button>
</form>

<h2>Student List</h2>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

<?php foreach ($students as $student): ?>
<tr>
    <td><?= $student['id'] ?></td>
    <td><?= $student['name'] ?></td>
    <td><?= $student['email'] ?></td>
    <td><?= $student['course'] ?></td>
    <td>
        <a href="edit.php?id=<?= $student['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $student['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</body>
</html>
