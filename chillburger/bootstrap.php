<?php
session_start();
define("RESOURCES_DIR", "./resources/");
require_once("utils/functions.php");
require_once("db/database.php");
// Docker sets these variables; without them the XAMPP defaults apply
$dbh = new DatabaseHelper(
    getenv("DB_HOST") ?: "localhost",
    getenv("DB_USER") ?: "root",
    getenv("DB_PASSWORD") ?: "",
    getenv("DB_NAME") ?: "chillburgerdb",
    (int) (getenv("DB_PORT") ?: 3307)
);
?>