<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fay_Safaris</title>

    <link rel="stylesheet" type="text/css"  href="system.css">

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>
    
    <header class="header">
        
        <div class="logo">
            <h1>ZUMA COACH</h1>
            <small>The best ahead of the rest</small>
        </div>

        <nav class="navBar">
            <a href="#home" class="active">home</a>
            <a href="#about" class="bout">about</a>
            <a href="#contact" class="contacted">contact</a>
        </nav>
      
        <div class="account">
           
            <button class="button"><a href="http://localhost/login.php">Sign In</a></button>
            <button class="button"><a href="http://localhost/signup.php">Sign Up</a></button>
        </div>
   </header> 

   <!--Home section-->
   <section class="home" id="home">

       <div class="home-content">
           <p>
            welcome to Zuma Online Booking!
            The Zuma Coach Bus Service provides travellers with genuine comfort they deserve-from the
            time you book your ticket to the time you reach your desired destination.
            Register for an account with us today to get the best travelling experience
          </p>
           <h3>Get a better booking experience on our Android app</h3> 
       </div>

       <div class="socials">
          <a href="#"><i class='bx bxl-facebook'></i></a>
          <a href="#"><i class='bx bxl-twitter'></i></a>
          <a href="#"><i class='bx bxl-linkedin'></i></a>
       </div>

       <div class="home-content2">
           <div class="home-image"></div>

           <div class="forms">
            <form action="#">
                <input type="text" id="location" name="location" list="kenyan-towns" placeholder="Pickup Point">
                <datalist id="kenyan-towns">
                    <option value="Nairobi">
                    <option value="Mombasa">
                    <option value="Kisumu">
                    <option value="Nakuru">
                    <option value="Eldoret">
                    <option value="Thika">
                    <option value="Malindi">
                    <option value="Kitale">
                    <option value="Garissa">
                    <option value="Kakamega">
                    <option value="Nyeri">
                    <option value="Meru">
                    <option value="Kisii">
                    <option value="Embu">
                    <option value="Machakos">
                    <option value="Voi">
                    <option value="Bungoma">
                    <option value="Kericho">
                    <option value="Nanyuki">
                    <option value="Lamu">
                </datalist>
                <input type="text" id="location" name="location" list="kenyan-towns" placeholder="Dropping Point">
                <datalist id="kenyan-towns">
                    <option value="Nairobi">
                    <option value="Mombasa">
                    <option value="Kisumu">
                    <option value="Nakuru">
                    <option value="Eldoret">
                    <option value="Thika">
                    <option value="Malindi">
                    <option value="Kitale">
                    <option value="Garissa">
                    <option value="Kakamega">
                    <option value="Nyeri">
                    <option value="Meru">
                    <option value="Kisii">
                    <option value="Embu">
                    <option value="Machakos">
                    <option value="Voi">
                    <option value="Bungoma">
                    <option value="Kericho">
                    <option value="Nanyuki">
                    <option value="Lamu">
                </datalist>
                <label for="date">Choose The travelling date:</label>
                <input type="date" placeholder="Departure Date">
                <button> <span>Search bus</span><img src="./assets/search.png" alt=""></button>
            </form>
           </div>
       </div>

   </section>

   <!--about section-->
   <section class="about" id="about">
       <h2 class="heading"> About Us</h2>

       <div class="about-content">
        <p>Welcome to our bus booking website! We are dedicated to providing convenient and hassle-free bus booking services to travelers across the country.</p>
        <p>Our goal is to make your travel experience comfortable and enjoyable by offering a wide range of bus options, reliable schedules, and user-friendly online booking system.</p>
        <p>Whether you're planning a short trip or a long journey, you can rely on us to find the right bus service that suits your needs. We work with trusted bus operators to ensure safety and quality service.</p>
        <p>Our website offers a simple and intuitive interface where you can search for bus routes, check availability, compare fares, and make reservations with just a few clicks.</p>
        <p>If you have any questions or need assistance, our customer support team is available 24/7 to help you. We strive to provide excellent customer service and ensure your satisfaction.</p>
        <p>Thank you for choosing our bus booking website. We look forward to serving you and making your travel experience memorable.</p>
       </div>
   </section>

    <!--contact section-->
    <section class="contact" id="contact">
        <h2 class="heading">Contact<span>_us</span></h2>
        <form action="#">
            <div class="input-box">
                <div class="input-field">
                    <input type="text" placeholder="Firstname" required>
                    <span class="focus"></span>
                </div>

                <div class="input-field">
                    <input type="text" placeholder="Lastname" required>
                    <span class="focus"></span>
                </div>
            </div>

            <div class="input-box">
                <div class="input-field">
                    <input type="text" placeholder="email address" required>
                    <span class="focus"></span>
                </div>

                <div class="input-field">
                    <input type="text" placeholder="phone number" required>
                    <span class="focus"></span>
                </div>
            </div>

            <div class="textarea-field">
                <textarea name="" id="" cols="30" rows="10" placeholder="your message" required></textarea>
                <span class="focus"></span>
            </div>
            <div class="btn-box btns">
                <button type="submit" class="btn">submit</button>
            </div>

        </form>
    </section>
     
    <footer class="footer">
        <div class="footer-text">
            <p>copyright &copy ;2023 by Codehal|All Rights Reserved.</p>
        </div>
        <div class="footer-iconTop">
            <a href="#"><i class="bx bx-up-arrow-alt"></i></a>
        </div>
    </footer>

    <script src="BBScript.js"></script>
</body>
</html>