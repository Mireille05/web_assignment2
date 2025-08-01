<?php

$host = 'localhost';
$dbname = 'postgres';
$user = 'postgres';
$pass = 'kubem';

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['submit'])) {
        $fname = $_POST['firstname'];
        $lname = $_POST['lastname'];
        $address = $_POST['address'];
        $telephone = $_POST['telephone'];
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
        
        $sql = "INSERT INTO credentials (FirstName, LastName, Address, Telephone, UserName, Password) 
                VALUES (:fname, :lname, :address, :telephone, :username, :password)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':fname'     => $fname,
            ':lname'     => $lname,
            ':address'   => $address,
            ':telephone' => $telephone,
            ':username'  => $username,
            ':password'  => $password
        ]);

        echo "<h3>Account created successfully!</h3>";
        echo "<a href='question4.html'>Click here to login</a>";
    }

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
}
?>
