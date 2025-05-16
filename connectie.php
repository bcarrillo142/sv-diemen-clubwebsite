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

public function aanmelden($username,$email,$password){

}

}

?>