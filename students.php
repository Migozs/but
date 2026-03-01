<?php
include 'conn.php';

if (isset($_GET['delete'])) {
    $student_number = $_GET['delete'];
    $sql = "DELETE FROM student WHERE student_number=$student_number";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: students.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_number = $_POST['student_number'];
    $first_name = $_POST['first_name'];
    $middle_name = $_POST['middle_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];
    $details = $_POST['details'];
    $program_code = $_POST['program_code'];
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $sql = "INSERT INTO student (student_number, first_name, middle_name, 
                last_name, gender, birthday, details, program_code) 
                VALUES ($student_number, '$first_name', '$middle_name', 
                '$last_name', '$gender', '$birthday', '$details', '$program_code')";
    } else {
        $sql = "UPDATE student SET 
                first_name='$first_name', 
                middle_name='$middle_name', 
                last_name='$last_name', 
                gender='$gender', 
                birthday='$birthday', 
                details='$details', 
                program_code='$program_code' 
                WHERE student_number=$student_number";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: students.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM student WHERE student_number=$edit_id");
    
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

$programs_result = $conn->query("SELECT * FROM program ORDER BY program_code");
$programs = [];
while ($program = $programs_result->fetch_assoc()) {
    $programs[] = $program;
}

$sql = "SELECT s.*, p.program_name 
        FROM student s 
        LEFT JOIN program p ON s.program_code = p.program_code 
        ORDER BY s.last_name";
$result = $conn->query($sql);
$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}

include 'students_html.php';
?>