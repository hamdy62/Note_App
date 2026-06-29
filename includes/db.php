<!-- first set the database -->
 <!--
    CREATE DATABASE NoteApp;
    USE NoteApp;
        CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        CREATE TABLE notes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(user_id) REFERENCES users(id)
            ON DELETE CASCADE
        );
-->

<?php

// data source name
$dsn = 'mysql:host=localhost;dbname=NoteApp';
$user = 'root'; // the user to connect
$pass = '';  // put your password

// connection
try{
    // start a new connection with PDO
    $db = new PDO($dsn, $user, $pass);
    // set attribute
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    // error message if failed to connect to database
    die('Connection Failed: '. $e->getMessage());
}

?>