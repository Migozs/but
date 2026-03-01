<?php
include 'conn.php';

if (isset($_GET['delete'])) {
    $program_code = $_GET['delete'];
    $sql = "DELETE FROM program WHERE program_code='$program_code'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: programs.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $program_code = $_POST['program_code'];
    $program_name = $_POST['program_name'];
    $college_code = $_POST['college_code'];
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $sql = "INSERT INTO program (program_code, program_name, college_code) 
                VALUES ('$program_code', '$program_name', '$college_code')";
    } else {
        $sql = "UPDATE program SET program_name='$program_name', 
                college_code='$college_code' WHERE program_code='$program_code'";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: programs.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_code = $_GET['edit'];
    $result = $conn->query("SELECT * FROM program WHERE program_code='$edit_code'");
    
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

$colleges_result = $conn->query("SELECT * FROM college ORDER BY college_code");
$colleges = [];
while ($college = $colleges_result->fetch_assoc()) {
    $colleges[] = $college;
}

$sql = "SELECT p.*, c.college_name 
        FROM program p 
        LEFT JOIN college c ON p.college_code = c.college_code 
        ORDER BY p.program_code";
$result = $conn->query($sql);
$programs = [];
while ($row = $result->fetch_assoc()) {
    $programs[] = $row;
}

include 'programs_html.php';
?>