<?php

    include('../includes/dbconnection.php');
    $sid = intval($_GET['sid']);//gradeId

       $queryss=mysqli_query($con,"select * from tblstaff where Id=".$sid."");                        
       $countt = mysqli_num_rows($queryss);
       $row = mysqli_fetch_array($queryss);

       $staffId = $row['staffId'];

       $ret=mysqli_query($con,"SELECT tblassignedstaff.staffId, tblroles.roleName, tblproject.projectName, tblmajor.majorName
            from tblassignedstaff
            INNER JOIN tblroles ON tblroles.Id = tblassignedstaff.roleId
            INNER JOIN tblproject ON tblproject.Id = tblassignedstaff.projectId
            INNER JOIN tblmajor ON tblfaculty.Id = tblassignedstaff.majorId
            where staffId = '$staffId'");    
       $rows=mysqli_fetch_array($ret);

        echo '
        <input id="" name="staffId" type="hidden" class="form-control" value="'.$staffId.'">
        <span>Staff ID: <b>'.$staffId.'</b></span><br>
        <span>Staff Position: <b>'.$rows['roleName'].'</b></span><br>
        <span>Staff Faculty: <b>'.$rows['majorName'].'</b></span><br>
        <span>Staff Department: <b>'.$rows['projectName'].'</b></span>';

?>

