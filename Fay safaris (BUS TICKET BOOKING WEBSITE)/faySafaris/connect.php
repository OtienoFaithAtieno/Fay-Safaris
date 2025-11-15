 <?php 
    // echo "hello world <br><br> ";
     //Connection to the database server
     
     $connect=mysqli_connect("localhost","root","","loginfiledb");
      
     if(!$connect){
          echo "connection failed, sorry try again";
     }else{
          echo"";
     }
?>