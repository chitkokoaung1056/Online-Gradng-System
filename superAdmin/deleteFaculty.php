<?php
 include('../includes/dbconnection.php');
include('../includes/session.php');

$delid = $_GET['delid'];

$query = mysqli_query($con,"DELETE FROM tblmajor WHERE Id='$delid'");


if ($query === TRUE) {

    $que = mysqli_query($con,"DELETE FROM tblproject WHERE majorId='$delid'");

    if($que == TRUE){

        echo "<script type = \"text/javascript\">
        window.location = (\"viewFaculty.php\")
        </script>";  

        }
        else{

            
        }
}
else{


}


   

?>

