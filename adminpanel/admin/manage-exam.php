<?php 
session_start();

if(!isset($_SESSION['admin']['adminnakalogin']) == true) header("location:index.php");
?>

<?php include("../../conn.php"); ?>
<!-- THIS IS THE HEADER -->
<?php include("includes/header.php"); ?>    

<div class="app-main">
<!-- Sidebar here -->
<?php include("includes/sidebar.php"); ?>

<?php 
   $exId = $_GET['id'];

   $selExam = $conn->query("SELECT * FROM exam_tbl WHERE ex_id='$exId' ");
   $selExamRow = $selExam->fetch(PDO::FETCH_ASSOC);

   $courseId = $selExamRow['cou_id'];
   $selCourse = $conn->query("SELECT cou_name as courseName FROM course_tbl WHERE cou_id='$courseId' ")->fetch(PDO::FETCH_ASSOC);
?>

<div class="app-main__outer">
    <div class="app-main__inner">
        <div class="app-page-title">
            <div class="page-title-wrapper">
                <div class="page-title-heading">
                    <div> MANAGE EXAM
                        <div class="page-title-subheading">
                            Add Question for <?php echo $selExamRow['ex_title']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
        
        <div class="col-md-12">
        <div id="refreshData">
        <div class="row">
            <div class="col-md-6">
                <div class="main-card mb-3 card">
                    <div class="card-header">
                        <i class="header-icon lnr-license icon-gradient bg-plum-plate"> </i>Exam Information
                    </div>
                    <div class="card-body">
                        <form method="post" id="updateExamFrm">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="form-control" name="courseId" required="">
                                    <option value="<?php echo $selExamRow['cou_id']; ?>"><?php echo $selCourse['courseName']; ?></option>
                                    <?php 
                                        $selAllCourse = $conn->query("SELECT * FROM course_tbl ORDER BY cou_id DESC");
                                        while ($selAllCourseRow = $selAllCourse->fetch(PDO::FETCH_ASSOC)) { ?>
                                            <option value="<?php echo $selAllCourseRow['cou_id']; ?>"><?php echo $selAllCourseRow['cou_name']; ?></option>
                                        <?php }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Exam Title</label>
                                <input type="hidden" name="examId" value="<?php echo $selExamRow['ex_id']; ?>">
                                <input type="" name="examTitle" class="form-control" required="" value="<?php echo $selExamRow['ex_title']; ?>">
                            </div>  

                            <div class="form-group">
                                <label>Exam Description</label>
                                <input type="" name="examDesc" class="form-control" required="" value="<?php echo $selExamRow['ex_description']; ?>">
                            </div>  

                            <div class="form-group">
                                <label>Exam Time limit</label>
                                <select class="form-control" name="examLimit" required="">
                                    <option value="<?php echo $selExamRow['ex_time_limit']; ?>"><?php echo $selExamRow['ex_time_limit']; ?> Minutes</option>
                                    <option value="10">10 Minutes</option> 
                                    <option value="20">20 Minutes</option> 
                                    <option value="30">30 Minutes</option> 
                                    <option value="40">40 Minutes</option> 
                                    <option value="50">50 Minutes</option> 
                                    <option value="60">60 Minutes</option> 
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Display limit</label>
                                <input type="number" name="examQuestDipLimit" class="form-control" value="<?php echo $selExamRow['ex_questlimit_display']; ?>"> 
                            </div>

                            <div class="form-group" align="right">
                                <button type="submit" class="btn btn-primary btn-lg">Update</button>
                            </div> 
                        </form>                           
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <?php 
                    $selQuest = $conn->query("SELECT * FROM exam_question_tbl WHERE exam_id='$exId' ORDER BY eqt_id desc");
                ?>
                <div class="main-card mb-3 card">
                    <div class="card-header"><i class="header-icon lnr-license icon-gradient bg-plum-plate"> </i>Exam Question's 
                        <span class="badge badge-pill badge-primary ml-2">
                            <?php echo $selQuest->rowCount(); ?>
                        </span>
                        <div class="btn-actions-pane-right">
                            <button class="btn btn-sm btn-primary " data-toggle="modal" data-target="#modalForAddQuestion">Add Question</button>
                        </div>
                    </div>
                    <div class="card-body" >
                        <div class="scroll-area-sm" style="min-height: 400px;">
                            <div class="scrollbar-container">
                                <?php 
                                    if($selQuest->rowCount() > 0)
                                    {  ?>
                                        <div class="table-responsive">
                                            <table class="align-middle mb-0 table table-borderless table-striped table-hover" id="tableList">
                                                <thead>
                                                    <tr>
                                                        <th class="text-left pl-1">Course Name</th>
                                                        <th class="text-center" width="20%">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                        if($selQuest->rowCount() > 0)
                                                        {
                                                            $i = 1;
                                                            while ($selQuestionRow = $selQuest->fetch(PDO::FETCH_ASSOC)) { ?>
                                                                <tr>
                                                                    <td>
                                                                        <b><?php echo $i++ ; ?> .) <?php echo $selQuestionRow['exam_question']; ?></b><br>
                                                                        <?php 
                                                                            // Choice A
