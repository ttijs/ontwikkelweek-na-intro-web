<?php
// Verbinding met de database van de voorbeelduitwerking.
$pdo = new PDO("mysql:host=mysql_db;dbname=sneakerspot_challenges;charset=utf8mb4", "root", "root");
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
