<?php
error_reporting(0);
    session_start();
    include('includes/dbconnection.php');

    if(isset($_POST['login']))
    {
        $matricNo=$_POST['matricNo'];
        // $password=md5($_POST['password']);
        $password=$_POST['password'];
        $cpassword=$_POST['c-password'];
        $first=$_POST['name'];
        $last=$_POST['fname'];
        $other=$_POST['address'];
        $email=$_POST['email'];

        $query=mysqli_query($con,"select * from tblstudent where matricNo='$matricNo'");
        $row=mysqli_fetch_array($query);

        

        if($matricNo == $row['matricNo'])
        {
          if ($row['email'] != '') {
            // Check if email field is not empty
            $errorMsg = "<div class='input-field-types-v' role='alert'>This account already exists!</div>";
        } else {
            if($password==$cpassword)
            {
              $ret=mysqli_query($con,"update tblstudent set password='$cpassword',firstName='$first',lastName='$last',otherName='$other',email='$email' where matricNo='$matricNo'");  
              echo "<script type = \"text/javascript\">
                window.location = (\"registerSuccessful.html\")
               </script>";  
            }
            else{
               $errorMsg = "<div class='input-field-types-v' role='alert'>Please check your comfirm password!</div>";
            }
  
          }     
        }
      
        else{
          $errorMsg = "<div class='input-field-types-v' role='alert'>Invalid your mkpt!</div>";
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

      <style>

*{
  -webkit-transition: all .4s ease;
		-moz-transition: all .4s ease;
		-o-transition: all .4s ease;
		transition: all .4s ease;
}

body{
  font-family:Arial, Helvetica, sans-serif;
  box-sizing:border-box;
  /*background-image:url('background.avif');*/
  height:100vh;
  background-position:center;
  background-size:cover;
  background-image:url("LoginPage/background2.jpg");
  overflow:hidden;
  -webkit-transition: all .4s ease;
		-moz-transition: all .4s ease;
		-o-transition: all .4s ease;
		transition: all .4s ease;
}

*{
  margin:0;
  padding:0;
}

/*
.left-side{

}

.right-side{
 
}
*/

.project-name-page{
  position:absolute;
  left:50%;
  top:12%;
  font-size:70px;
  font-weight:bold;
  font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
  color:white;
  transform:translate(-50%,-20%);
  white-space:nowrap;
  
}

.b-style{
  background-color:white;
        border:none;
        padding:6px 20px;
        font-size:14px;
        font-weight:bold;
        transition:opacity 0.15s;
        cursor:pointer;
        margin-left:2px;
        
}

.b-style:first-of-type{
  border-top-left-radius: 10px;
  border-bottom-left-radius: 10px;
}

.b-style:last-of-type{
  border-top-right-radius: 10px;
  border-bottom-right-radius: 10px;
}

.b-style a{
  text-decoration: none;
  color:#000;
}

.b-style:hover{
  opacity:0.8;
}

.b-style:active{
  opacity:0.6;
}


.wrapper{
  -webkit-transition: all .4s ease;
		-moz-transition: all .4s ease;
		-o-transition: all .4s ease;
		transition: all .4s ease;
  background-color:#00446e5c;
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  backdrop-filter: blur(15px);
  position:relative;
  width:660px;
  padding:20px 24px;
  display:flex;
  flex-direction:column;
  row-gap:15px;
  box-shadow:2px 2px 5px rgba(0, 0, 0, 0.3);
  border-radius:5px;
}

.header{
  font-size:2rem;
  font-weight:bold;
  text-align:center;
  margin-bottom:15px;
  color:white;
}


.input-field{
  display:grid;
  grid-template-columns: 1fr 1fr;
  column-gap:30px;
}

.input-field div{
  display:flex;
  flex-direction:column;
  row-gap:18px;
  margin-top:2px;
}

.password-field-login
{
  padding:0px;
  background:transparent;
  outline:none;
  border:none;
  font-size:16px;
  color:#fff;

}

.password-field-login::placeholder,.input-field-types::placeholder{
  font-weight:bold;
  font-size:13px;
  color:white;
}

.Eye{
  width:16px;
  cursor:pointer;
  transition:all 1s;
  
}

.hide-eye-div{
  position:absolute;
  right:16px;
  bottom:3px;
  filter:invert(1);
}

.input-field-types{
  padding:8px;
  background:transparent;
  border:none;
  border-bottom:1px solid white;
  font-size:16px;
  color:white;
  position:relative;

}


.input-field-types-v{
  margin:-6px 6px;
  border:none;
  font-size: 14px;
  font-weight:bold;
  color:red;

}

.input-field-types:focus{
  border-bottom:1px solid white;
  outline:none;
}

.password-check:hover{
  text-decoration:underline 1px solid white;
}

.login-button{
  padding-top:15px;
  display:grid;
  place-items:center;
  margin-top:14px;
  grid-column: span 2;
}

.login-button button{
  padding:10px 110px;
  border-radius:30px;
  margin-top:5px;
  outline:none;
  border:none;
  background-color:white;
  cursor:pointer;
  transition:opacity 0.15s;
  font-weight:bold;
}

.login-button-alink{
  text-decoration:none;
}

.login-button button:hover{
  opacity:0.8;
}

.login-button button:active{
  opacity:0.6;
}

.form-checking{
  text-align:center;
  font-size:14px;
  color:#fff;
}

.signup-span{
  color:rgb(0, 121, 241);
  cursor:pointer;
  transition:all 0.2s;
}

.signup-span:hover{
  opacity:0.8;
  text-decoration:underline;
}

.login-page{
  display:flex;
}

.register-page{
  display:flex;
}

        </style>

    <!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/html5shiv/3.7.3/html5shiv.min.js"></script> -->
</head>
<body>
<div class="project-name-page">Online Grading System</div>

    
   
    </div>
    <div class="login-page wrapper" >
    <div class="header">Student Register</div>
                    <form method="Post" Action="" class="input-field">
                        <div>
                          <input type="text" name="matricNo" Required placeholder="Enter mkpt" class="input-field-types" autocomplete="off">
                          <input type="text" name="name" required placeholder="Enter Name" class="input-field-types" autocomplete="off" minlength="3" maxlength="50" title="Please enter a name at least 3 and most 50">
                          <input type="text" name="fname" Required placeholder="Enter Father's name" class="input-field-types" autocomplete="off">
                          
                          <input type="email" name="email" Required placeholder="Enter Email" class="input-field-types" pattern="[a-zA-Z0-9._%+-]+@gmail\.com$" title="Please enter the email address in the format xxx@gmail.com" autocomplete="off">
                        </div>
                        <div>
                        <input type="text" name="address" Required placeholder="Enter Address" class="input-field-types" autocomplete="off">
                        <input type="password" name="password" required pattern="^[^\s]{8,50}$" title="Please enter a password at least 8 length without spaces" class="input-field-types" placeholder="Enter Password" autocomplete="off">
                        <input type="password" name="c-password" required class="input-field-types" placeholder="Confirm Password" autocomplete="off">
                        </div>
                       
                        <div class="login-button">
                    <button type="submit" name="login">Register</button>
                         </div>
                    </form>
                    <?php echo $errorMsg; ?>
                        

                    <div class="form-checking">
          <a href="studentLogin.php" style="color:white;text-decoration:none;" target="_parent">Already have an account?
            <span class="signup-span js-registerButton">
              Login
            </span>
          </a>
        </div>
            </div>
        </div>
    </div>


</body>
</html>
