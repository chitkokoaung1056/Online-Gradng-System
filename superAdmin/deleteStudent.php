<?php
 include('../includes/dbconnection.php');
include('../includes/session.php');

$delid = $_GET['delid'];
$_SESSION['levelId'] = $_GET['levelId'];
$_SESSION['majorId'] = $_GET['majorId'];
$_SESSION['projectId'] = $_GET['projectId'];
$_SESSION['sessionId'] = $_GET['sessionId'];


$re=mysqli_query($con,"select Id from tblstudent where matricNo='$delid' and levelId='$_SESSION[levelId]' and majorId='$_SESSION[majorId]' and projectId='$_SESSION[projectId]' and sessionId='$_SESSION[sessionId]'");
while(        $r=mysqli_fetch_array($re)
)
{
    $sid=$r['Id'];

}

$query = mysqli_query($con,"DELETE FROM tblstudent WHERE matricNo='$delid' and  tblstudent.Id=$sid");

if ($query == TRUE) {

        echo "<script type = \"text/javascript\">
        window.location = (\"viewStudent.php\")
        </script>";  
}
else{

echo "<script type = \"text/javascript\">
        window.location = (\"createStudent.php\")
        </script>";  

}


?>

