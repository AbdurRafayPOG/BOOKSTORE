<?php
/*
 * Created by Abdur Rafay Imran
 * GitHub: https://github.com/AbdurRafayPOG
 */
?>
<?php
session_start();

if (isset($_POST['username']) && isset($_POST['pwd'])) {
    $username = trim($_POST['username']);
    $pwd = trim($_POST['pwd']);

    include "includes/connectDB.php";

    // First, check if the username exists
    $sqlUser = "SELECT * FROM Users WHERE UserName = :username";
    $stmtUser = $pdo->prepare($sqlUser);
    $stmtUser->execute([':username' => $username]);

    // If username not found
    if ($stmtUser->rowCount() === 0) {
        header("Location: login.php?errcode=1"); // Invalid username
        exit();
    }

    // Username found → check password
    $sql = "SELECT u.*, c.CustomerName 
            FROM Users u 
            LEFT JOIN Customer c ON u.UserID = c.UserID 
            WHERE u.UserName = :username AND u.Password = :pwd";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':username' => $username,
        ':pwd' => $pwd
    ]);

    if ($stmt->rowCount() === 0) {
        // Password incorrect
        header("Location: login.php?errcode=2"); // Invalid password
        exit();
    }

    // Both username and password valid → login successful
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $_SESSION['id'] = $row['UserID'];
    $_SESSION['name'] = $row['CustomerName']; 
    $_SESSION['username'] = $row['UserName']; 

    header("Location: index.php");
    exit();

} else {
    header("Location: login.php");
    exit();
}
?>