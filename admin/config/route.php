<?php
$modul = (@$_GET['m'] ?: '');
switch ($modul) {
    case 'home':
        include CONTROL . 'index.php';
        break;
    case 'logsin':
        include CONTROL . 'logsin.php';
        break;
        // manage admin
    case 'manageadmin':
        include CONTROL . 'manageadmin.php';
        break;
    case 'tambahadmin':
        include CONTROL . 'addadmin.php';
        break;
    case 'prosesTambahadmin':
        include MODEL . 'processAddadmin.php';
        break;
    case 'proseslogsin':
        include MODEL . 'proseslogsin.php';
        break;
    case 'hapusadmin':
        include MODEL . 'deleteadmin.php';
        break;
        // manage teacher
    case 'manageteachers':
        include CONTROL . 'manageTeacher.php';
        break;
    case 'tambahteachers':
        include CONTROL . 'addTeacher.php';
        break;
    case 'prosesTambahteachers':
        include MODEL . 'processAddTeacher.php';
        break;
    case 'editteachers':
        include CONTROL . 'editTeacher.php';
        break;
    case 'prosesEditteachers':
        include MODEL . 'processEditTeacher.php';
        break;
    case 'hapusteachers':
        include MODEL . 'deleteTeacher.php';
        break;
        // manage student
    case 'managestudents':
        include CONTROL . 'manageStudent.php';
        break;
    case 'tambahstudents':
        include CONTROL . 'addStudent.php';
        break;
    case 'prosesTambahstudents':
        include MODEL . 'prosesaddStudent.php';
        break;
    case 'editstudents':
        include CONTROL . 'editStudent.php';
        break;
    case 'prosesEditstudents':
        include MODEL . 'processEditStudent.php';
        break;
    case 'hapusstudents':
        include MODEL . 'deleteStudent.php';
        break;
        // manage Class
    case 'manageClass':
        include CONTROL . 'manageClass.php';
        break;
    case 'prosesTambahClass':
        include MODEL . 'processAddClass.php';
        break;
    case 'hapusClass':
        include MODEL . 'deleteClass.php';
        break;
        // manage subject/lesson
    case 'managelessons':
        include CONTROL . 'managelesson.php';
        break;
    case 'prosesTambahlessons':
        include MODEL . 'prosesTambahlesson.php';
        break;
    case 'hapuslessons':
        include MODEL . 'hapuslesson.php';
        break;
    case 'manageProfil':
        include CONTROL . 'manageProfile.php';
        break;
    case 'editProfil':
        include CONTROL . 'editProfile.php';
        break;
    case 'prosesEditProfil':
        include MODEL . 'proseseditProfile.php';
        break;
        // buat Class
    case 'buatClass':
        include CONTROL . 'createClass.php';
        break;
    case 'prosesBuatClass':
        include MODEL . 'processCreateClass.php';
        break;
    case 'daftarClass':
        include CONTROL . 'listClasses.php';
        break;
    case 'hapusClassstudents':
        include MODEL . 'deleteClassStudent.php';
        break;
        // buat subjects
    case 'buatsubjects':
        include CONTROL . 'createSubject.php';
        break;
    case 'prosesBuatsubjects':
        include MODEL . 'processCreateSubject.php';
        break;
    case 'daftarsubjects':
        include CONTROL . 'listSubjects.php';
        break;
    case 'hapussubjects':
        include MODEL . 'deleteSubject.php';
        break;
        // logs
    case 'logs':
        include CONTROL . 'logs.php';
        break;
    case 'hapuslogs':
        include MODEL . 'deletelogs.php';
        break;

        // faker
    case 'fakerstudents':
        include FAKER . 'students.php';
        break;
    case 'fakerteachers':
        include FAKER . 'teachers.php';
        break;


    case 'logsout':
        include CONTROL . 'logsout.php';
        break;
    default:
        include CONTROL . 'logsin.php';
        break;
}




