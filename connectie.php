<?php



class DB{

public $pdo;

public function getPDO() {
    return $this->pdo;
}

public function __construct($db = "svdiemen", $user="root", $pwd="", $host="localhost"){

    try{
        $this->pdo = new PDO("mysql:host=$host;dbname=$db;", $user, $pwd);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(PDOException $e){
            echo "Error: " . $e->getMessage() . "<br>";
        }

}

public function Registreren($username,$email,$password){
    $pdo = $this->pdo;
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

}

?>