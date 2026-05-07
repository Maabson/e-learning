<?php

$id_material = $_GET['id_material'];
$student_id = $_GET['student_id'];
$username = $_GET['username'];
$Title = $_GET['Title'];
$id = $_GET['lesson_id'];
$Class = $_GET['Class'];
$subjects = $_GET['subjects'];
$teachers = $_GET['teachers'];

$title = "material lessons : " . $Title;
$main = VIEW . 'home.php';
$submain = VIEW . 'discussion.php';
include VIEW . 'index.php';



