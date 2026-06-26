<?php

$pdo = new PDO(
    'mysql:host=localhost;dbname=bdd_projet_web;charset=utf8',
    'root',
    'root'
);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);