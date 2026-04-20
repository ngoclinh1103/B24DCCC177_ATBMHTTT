<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';

// Nếu đã login thì vào dashboard luôn
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit();
}
?>

<h2>Login</h2>

<form method="POST">
    <input name="username" placeholder="Username" required>
    <input name="password" type="password" placeholder="Password" required>
    <button type="submit">Login</button>
</form>

<?php
if(isset($_POST['username'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$u' AND password='$p'";
    $result = $conn->query($sql);

    if($result && $result->num_rows > 0){
        $_SESSION['user'] = $u;

        header("Location: dashboard.php");
        exit();
    } else {
        echo "<p style='color:red;'>Login failed</p>";
    }
}
?>