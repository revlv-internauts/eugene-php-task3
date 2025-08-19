<?php
try {
    $pdo = new PDO('sqlite:students.db');
    //$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE TABLE IF NOT EXISTS studentss (id INTEGER PRIMARY KEY AUTOINCREMENT, first_name TEXT NOT NULL, last_name TEXT NOT NULL, middle_name TEXT NOT NULL, age INTEGER NOT NULL, created_at integer default (unix_epoch()))");
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $middleName = $_POST['middle_name'];
    $age = $_POST['age'];

    if (empty($firstName) || empty($lastName)) {
        header("Location: index.view.php?error=empty_fields");
        exit();
    }

    try {
        $push = $pdo->prepare("INSERT INTO studentss (first_name, last_name, middle_name, age) VALUES (?, ?, ?, ?)");
        $push->execute([$firstName, $lastName, $middleName, $age]);
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

$getInfo = $pdo->prepare('SELECT * FROM studentss');

$getInfo->execute();

$detailDatas = $getInfo->fetchAll(PDO::FETCH_OBJ);


require "index.view.php";