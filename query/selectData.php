<?php 
$exmneId = $_SESSION['examineeSession']['exmne_id'];

// Select data of the logged-in examinee
$selExmneeData = $conn->query("SELECT * FROM examinee_tbl WHERE exmne_id='$exmneId' ")->fetch(PDO::FETCH_ASSOC);
$exmneCourse =  $selExmneeData['exmne_course'];

// Select all exams depending on the course of the logged-in examinee
$selExam = $conn->query("SELECT * FROM exam_tbl WHERE cou_id='$exmneCourse' ORDER BY ex_id DESC ");
?>
