<!DOCTYPE html>
<html>
<head>
    <title>Courses</title>
</head>
<body>

<?php include 'buttonClick.php'; ?>

<?php if (isset($error)) { ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($edit_data != null) { ?>
    <h2>Edit Course</h2>
    <form method="post" action="courses.php">
        <input type="hidden" name="action" value="update">
        Course Code: <input type="text" name="course_code" 
                     value="<?php echo $edit_data['course_code']; ?>" readonly><br>
        Course Title: <input type="text" name="course_title" 
                      value="<?php echo $edit_data['course_title']; ?>" required><br>
        Units: <input type="number" name="units" 
               value="<?php echo $edit_data['units']; ?>" required><br>
        <input type="submit" value="Update">
        <a href="courses.php">Cancel</a>
    </form>
    
<?php } elseif (isset($_GET['add'])) { ?>
    <h2>Add Course</h2>
    <form method="post" action="courses.php">
        <input type="hidden" name="action" value="create">
        Course Code: <input type="text" name="course_code" required><br>
        Course Title: <input type="text" name="course_title" required><br>
        Units: <input type="number" name="units" required><br>
        <input type="submit" value="Save">
        <a href="courses.php">Cancel</a>
    </form>
    
<?php } else { ?>
    <h2>Courses</h2>
    <a href="courses.php?add">+ Add Course</a>
    <br><br>
    
    <table border="1" cellpadding="5">
        <tr>
            <th>Code</th>
            <th>Title</th>
            <th>Units</th>
            <th>Actions</th>
        </tr>
        
        <?php foreach ($courses as $row) { ?>
        <tr>
            <td><?php echo $row['course_code']; ?></td>
            <td><?php echo $row['course_title']; ?></td>
            <td><?php echo $row['units']; ?></td>
            <td>
                <a href="courses.php?edit=<?php echo $row['course_code']; ?>">Edit</a> |
                <a href="courses.php?delete=<?php echo $row['course_code']; ?>" 
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        
        <?php if (count($courses) == 0) { ?>
        <tr>
            <td colspan="4">No courses found</td>
        </tr>
        <?php } ?>
        
    </table>
<?php } ?>

</body>
</html>