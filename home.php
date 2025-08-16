<?php 
session_start();

if(!isset($_SESSION['examineeSession']['examineenakalogin']) == true) header("location:index.php");

?>
<?php include("conn.php"); ?>
<!-- THIS IS THE HEADER -->
<?php include("includes/header.php"); ?>    

<div class="app-main">
<!-- sidebar here  -->
<?php include("includes/sidebar.php"); ?>

<!-- Condition to check which page was clicked -->
<?php 
   @$page = $_GET['page'];

   if($page != '')
   {
     if($page == "exam")
     {
       include("pages/exam.php");
     }
     else if($page == "result")
     {
       include("pages/result.php");
     }
     else if($page == "myscores")
     {
       include("pages/myscores.php");
     }
   }
   // Else the home page will display
   else
   {
     include("pages/home.php"); 
   }
?> 

<!-- THIS IS THE FOOTER -->
<?php include("includes/footer.php"); ?>

<?php include("includes/modals.php"); ?>
