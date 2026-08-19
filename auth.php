<?php
    //Start new session 
    session_start();
    //if user is not set
    if(!isset($_SESSION["username"])){
        // will direct to login page
        header("Location: login.php");
    exit(); }
?>