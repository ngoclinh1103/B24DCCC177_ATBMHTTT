
<?php
require_once __DIR__ . '/db.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="comment.php">Go to Comment</a> |
<a href="logout.php">Logout</a>