<div class="app-main__outer">
    <div class="app-main__inner">
        <?php 
        $exam_id = $_GET['exam_id'] ?? "";

        if($exam_id) {
            $selEx = $conn->query("SELECT * FROM exam_tbl WHERE ex_id='$exam_id'")->fetch(PDO::FETCH_ASSOC);
            $exam_course = $selEx['cou_id'];
            $selExmne = $conn->query("SELECT * FROM examinee_tbl WHERE exmne_course='$exam_course'"); ?>
            
            <div class="app-page-title">
                <div class="page-title-wrapper">
                    <div class="page-title-heading">
                        <div><b class="text-primary">RANKING BY EXAM</b><br>
                            Exam Name: <?= $selEx['ex_title'] ?><br><br>
                            <span class="border" style="padding:10px;color:black;background-color:yellow">Excellence</span>
                            <span class="border" style="padding:10px;color:white;background-color:green">Very Good</span>
                            <span class="border" style="padding:10px;color:white;background-color:blue">Good</span>
                            <span class="border" style="padding:10px;color:white;background-color:red">Failed</span>
                            <span class="border" style="padding:10px;color:black;background-color:#E9ECEE">Not Answering</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="25%">Examinee Fullname</th>
                            <th>Score / Over</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($selExmneRow = $selExmne->fetch(PDO::FETCH_ASSOC)): 
                            $exmneId = $selExmneRow['exmne_id'];
                            $over = $selEx['ex_questlimit_display'];
                            $selScore = $conn->query("SELECT * FROM exam_question_tbl eqt 
                                INNER JOIN exam_answers ea ON eqt.eqt_id = ea.quest_id AND eqt.exam_answer = ea.exans_answer  
                                WHERE ea.axmne_id='$exmneId' AND ea.exam_id='$exam_id' AND ea.exans_status='new'")->rowCount();
                            $selAttempt = $conn->query("SELECT * FROM exam_attempt WHERE exmne_id='$exmneId' AND exam_id='$exam_id'")->rowCount();
                            $ans = $selAttempt ? ($selScore / $over * 100) : 0;
                            
                            $bgColor = !$selAttempt ? "#E9ECEE" : 
                                      ($ans >= 90 ? "yellow" : 
                                      ($ans >= 80 ? "green" : 
                                      ($ans >= 75 ? "blue" : "red")));
                            $textColor = in_array($bgColor, ['yellow','#E9ECEE']) ? "black" : "white";
                        ?>
                        <tr style="background-color:<?= $bgColor ?>;color:<?= $textColor ?>">
                            <td><?= $selExmneRow['exmne_fullname'] ?></td>
                            <td><?= !$selAttempt ? "Not answer yet" : "$selScore / $over" ?></td>
                            <td><?= !$selAttempt ? "Not answer yet" : number_format($ans,2)."%" ?></td>
                        </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="app-page-title">
                <div class="page-title-wrapper">
                    <div class="page-title-heading">
                        <div><b>RANKING BY EXAM</b></div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="main-card mb-3 card">
                    <div class="card-header">Exam List</div>
                    <div class="table-responsive">
                        <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                            <thead>
                                <tr>
                                    <th class="text-left pl-4">Exam Title</th>
                                    <th class="text-left">Course</th>
                                    <th class="text-left">Description</th>
                                    <th class="text-center" width="8%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $selExam = $conn->query("SELECT * FROM exam_tbl ORDER BY ex_id DESC");
                                if($selExam->rowCount()): 
                                    while($selExamRow = $selExam->fetch(PDO::FETCH_ASSOC)): 
                                        $course = $conn->query("SELECT cou_name FROM course_tbl WHERE cou_id='{$selExamRow['cou_id']}'")->fetchColumn(); ?>
                                        <tr>
                                            <td class="pl-4"><?= $selExamRow['ex_title'] ?></td>
                                            <td><?= $course ?></td>
                                            <td><?= $selExamRow['ex_description'] ?></td>
                                            <td class="text-center">
                                                <a href="?page=ranking-exam&exam_id=<?= $selExamRow['ex_id'] ?>" class="btn btn-success btn-sm">View</a>
                                            </td>
                                        </tr>
                                    <?php endwhile;
                                else: ?>
                                    <tr><td colspan="5"><h3 class="p-3">No Exam Found</h3></td></tr>
                                <?php endif ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>