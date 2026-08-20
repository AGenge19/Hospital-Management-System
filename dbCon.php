<?php
try {
    $pdo = new PDO(dsn: "mysql:host=localhost;port=3306;dbname=hospital_db",
    username: "root", password: "mysql"); //this is what we call a connection string 
    echo "The database is Online!" . "<br>";
} catch (PDOException $e) {
    echo "Connection Failed: " . $e->getMessage();
}

?>