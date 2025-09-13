<?php
$mysqli = new mysqli('localhost', 'root',  'kab_inventory_db',);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
echo "Connected successfully!";
?>
