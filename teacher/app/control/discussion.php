<?php

$id_material = $_GET['id_material'];
$Title = $_GET['Title'];

$title = "material lessons : " . $Title;
$main = VIEW . 'home.php';
$submain = VIEW . 'discussion.php';
include VIEW . 'index.php';



