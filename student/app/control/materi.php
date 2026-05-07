<?php

$id = $_GET['lesson_id'];
$Class = $_GET['Class'];
$subjects = $_GET['subjects'];
$teachers = $_GET['teachers'];

$title = "material lessons : " . $subjects;
$main = VIEW . 'home.php';
$submain = VIEW . 'material.php';
include VIEW . 'index.php';


