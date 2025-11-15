<?php

    function check_login($connect)
    {
          if(isset($_SESSION['user_id']))
        {
            $id = $_SESSION['user_id'];
           // $password = mysqli_real_escape_string($connect, $_POST['password']); I was trying another way and it didn't work danm it
            
            $query = "SELECT * FROM users where user_id ='$id' limit 1";
        
            $result = mysqli_query($connect,$query);
              if ($result && mysqli_num_rows ($result) > 0)
           {
                $user_data= mysqli_fetch_assoc ($result);
                return $user_data;
           }
        }
        //header("Location:fay.php");
        die;
    }

    function random_num($Length) {
          $text= "";
        if ($Length<5){
            $Length=5;
        }
        $lenth= rand(4,$Length);
        for ($i=0; $i < $lenth; $i++){
            $text .= rand(0,9);
        }

       return $text;
    }
?>