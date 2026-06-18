<?php
$dbhost = '';
$dbuser = '';
$dbpass = '';
$dbname = '';
//create a DB connection

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
//if the DB connection fails, display an error message and exit
if (!$conn)
{
	// [P] die function is print and exit
	// [P] 'Could not connect: ' is a string
	// [P] . is basically used to join two strings
	// [P] the dots are used to join strings. so if you put something between the strings
	// it's usually a variable
 die('Could not connect: ' . mysqli_error($conn)); // [P] this is wrong 
}
//select the database
mysqli_select_db($conn, $dbname);

// [P] closing tag is not necessary
?> 