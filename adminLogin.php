<?php

    session_start();
    error_reporting(0);
    include('includes/dbconnection.php');

    if(isset($_POST['login']))
    {
        $staffId=$_POST['staffId'];
        // $password=md5($_POST['password']);
        $password=$_POST['password'];
    
        $query = mysqli_query($con,"select * from tbladmin where  staffId='$staffId' && password='$password'");
        $count = mysqli_num_rows($query);
        $row = mysqli_fetch_array($query);

        if($count > 0)
        {
            $_SESSION['staffId']=$row['staffId'];
            $_SESSION['emailAddress']=$row['emailAddress'];
            $_SESSION['firstName']=$row['firstName'];
            $_SESSION['lastName']=$row['lastName'];
            $_SESSION['adminTypeId']=$row['adminTypeId'];

            echo "<script type = \"text/javascript\">
                window.location = (\"superAdmin/index.php\")
                </script>";  
            /*else if($_SESSION['adminTypeId'] == 2) // Administrator
            {
                echo "<script type = \"text/javascript\">
                window.location = (\"admin/index.php\")
                </script>";  
            }*/
        }
        else
        {
            $errorMsg = "<div class='input-field-types-v' role='alert'>Invalid Id/Password!</div>";
        }
    }
  ?>


<!doctype html>
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Student Grading PHP</title>
    <meta name="description" content="Ela Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon">
    <!-- <link rel="shortcut icon" href="img/favicon2.jpeg" /> -->

    <link rel="stylesheet" href="log.css">

</head>
<body>
    <div class="project-name-page">Online Grading System</div>
    

    <div class="login-page wrapper" >
    <div class="header">Admin Login</div>
        <form method="Post" Action="" class="input-field">
                
                <input type="text" name="staffId" Required placeholder="Enter ID" class="input-field-types" autocomplete="off">
                <input type="password" name="password" Required placeholder="Enter Password" class="input-field-types" autocomplete="off">
                <?php echo $errorMsg; ?>
                
            <div class="login-button">
                <button type="submit" name="login">Log in</button>
            </div>
            
            
            <!-- <div class="social-login-content">
                <div class="social-button">
                    <button type="button" class="btn social facebook btn-flat btn-addon mb-3"><i class="ti-facebook"></i>Sign in with facebook</button>
                    <button type="button" class="btn social twitter btn-flat btn-addon mt-2"><i class="ti-twitter"></i>Sign in with twitter</button>
                </div>
            </div> -->
            <!-- <div class="register-link m-t-15 text-center">
                <p>Don't have account ? <a href="#"> Sign Up Here</a></p>
            </div> -->
        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="assets/js/main.js"></script>

</body>
</html>
