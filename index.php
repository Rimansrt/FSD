<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form</title>
</head>
<body>

    <form method="post">
        <label>Name</label>
        <input type="text" name="stname"><br><br>
        <label>Age</label>
        <input type="number" name="stage"><br><br>
        <input type="submit" name="submit">
    </form>

<?php

  // $students = ['ankit','ankita','ankitey'];

  // foreach ($students as $student) {
  //     echo $student;
  // }

   // $students = [
   //  "name" => "Riman",
   //  "age" => 19,
   //  "level" => "Goated"
   // ];

// echo $students["age"];
   // foreach ($students as $key => $value) {
   //     echo $key . $value;
   // }
    
//     if(isset($_POST['submit'])){
//      $Name = htmlspecialchars($_POST['stname']);
//      $Age = htmlspecialchars($_POST['stage']);
//     echo "Name is :". $Name;
//     echo "Age is :".$Age;
//     }
// else{
//     echo "Put name and age";
// }

?>

</body>
</html>