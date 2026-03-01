<?php
include 'conn.php';

if (isset($_GET['delete'])) {
    $college_code = $_GET['delete'];
    $sql = "DELETE FROM college WHERE college_code='$college_code'";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: colleges.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $college_code = $_POST['college_code'];
    $college_name = $_POST['college_name'];
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $sql = "INSERT INTO college (college_code, college_name) 
                VALUES ('$college_code', '$college_name')";
    } else {
        $sql = "UPDATE college SET college_name='$college_name' 
                WHERE college_code='$college_code'";
    }
    
    if ($conn->query($sql) === TRUE) {
        header("Location: colleges.php");
        exit;
    } else {
        $error = "Error: " . $conn->error;
    }
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_code = $_GET['edit'];
    $result = $conn->query("SELECT * FROM college WHERE college_code='$edit_code'");
    
    if ($result->num_rows > 0) {
        $edit_data = $result->fetch_assoc();
    }
}

$result = $conn->query("SELECT * FROM college ORDER BY college_code");
$colleges = [];
while ($row = $result->fetch_assoc()) {
    $colleges[] = $row;
}

include 'colleges_html.php';
?>