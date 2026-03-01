<?php
include 'conn.php';

if (isset($_GET['delete'])) {
    $course_code = $_GET['delete'];
    $sql = "DELETE FROM course WHERE course_code='$course_code'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: courses.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_code = $_POST['course_code'];
    $course_title = $_POST['course_title'];
    $units = $_POST['units'];
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $sql = "INSERT INTO course (course_code, course_title, units) 
                VALUES ('$course_code', '$course_title', $units)";
    } else {
        $sql = "UPDATE course SET course_title='$course_title', units=$units 
                WHERE course_code='$course_code'";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: courses.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_code = $_GET['edit'];
    $result = $conn->query("SELECT * FROM course WHERE course_code='$edit_code'");
    
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

$result = $conn->query("SELECT * FROM course ORDER BY course_code");
$courses = [];
while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}

include 'courses_html.php';
?>