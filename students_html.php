<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>

<?php include 'buttonClick.php'; ?>

<?php if (isset($error)) { ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($edit_data != null) { ?>
    <h2>Edit Student</h2>
    <form method="post" action="students.php">
        <input type="hidden" name="action" value="update">
        Student Number: <input type="number" name="student_number" 
                        value="<?php echo $edit_data['student_number']; ?>" readonly><br>
        First Name: <input type="text" name="first_name" 
                     value="<?php echo $edit_data['first_name']; ?>" required><br>
        Middle Name: <input type="text" name="middle_name" 
                     value="<?php echo $edit_data['middle_name']; ?>"><br>
        Last Name: <input type="text" name="last_name" 
                    value="<?php echo $edit_data['last_name']; ?>" required><br>
        Gender: 
        <?php 
        $male_checked = ($edit_data['gender'] == 'Male') ? "checked" : "";
        $female_checked = ($edit_data['gender'] == 'Female') ? "checked" : "";
        ?>
        <input type="radio" name="gender" value="Male" <?php echo $male_checked; ?> required> Male
        <input type="radio" name="gender" value="Female" <?php echo $female_checked; ?> required> Female<br>
        Birthday: <input type="date" name="birthday" 
                  value="<?php echo $edit_data['birthday']; ?>" required><br>
        Details: <textarea name="details"><?php echo $edit_data['details']; ?></textarea><br>
        Program: 
        <select name="program_code" required>
            <option value="">-- Select Program --</option>
            <?php foreach ($programs as $program) { 
                $selected = ($program['program_code'] == $edit_data['program_code']) ? "selected" : "";
            ?>
                <option value="<?php echo $program['program_code']; ?>" <?php echo $selected; ?>>
                    <?php echo $program['program_name']; ?>
                </option>
            <?php } ?>
        </select><br>
        <input type="submit" value="Update">
        <a href="students.php">Cancel</a>
    </form>
    
<?php } elseif (isset($_GET['add'])) { ?>
    <h2>Add Student</h2>
    <form method="post" action="students.php">
        <input type="hidden" name="action" value="create">
        Student Number: <input type="number" name="student_number" required><br>
        First Name: <input type="text" name="first_name" required><br>
        Middle Name: <input type="text" name="middle_name"><br>
        Last Name: <input type="text" name="last_name" required><br>
        Gender: 
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female" required> Female<br>
        Birthday: <input type="date" name="birthday" required><br>
        Details: <textarea name="details"></textarea><br>
        Program: 
        <select name="program_code" required>
            <option value="">-- Select Program --</option>
            <?php foreach ($programs as $program) { ?>
                <option value="<?php echo $program['program_code']; ?>">
                    <?php echo $program['program_name']; ?>
                </option>
            <?php } ?>
        </select><br>
        <input type="submit" value="Save">
        <a href="students.php">Cancel</a>
    </form>
    
<?php } else { ?>
    <h2>Students</h2>
    <a href="students.php?add">+ Add Student</a>
    <br><br>
    
    <table border="1" cellpadding="5">
        <tr>
            <th>Student #</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Birthday</th>
            <th>Program</th>
            <th>Actions</th>
        </tr>
        
        <?php foreach ($students as $row) { 
            $full_name = $row['last_name'] . ', ' . $row['first_name'];
            if (!empty($row['middle_name'])) {
                $full_name .= ' ' . $row['middle_name'];
            }
            $program = ($row['program_name'] == null) ? "No Program" : $row['program_name'];
        ?>
        <tr>
            <td><?php echo $row['student_number']; ?></td>
            <td><?php echo $full_name; ?></td>
            <td><?php echo $row['gender']; ?></td>
            <td><?php echo $row['birthday']; ?></td>
            <td><?php echo $program; ?></td>
            <td>
                <a href="students.php?edit=<?php echo $row['student_number']; ?>">Edit</a> |
                <a href="students.php?delete=<?php echo $row['student_number']; ?>" 
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        
        <?php if (count($students) == 0) { ?>
        <tr>
            <td colspan="6">No students found</td>
        </tr>
        <?php } ?>
        
    </table>
<?php } ?>

</body>
</html>