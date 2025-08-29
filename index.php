<?php

$host = "localhost";
$dbname = "bd_usuarios";
$username = "root";
$password = "";

try{
    $conexion = new PDO("mysql:host=$host;dbname=$dbname",$username,$password);
   
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        $nombre = $_POST["nombre"];
        $email = $_POST["email"];

        $sql = "insert into usuarios values(null, :nombre, :email)";

        $statement = $conexion->prepare($sql);
        $statement->execute(["nombre"=>$nombre, "email"=>$email]);
    }
    $statement = $conexion->query("select * from usuarios");
    $usuarios = $statement->fetchAll();

}catch(PDOException $error){
    echo "Error: ".$error->getMessage();
}

try{
  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);  

  if(isset($_GET["eliminar"])){
    $id = $_GET["eliminar"];

    $sql = "DELETE FROM usuarios WHERE id = :id";
    $statement = $conexion -> prepare($sql);
    $statement->execute(["id" => $id]);

    header("Location: index.php");    
  }

    $statement = $conexion->query("select * from usuarios");
    $usuarios = $statement->fetchAll();

}catch(PDOException $error){
    echo "Error: " . $error->getMessage();
    exit;
}

require "index.view.php";
?>