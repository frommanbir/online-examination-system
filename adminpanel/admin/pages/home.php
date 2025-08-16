<?php
// Database connection (assuming you already have this in another file)
$conn = new PDO("mysql:host=localhost;dbname=cee_db", "root", "");

// Get total examinees count
$selExaminee = $conn->query("SELECT COUNT(*) as totExaminee FROM examinee_tbl")->fetch(PDO::FETCH_ASSOC);

// Get other counts (replace these with your actual queries)
$selCourse = $conn->query("SELECT COUNT(*) as totCourse FROM course_tbl")->fetch(PDO::FETCH_ASSOC);
$selExam = $conn->query("SELECT COUNT(*) as totExam FROM exam_tbl")->fetch(PDO::FETCH_ASSOC);
?>

<div class="app-main__outer">
    <div id="refreshData">
        <div class="app-main__inner">
            <div class="app-page-title">
                <div class="page-title-wrapper">
                    <div class="page-title-heading">
                        <div>Analytics Dashboard</div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Total Course Widget -->
                <div class="col-md-6 col-xl-4">
                    <div class="card mb-3 widget-content bg-midnight-bloom">
                        <div class="widget-content-wrapper text-white">
                            <div class="widget-content-left">
                                <div class="widget-heading">Total Course</div>
                                <div class="widget-subheading" style="color:transparent;">.</div>
                            </div>
                            <div class="widget-content-right">
                                <div class="widget-numbers text-white">
                                    <span><?php echo $selCourse['totCourse']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Total Exam Widget -->
                <div class="col-md-6 col-xl-4">
                    <div class="card mb-3 widget-content bg-arielle-smile">
                        <div class="widget-content-wrapper text-white">
                            <div class="widget-content-left">
                                <div class="widget-heading">Total Exam</div>
                                <div class="widget-subheading" style="color:transparent;">.</div>
                            </div>
                            <div class="widget-content-right">
                                <div class="widget-numbers text-white">
                                    <span><?php echo $selExam['totExam']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Total Examinee Widget -->
                <div class="col-md-6 col-xl-4">
                    <div class="card mb-3 widget-content bg-grow-early">
                        <div class="widget-content-wrapper text-white">
                            <div class="widget-content-left">
                                <div class="widget-heading">Total Examinee</div>
                                <div class="widget-subheading" style="color:transparent;">.</div>
                            </div>
                            <div class="widget-content-right">
                                <div class="widget-numbers text-white">
                                    <span><?php echo $selExaminee['totExaminee']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Include your graph if needed -->
            <!-- <?php //include("includes/graph.php"); ?> -->
        </div>
    </div>
</div>