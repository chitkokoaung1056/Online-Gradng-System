<?php
 include('../includes/dbconnection.php');
include('../includes/session.php');

$delid = $_GET['delid'];
$_SESSION['majorId'] = $_GET['majorId'];
$_SESSION['projectId'] = $_GET['projectId'];
$_SESSION['levelId'] = $_GET['levelId'];
$_SESSION['semesterId'] = $_GET['semesterId'];
$_SESSION['courseUnit'] = $_GET['courseUnit'];
$_SESSION['courseTitle'] = $_GET['courseTitle'];


$re=mysqli_query($con,"select Id from tblcourse where courseCode='$delid' and levelId='$_SESSION[levelId]' and majorId='$_SESSION[majorId]' and projectId='$_SESSION[projectId]' and semesterId='$_SESSION[semesterId]' and courseUnit='$_SESSION[courseUnit]' and courseTitle='$_SESSION[courseTitle]'");

while( $r=mysqli_fetch_array($re))
{
    $sid=$r['Id'];

}

$query = mysqli_query($con,"DELETE FROM tblcourse WHERE courseCode='$delid' and tblcourse.Id='$sid'");

if ($query == TRUE) {

        echo "<script type = \"text/javascript\">
        window.location = (\"viewCourses.php\")
        </script>";  
}
else{

echo "<script type = \"text/javascript\">
        window.location = (\"viewCourses.php\")
        </script>";  

}


?>

