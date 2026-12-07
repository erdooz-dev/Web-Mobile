<?php

//   Remove jrhicsa_db_user  insert your username   axb1234_db_user
//   remove jrhicsa and insert your username as the database name
//   in between ' ' place your database password

//                                         user            passwd          database
$mysqli = mysqli_connect("localhost", 'em5694_db_usr', '233042746Em!', 'em5694');
if (mysqli_connect_errno()) {
        printf("Connect failed: %s\n", mysqli_connect_error());
        exit();
        }
	
/* ********************************************************************
In PHP 8.4.24   the variable $mysqli is an object when the connection succeeds, 
                and a boolean (false) 
                when the connection fails. This dual-type behavior is expected.

If the connection succeeds $mysqli becomes an object and it represents an 
active connection to the MySQL server.

$mysqli is assigned the results of the function mysqli_connect

mysqli_connect() is the method (or procedure) to open a connection to a 
                 MySQL database using the MySQLi extension.

When successful, $mysqli gives you access to:
$mysqli->query()        run SQL queries
$mysqli->prepare()      prepared statements
$mysqli->connect_errno  error code
$mysqli->connect_error  error message
$mysqli->close()        close the connection

FYI:  General statement about the differences between MySQL and MySQLi
MySQLi is not a flavor, version, or variant of the MySQL database.
A) MySQL = the actual database server 
B) MySQLi = a PHP extension used to connect to and interact with a MySQL database
Think of it like this:
MySQL is the engine.
MySQLi is the steering wheel you use in PHP to drive the engine.
*********************************************************************** */

?>