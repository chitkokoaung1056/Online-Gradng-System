<?php
error_reporting(0);
    session_start();
    include('includes/dbconnection.php');

    if(isset($_POST['login']))
    {
        $matricNo=$_POST['matricNo'];
        // $password=md5($_POST['password']);
        $password=$_POST['password'];
        $query = mysqli_query($con,"select * from tblstudent where matricNo='$matricNo' && password='$password'");
        $count = mysqli_num_rows($query);
        $row = mysqli_fetch_array($query);

        if($count > 0)
        {
            $_SESSION['matricNo']=$row['matricNo'];
            $_SESSION['firstName']=$row['firstName'];
            $_SESSION['lastName']=$row['lastName'];

            echo "<script type = \"text/javascript\">
                window.location = (\"student/studentResult.php\")
               </script>";  

            // if($row['roleId'] == 2){ //if user is Hod
                
            //     echo "<script type = \"text/javascript\">
            //     window.location = (\"hod/index.php\")
            //     </script>";  
            // }
            // else if($row['roleId'] == 3){ //if user is Dean
                
            //     echo "<script type = \"text/javascript\">
            //     window.location = (\"dean/index.php\")
            //     </script>";  
            // }
        }
        else
        {
            $errorMsg = "<div class='input-field-types-v' role='alert'>Invalid mkpt/Password!</div>";
        }
    }
  ?>


<!doctype html>
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Online Grading System</title>
    <meta name="description" content="Ela Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="log.css">

    <!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/html5shiv/3.7.3/html5shiv.min.js"></script> -->
</head>
<body>
<div class="project-name-page">Online Grading System</div>

   
    <div class="login-page wrapper" >
    <div class="header">Student Login</div>
                    <form method="Post" Action="" class="input-field">
                        
                        <input type="text" name="matricNo" Required placeholder="Enter mkpt" class="input-field-types" autocomplete="off">
                        <input type="password" name="password" Required class="input-field-types" placeholder="Enter Password" autocomplete="off">
                        <?php echo $errorMsg; ?>
                        <div class="login-button">
                    <button type="submit" name="login">Log in</button>
            </div>
                    </form>

                    <div class="form-checking">
          <a href="studentRegister.php" style="color:white;text-decoration:none;" target="_parent">Don't have an account?
            <span class="signup-span js-registerButton">
              Register
            </span>
          </a>
        </div>
            </div>
        </div>
    </div>


</body>
</html>
