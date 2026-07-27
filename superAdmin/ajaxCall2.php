<?php

    include('../includes/dbconnection.php');

    $fid = intval($_GET['fid']);//gradeId

        $queryss=mysqli_query($con,"select * from tblproject where majorId=".$fid." ORDER BY projectName ASC");                        
        $countt = mysqli_num_rows($queryss);

        if($countt > 0){                       
        echo '<label for="select" class=" form-control-label">Project Choose</label>
        <select required name="projectId" onchange="showLecturer(this.value)" class="custom-select form-control">';
        echo'<option value="">--Select Project--</option>';
        while ($row = mysqli_fetch_array($queryss)) {
        echo'<option value="'.$row['Id'].'" >'.$row['projectName'].'</option>';
        }
        echo '</select>';
        }
?>

