<!DOCTYPE html>
<html>
<head>
    <title>Colleges</title>
</head>
<body>

<?php include 'buttonClick.php'; ?>

<?php if (isset($error)) { ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($edit_data != null) { ?>
    <h2>Edit College</h2>
    <form method="post" action="colleges.php">
        <input type="hidden" name="action" value="update">
        College Code: <input type="text" name="college_code" 
                     value="<?php echo $edit_data['college_code']; ?>" readonly><br>
        College Name: <input type="text" name="college_name" 
                     value="<?php echo $edit_data['college_name']; ?>" required><br>
        <input type="submit" value="Update">
        <a href="colleges.php">Cancel</a>
    </form>
    
<?php } elseif (isset($_GET['add'])) { ?>
    <h2>Add College</h2>
    <form method="post" action="colleges.php">
        <input type="hidden" name="action" value="create">
        College Code: <input type="text" name="college_code" required><br>
        College Name: <input type="text" name="college_name" required><br>
        <input type="submit" value="Save">
        <a href="colleges.php">Cancel</a>
    </form>
    
<?php } else { ?>
    <h2>Colleges</h2>
    <a href="colleges.php?add">+ Add College</a>
    <br><br>
    
    <table border="1" cellpadding="5">
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        
        <?php foreach ($colleges as $row) { ?>
        <tr>
            <td><?php echo $row['college_code']; ?></td>
            <td><?php echo $row['college_name']; ?></td>
            <td>
                <a href="colleges.php?edit=<?php echo $row['college_code']; ?>">Edit</a> |
                <a href="colleges.php?delete=<?php echo $row['college_code']; ?>" 
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        
        <?php if (count($colleges) == 0) { ?>
        <tr>
            <td colspan="3">No colleges found</td>
        </tr>
        <?php } ?>
        
    </table>
<?php } ?>

</body>
</html>