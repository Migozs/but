<!DOCTYPE html>
<html>
<head>
    <title>Programs</title>
</head>
<body>

<?php include 'buttonClick.php'; ?>

<?php if (isset($error)) { ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php } ?>

<?php if ($edit_data != null) { ?>
    <h2>Edit Program</h2>
    <form method="post" action="programs.php">
        <input type="hidden" name="action" value="update">
        Program Code: <input type="text" name="program_code" 
                     value="<?php echo $edit_data['program_code']; ?>" readonly><br>
        Program Name: <input type="text" name="program_name" 
                     value="<?php echo $edit_data['program_name']; ?>" required><br>
        College: 
        <select name="college_code" required>
            <?php foreach ($colleges as $college) { 
                $selected = ($college['college_code'] == $edit_data['college_code']) ? "selected" : "";
            ?>
                <option value="<?php echo $college['college_code']; ?>" <?php echo $selected; ?>>
                    <?php echo $college['college_name']; ?>
                </option>
            <?php } ?>
        </select><br>
        <input type="submit" value="Update">
        <a href="programs.php">Cancel</a>
    </form>
    
<?php } elseif (isset($_GET['add'])) { ?>
    <h2>Add Program</h2>
    <form method="post" action="programs.php">
        <input type="hidden" name="action" value="create">
        Program Code: <input type="text" name="program_code" required><br>
        Program Name: <input type="text" name="program_name" required><br>
        College: 
        <select name="college_code" required>
            <option value="">-- Select College --</option>
            <?php foreach ($colleges as $college) { ?>
                <option value="<?php echo $college['college_code']; ?>">
                    <?php echo $college['college_name']; ?>
                </option>
            <?php } ?>
        </select><br>
        <input type="submit" value="Save">
        <a href="programs.php">Cancel</a>
    </form>
    
<?php } else { ?>
    <h2>Programs</h2>
    <a href="programs.php?add">+ Add Program</a>
    <br><br>
    
    <table border="1" cellpadding="5">
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>College</th>
            <th>Actions</th>
        </tr>
        
        <?php foreach ($programs as $row) { 
            $college_name = ($row['college_name'] == null) ? "No College" : $row['college_name'];
        ?>
        <tr>
            <td><?php echo $row['program_code']; ?></td>
            <td><?php echo $row['program_name']; ?></td>
            <td><?php echo $college_name; ?></td>
            <td>
                <a href="programs.php?edit=<?php echo $row['program_code']; ?>">Edit</a> |
                <a href="programs.php?delete=<?php echo $row['program_code']; ?>" 
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
        
        <?php if (count($programs) == 0) { ?>
        <tr>
            <td colspan="4">No programs found</td>
        </tr>
        <?php } ?>
        
    </table>
<?php } ?>

</body>
</html>