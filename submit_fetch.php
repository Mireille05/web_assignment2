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
        $email = $_POST['email'];
        $tel = $_POST['telephone'];
        $uname = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        $sql = "INSERT INTO kubwayo (firstname, lastname, email, telephone, username, password) 
                VALUES (:fname, :lname, :email, :tel, :uname, :password)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':fname'    => $fname,
            ':lname'    => $lname,
            ':email'    => $email,
            ':tel'      => $tel,
            ':uname'    => $uname,
            ':password' => $password
        ]);

        echo "<h3>Registration successful!</h3>";
    }

    
    if (isset($_POST['fetch'])) {
        $sql = "SELECT firstname, lastname, email, telephone, username FROM kubwayo";
        $stmt = $pdo->query($sql);

        echo "<h2>Registered Users</h2>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>First</th><th>Last</th><th>Email</th><th>Phone</th><th>Username</th></tr>";

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
                    <td>" . htmlspecialchars($row['firstname']) . "</td>
                    <td>" . htmlspecialchars($row['lastname']) . "</td>
                    <td>" . htmlspecialchars($row['email']) . "</td>
                    <td>" . htmlspecialchars($row['telephone']) . "</td>
                    <td>" . htmlspecialchars($row['username']) . "</td>
                  </tr>";
        }

        echo "</table>";
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
