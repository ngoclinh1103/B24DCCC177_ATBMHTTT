<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<h2>Search Page</h2>

<form method="GET">
    <input name="q" placeholder="Search...">
    <button type="submit">Search</button>
</form>

<hr>

<?php
if(isset($_GET['q'])){
    $q = $_GET['q'];
    echo "You searched: " . $q; // ❌ dính XSS
}
?>