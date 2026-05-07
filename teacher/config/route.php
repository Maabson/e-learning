<?php
$modul = (@$_GET['m'] ?: '');
switch ($modul) {
    case 'home':
        include CONTROL . 'index.php';
        break;
    case 'logsin':
        include CONTROL . 'logsin.php';
        break;
    case 'proseslogsin':
        include MODEL . 'proseslogsin.php';
        break;
        // lesson/subject
    case 'materiallessons':
        include CONTROL . 'materiallesson.php';
        break;
    case 'prosesBuatmaterial':
        include MODEL . 'processCreatematerialal.php';
        break;
        // managematerial
    case 'managematerial':
        include CONTROL . 'managematerialal.php';
        break;
    case 'hapusmaterial':
        include MODEL . 'deletematerialal.php';
        break;
        // View materialallessons
    case 'lihatmaterial':
        include VIEW . 'lihatmaterial.php';
        break;

        // manage profilee
    case 'manageProfil':
        include CONTROL . 'manageProfile.php';
        break;
    case 'editProfil':
        include CONTROL . 'editProfile.php';
        break;
    case 'prosesEditProfil':
        include MODEL . 'proseseditProfile.php';
        break;
        // Attendance
    case 'Attendance':
        include CONTROL . 'Attendance.php';
        break;
        // Discussion
    case 'Discussion':
        include CONTROL.'discussion.php';
        break;

    case 'logsout':
        include CONTROL . 'logsout.php';
        break;
    default:
        include CONTROL . 'logsin.php';
        break;
}




