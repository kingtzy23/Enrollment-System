<?php
session_start();
if($_SESSION['role'] != 'faculty'){ header("Location: ../index.php"); exit; }
include("../config.php");

$id = $_GET['id'];
$enrollment = $conn->query("SELECT e.id, u.full_name, s.subject_name FROM enrollments e JOIN users u ON e.student_id = u.id JOIN subjects s ON e.subject_id = s.id WHERE e.id=$id")->fetch_assoc();

if(isset($_POST['submit'])){
    $grade = $_POST['grade'];
    $conn->query("UPDATE enrollments SET grade='$grade', status='completed' WHERE id=$id");
    header("Location: view_enrollments.php");
}
?>
<h2>Submit Grade</h2>
Student: <?= $enrollment['full_name'] ?><br>
Subject: <?= $enrollment['subject_name'] ?><br>
<form method="POST">
Grade: <input type="text" name="grade" required><br>
<button type="submit" name="submit">Submit</button>
</form>
