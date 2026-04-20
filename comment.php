<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<h2>Comment Page</h2>

<form method="POST">
    <input name="content" placeholder="Write comment" required>
    <button type="submit">Send</button>
</form>

<hr>

<?php
if(isset($_POST['content'])){
    $c = $_POST['content'];
    $c = addslashes($c);

    $insert = $conn->query("INSERT INTO comments(content) VALUES('$c')");
    if(!$insert){
        die("INSERT ERROR: " . $conn->error);
    }
}

$result = $conn->query("SELECT * FROM comments");

if(!$result){
    die("SELECT ERROR: " . $conn->error);
}

while($row = $result->fetch_assoc()){
    echo "<p>".$row['content']."</p>"; // ❌ XSS
}
?>
