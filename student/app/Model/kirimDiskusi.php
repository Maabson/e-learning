<?php 
session_start();
    if (isset($_POST)) {
        $materialal_id = filter_input(INPUT_POST,'materialal_id', FILTER_SANITIZE_STRING);
        $student_id = filter_input(INPUT_POST,'student_id', FILTER_SANITIZE_STRING);
        $name = filter_input(INPUT_POST,'name', FILTER_SANITIZE_STRING);
        $content = filter_input(INPUT_POST,'content', FILTER_SANITIZE_STRING);
        $data = $_POST['data'];
        $dataArray = explode(',',$data);
        $Title = $dataArray[0];
        $lesson_id = $dataArray[1];
        $Class = $dataArray[2];
        $subjects = $dataArray[3];
        $teachers = $dataArray[4];
        
        $sql = "INSERT INTO `Discussion`(`materialal_id`, `student_id`, `name`, `content`) VALUES('$materialal_id','$student_id','$name','$content')";

        $stmt = $con->prepare($sql);

        $Save = $stmt->execute();
        if ($Save) {
            $_SESSION['berhasil'] = "Komentar terkirim.";
            header("location: ?m=discussion&student_id={$student_id}&id_material={$materialal_id}&username={$name}&Title={$Title}&lesson_id={$lesson_id}&Class={$Class}&subjects={$subjects}&teachers={$teachers}");
        } else {
            $_SESSION['gagal'] = "Komentar tidak terkirim.";
            header("location: ?m=discussion&student_id={$student_id}&id_material={$materialal_id}&username={$name}&Title={$Title}&lesson_id={$lesson_id}&Class={$Class}&subjects={$subjects}&teachers={$teachers}");
        }

    }
?>


