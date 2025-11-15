<?php
    // include("fay.php");
    session_start();
     include("connect.php");
     include("function.php");
      if($_SERVER['REQUEST_METHOD']=="POST")
          {
                  //something was posted
                  $username =$_POST['user_name'];
                  $password=$_POST['password'];
            if (!empty($username) && !empty($password)&& !is_numeric ($username))
            {
                $query="SELECT * FROM users where user_name='$username' limit 1";
                $result=mysqli_query($connect,$query);

                if ($result)
                {
                    if($result && mysqli_num_rows($result)>0)
                    {
                        $user_data=mysqli_fetch_assoc($result);
                        if ($user_data['password']===$password)
                        {
                             
                         $_SESSION['user_id']=$user_data['user_id'];
                            header("Location: fay.php");
                           die;
                        }
                    }
                }
                echo"wrong username or password";
                }
            else {
                echo"please enter valid details!";
            }
               }
               ?>

               <!DOCTYPE html>
               <html>
                   <head>
                       <title>this is the login page</title>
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
                                  <div style="font-size:20px; margin:10px;color:white; ">login</div>

                                  <input id="text" type="text" name="user_name"><br><br>
                                  <input id="text" type="text" name="password"><br><br>
                                  <input id="button" type="submit" value="login"><br><br>

                                  <a href="signup.php">signup here</a><br><br>
                              </form>
                        </div>
                   </body>
               </html>
