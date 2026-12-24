<?php include "process.php"; ?>
<!DOCTYPE html>
<html lang="ar" dir="ltr">
<head>
    <meta charset="UTF-8">
    <title> Add and Show Students </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    
    <div class="form-box">
        <h3>Add Student</h3>
        <form method="POST" action="process.php" enctype="multipart/form-data">
            <label>Name:</label>
            <input type="text" name="std_name" placeholder="Enter Name" required>

            <label>Age:</label>
            <input type="number" name="age" min="1" max="120" placeholder="Enter Age" required>

            <label>Sex:</label>
            <select name="sex">
                <option value="male">male</option>
                <option value="female">female</option>
            </select>

            <label>Photo:</label>
            <input type="file" name="photo" accept="image/*" required>

            <button type="submit">Send</button>
        </form>
    </div>

    
    <div class="cards-grid">
        <?php foreach($students as $student) { ?>
            <div class="card">
                <img src="      <?=  htmlspecialchars($student["photo"]); ?>" alt="Photo">
                <p><b>Name:</b> <?=  htmlspecialchars($student["std_name"]); ?></p>
                <p><b>Age:</b>  <?=  htmlspecialchars($student["age"]); ?></p>
                <p><b>Sex:</b>  <?=  htmlspecialchars($student["sex"]); ?></p>
            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>
