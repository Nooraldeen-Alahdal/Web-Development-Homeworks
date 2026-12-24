<?php
include "db.php";


if ($_SERVER["REQUEST_METHOD"] == "POST")
     {
        $std_name = $_POST["std_name"];
        $age      = $_POST["age"];
        $sex      = $_POST["sex"];

         if (!is_dir("uploads")) 
            {
                  mkdir("uploads", 0777, true);
            }

   
         $photo_name = time() . "_" . basename($_FILES["photo"]["name"]);
         $photo_tmp  = $_FILES["photo"]["tmp_name"];
         $path       = "uploads/" . $photo_name;
         move_uploaded_file($photo_tmp, $path);

   
        $sql = "INSERT INTO student (std_name, age, sex, photo) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$std_name, $age, $sex, $path]);


        header("Location: index.php");
        exit;
}


$stmt = $pdo->query("SELECT * FROM student ORDER BY std_id ASC");
$students = $stmt->fetchAll();
$count = count($students);
?>
