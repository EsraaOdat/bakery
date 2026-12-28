<?php
// This file is included at the top of every page

// Start the session, so the site remembers who is logged in
session_start();

// Connect to the database (XAMPP default: user "root" with no password)
$db = new PDO("mysql:host=localhost;dbname=minishop;charset=utf8mb4", "root", "");
