<?php
require_once('vendor/autoload.php');

use Faker\Factory;

$faker = Factory::create('id_ID');

function gender($panjang)
{
    $karakter = 'LP';
    $string = '';
    for ($i = 0; $i < $panjang; $i++) {
        $pos = rand(0, strlen($karakter) - 1);
        $string .= $karakter{
            $pos};
    }
    return $string;
}

function angka($panjang)
{
    $karakter = '1234567890';
    $string = '';
    for ($i = 0; $i < $panjang; $i++) {
        $pos = rand(0, strlen($karakter) - 1);
        $string .= $karakter{
            $pos};
    }
    return $string;
}

for ($i = 1; $i <= 30; $i++) {
    $student_id = angka(4);
    $name = $faker->name;
    $jk = gender(1);
    $birth_place = $faker->city;
    $Date_lahir = $faker->date($format = 'Y-m-d', $max = 'No.w');
    $Address = $faker->address;
    $Phone Number = $faker->phoneNumber;
    $password = angka(2);
    $photo = "profil.png";

    $con = mysqli_connect('localhost', 'root', '', 'e-learning');
    mysqli_query($con, "INSERT INTO students(student_id,name,gender,birth_place,Date_lahir,Address,Phone Number,password,photo) VALUES('$student_id','$name','$jk','$birth_place','$Date_lahir','$Address','$Phone Number','$password','$photo') ");
}
header("location: ?m=home");


