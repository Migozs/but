<!DOCTYPE html>
<html>
<head>
    <title>Grades</title>
</head>
<body>

<?php include 'buttonClick.php'; ?>

<?php if (isset($error)) { ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($edit_data != null || isset($_GET['add'])) { ?>
    
    <?php
    if ($edit_data != null) {
        $title = "Edit Grade";
        $action_value = "update";
        $grade_id = $edit_data['grade_id'];
        $semester_value = $edit_data['semester'];
        $school_year_value = $edit_data['school_year'];
        $grade_value = $edit_data['grade'];
        $student_value = $edit_data['student_number'];
        $course_value = $edit_data['course_code'];
    } else {
        $title = "Add Grade";
        $action_value = "create";
        $grade_id = "";
        $semester_value = "";
        $school_year_value = "";
        $grade_value = "";
        $student_value = "";
        $course_value = "";
    }
    ?>
    
    <h2><?php echo $title; ?></h2>
    <form method="post" action="grades.php">
        <input type="hidden" name="action" value="<?php echo $action_value; ?>">
        
        <?php if ($edit_data != null) { ?>
            <input type="hidden" name="grade_id" value="<?php echo $grade_id; ?>">
        <?php } ?>
        
        Student: 
        <select name="student_number" required>
            <option value="">-- Select Student --</option>
            <?php foreach ($students as $student) { 
                $selected = ($student['student_number'] == $student_value) ? "selected" : "";
                $full_name = $student['last_name'] . ', ' . $student['first_name'];
            ?>
                <option value="<?php echo $student['student_number']; ?>" <?php echo $selected; ?>>
                    <?php echo $full_name; ?>
                </option>
            <?php } ?>
        </select><br>
        
        Course: 
        <select name="course_code" required>
            <option value="">-- Select Course --</option>
            <?php foreach ($courses as $course) { 
                $selected = ($course['course_code'] == $course_value) ? "selected" : "";
            ?>
                <option value="<?php echo $course['course_code']; ?>" <?php echo $selected; ?>>
                    <?php echo $course['course_title']; ?>
                </option>
            <?php } ?>
        </select><br>
        
        Grade: <input type="number" step="0.01" min="1.0" max="5.0" 
               name="grade" value="<?php echo $grade_value; ?>" required>
        <small>(1.0 - 5.0)</small><br>
        
        Semester: 
        <select name="semester" required>
            <option value="">-- Select Semester --</option>
            <?php 
            $semesters = ['1st Semester', '2nd Semester', 'Summer'];
            foreach ($semesters as $sem) { 
                $selected = ($sem == $semester_value) ? "selected" : "";
            ?>
                <option value="<?php echo $sem; ?>" <?php echo $selected; ?>><?php echo $sem; ?></option>
            <?php } ?>
        </select><br>
        
        School Year: <input type="text" name="school_year" 
                     value="<?php echo $school_year_value; ?>" 
                     placeholder="e.g., 2023-2024" required><br>
        
        <input type="submit" value="Save">
        <a href="grades.php">Cancel</a>
    </form>
    
<?php } else { ?>
    <h2>Grades</h2>
    <a href="grades.php?add">+ Add Grade</a>
    <br><br>
    
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Course</th>
            <th>Grade</th>
            <th>Semester</th>
            <th>School Year</th>
            <th>Actions</th>
        </tr>
        
        <?php foreach ($grades as $row) { 
            $student_name = ($row['first_name'] != null) ? 
                $row['last_name'] . ', ' . $row['first_name'] : "Unknown Student";
            
            $course_display = ($row['course_title'] != null) ? 
                $row['course_title'] . " (" . $row['course_code'] . ")" : $row['course_code'];
        ?>
        <tr>
            <td><?php echo $row['grade_id']; ?></td>
            <td><?php echo $student_name . " (" . $row['student_number'] . ")"; ?></td>
            <td><?php echo $course_display; ?></td>
            <td><?php echo $row['grade']; ?></td>
            <td><?php echo $row['semester']; ?></td>
            <td><?php echo $row['school_year']; ?></td>
            <td>
                <a href="grades.php?edit=<?php echo $row['grade_id']; ?>">Edit</a> |
                <a href="grades.php?delete=<?php echo $row['grade_id']; ?>" 
                   onclick="return confirm('Delete this grade?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        
        <?php if (count($grades) == 0) { ?>
        <tr>
            <td colspan="7">No grades found</td>
        </tr>
        <?php } ?>
        
    </table>
<?php } ?>

</body>
</html>