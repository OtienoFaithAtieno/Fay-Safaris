<?php
     session_start();
        include("connect.php");
        include("function.php");
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $username=$_POST['user_name'];
        $password=$_POST['password'];

    if(!empty ($username)&& !empty($password)&& !is_numeric($username))
    {
        $user_id=random_num(20);
        $query="insert into users (user_id,user_name,password) values('$user_id','$username','$password')";

        mysqli_query($connect,$query);
        header("Location:login.php");
        die;
    } else{
        echo"please enter some valid infomation dump head!";
    }
    }
?>

<!DOCTYPE html>
               <html>
                   <head>
                       <title>this is the signup page</title>
                   </head>
                   <body>
                       <style type="text/css">
                           #text{
                               height:20px;
                               border-radius:5px;
                               padding:4px;
                               border:solid thin #aaa;
                               width:100%;
                           }

                           #button{
                               padding:10px;
                               width:100px;
                               color:white;
                               background-color:light-blue;
                               border:none;
                           }

                           #box{
                               background-color:grey;
                               margin:auto;
                               width:200px;
                               padding:20px;
                           }

                        </style>   
                        <div id="box">
                              <form method="post">
                                  <div style="font-size:20px; margin:10px;color:white; ">signup</div>

                                  <input id="text" type="text" name="user_name"><br><br>
                                  <input id="text" type="text" name="password"><br><br>
                                  <input id="button" type="submit" value="signup"><br><br>

                                  <a href="login.php">login here</a><br><br>
                              </form>
                        </div>
                   </body>
               </html>