<?php

$host = 'localhost';
$dbname = 'postgres';  
$user = 'postgres';    
$pass = 'kubem';       

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM credentials WHERE username = :username");
        $stmt->execute([':username' => $username]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && isset($row['password'])) {
            if (password_verify($password, $row['password'])) {
                header("Location: question3.html");
                exit();
            } else {
                echo "<h3 style='color:red;'>Incorrect password.</h3>";
            }
        } else {
            echo "<h3 style='color:red;'>Username not found.</h3>";
        }
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
