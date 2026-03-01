<?php
include 'conn.php';

if (isset($_GET['delete'])) {
    $grade_id = $_GET['delete'];
    $sql = "DELETE FROM grade WHERE grade_id=$grade_id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: grades.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $semester = $_POST['semester'];
    $school_year = $_POST['school_year'];
    $grade = $_POST['grade'];
    $student_number = $_POST['student_number'];
    $course_code = $_POST['course_code'];
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $sql = "INSERT INTO grade (semester, school_year, grade, student_number, course_code) 
                VALUES ('$semester', '$school_year', $grade, $student_number, '$course_code')";
    } else {
        $grade_id = $_POST['grade_id'];
        $sql = "UPDATE grade SET 
                semester='$semester', 
                school_year='$school_year', 
                grade=$grade, 
                student_number=$student_number, 
                course_code='$course_code' 
                WHERE grade_id=$grade_id";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: grades.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM grade WHERE grade_id=$edit_id");
    
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

$students_result = $conn->query("SELECT student_number, first_name, last_name FROM student ORDER BY last_name");
$students = [];
while ($student = $students_result->fetch_assoc()) {
    $students[] = $student;
}

$courses_result = $conn->query("SELECT course_code, course_title FROM course ORDER BY course_code");
$courses = [];
while ($course = $courses_result->fetch_assoc()) {
    $courses[] = $course;
}

$sql = "SELECT g.*, 
        s.first_name, s.last_name, 
        c.course_title 
        FROM grade g 
        LEFT JOIN student s ON g.student_number = s.student_number 
        LEFT JOIN course c ON g.course_code = c.course_code 
        ORDER BY g.grade_id DESC";
$result = $conn->query($sql);
$grades = [];
while ($row = $result->fetch_assoc()) {
    $grades[] = $row;
}

include 'grades_html.php';
?>