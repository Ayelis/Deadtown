<?php

//========================
// SQL Initialize
//========================

//Connect to the database
$connection = mysql_connect("localhost", "root", "Vlada11*") or die("Error connecting to sql server".mysql_error());
mysql_select_db('zombies', $connection) or die("Error selecting database".mysql_error());

$name=$_GET['name'];
if($name==""){ $name=$_POST['name']; }

?>
