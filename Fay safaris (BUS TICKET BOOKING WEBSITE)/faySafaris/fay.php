<?php 
         session_start();
       include("connect.php");
      include("function.php");
     

   $user_data = check_login($connect);
?>

<!DOCTYPE html>
<html>
<head>
         <title>the title will go here</title>
</head>
<body>
    <a href="logout.php">logout</a>
    <h1> welcome to this page, feel free as you navigate through the website</h1>
    
       Hello, <?php echo $user_data['user_name'];?>
      
</body>
</html>
