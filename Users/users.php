<?php

require "../connectie.php";

$db = new DB();
$pdo = $db->getPDO();

if($_SERVER["REQUEST_METHOD"] == "POST"){
$username = $_POST["Username"];
$email = $_POST["email"];
$password = $_POST["pass"];
$hashpassword = password_hash($password, PASSWORD_DEFAULT);

 $sql = "INSERT INTO users (Naam, Email, Password) VALUES (:Naam, :Email, :HashPassword)";
 $stmt = $pdo->prepare($sql);

 try{
$stmt->execute([
'Naam' => $username,
'Email' => $email,
'HashPassword' => $hashpassword
]);
}catch(PDOException $e){
    echo "Your Data could not be added to the database $e";
}


}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
</head>
<body>
   
<form method="post">

<input type="text" name="Username" id="Username" required>
<input type="email" name="email" id="email" required>
<input type="password" name="pass" id="pass" required>
<input type="submit" value="Registreer" id="Knop">
</form>
    
</body>
</html>