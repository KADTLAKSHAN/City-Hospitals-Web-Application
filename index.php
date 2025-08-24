<!DOCTYPE html>
<html>

    <head>

        <title>City Hospital | Leading Private Hospital in Sri Lanka</title>

        <!--CSS sheet-->
        <link rel="stylesheet" href="CSS/style.css">

        <!--Google fonts-->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300&family=Roboto+Mono:wght@400;500;600&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@200;400;700&display=swap" rel="stylesheet">

        <!--Bootstrap-->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    </head>

    <body>

        <div class="main">

            <!--Navigation bar start-->
            <div class="navbar">

                <!--icon (Hospital NAME)  start-->
                <div class="icon">
                    <span class="logo">City</span><span class="logo2">Hospital</span>
                </div>
                <!--icone (Hospital NAME) end-->



                <!--Menu bar start-->
                <div class="menu">

                    <ul>
                        <li><a href="index.php">HOME</a></li>
                        <li><a href="about.php">ABOUT</a></li>
                        <li><a href="#">SERVICES</a>
                        
                            <div class="subservices">
                                <ul>
                                    <li><a href="medicaltreatment.php">Medical Treatment</a></li>
                                    <li><a href="laboratoryservices.php">Laboratory Services</a></li>
                                    <li><a href="appointment.php">E Channeling</a></li>
                                    <li><a href="inquiries.php">Inquiries</a></li>
                                </ul>
                            </div>
                    
                    </li>
                        <li><a href="patientlogin.php">PATIENTS</a></li>
                        <li><a href="#">STAFF</a>
                        
                            <div class="subservices2">
                                <ul>
                                    <li><a href="stafflogin.php">Staff Login</a></li>
                                    <li><a href="viewDoctors.php">Doctors</a></li>
                                </ul>
                            </div>
                    
                    </li>
                    </ul>

                </div>
                <!--Menu bar end-->



                <!--Search Bar start-->

                <div class="search">

                    <input class="srch" type="search" name="" placeholder="Type to search....">
                    <a href="#"><button class="btnsrch">Search</button></a>

                </div>

                <!--Search Bar end-->

            </div>
            <!--Navigation bar end-->

            <div class="content">
                <h1><span class="hspan">Best Healthcare </span> <br>Solution In Your City</h1>
                <p class="par">One of the most popular private hospital in Sri Lanka, <br> 
                visit us to get the best medical services. Our services are provided by <br>
                very fast and qualified professionals.<br><br>
                <span class="pspan">Trust in us for all your healthcare needs</span></p>

                <button class="cn"><a href="appointment.php">Book an Appointment</a></button>

            </div>
            
            <!--Cards start-->

            
            <div class="cardmain">

                <h2 class="cardheading"><span class="cardsubheading">We're here when you need us</span> for every care in the world.</h2>

                <div class="cards">
                    <div class="cardimage">
                        <img src="images/register.jpg" class="cardimage">
                    </div>

                    <div class="cardtitle">

                        <h2>Patient Registration</h2>

                    </div>

                    <div class="carddescrip">

                        <p>Register now to access our medical services easily.</p>

                        <button class="cardbtn"><a href="patientregister.php">Register Here..</a></button>

                    </div>
                </div>


                <div class="cards">
                    <div class="cardimage">
                        <img src="images/register.jpg" class="cardimage">
                    </div>

                    <div class="cardtitle">

                        <h2>Patient Login</h2>

                    </div>

                    <div class="carddescrip">

                        <p>Login now to access our medical services easily.</p>

                        <button class="cardbtn"><a href="patientlogin.php">Login Here</a></button>

                    </div>
                </div>


                <div class="cards">
                    <div class="cardimage">
                        <img src="images/appointment.jpg" class="cardimage">
                    </div>

                    <div class="cardtitle">

                        <h2>Appointment</h2>

                    </div>

                    <div class="carddescrip">

                        <p>Find a Doctor. Book and Appointment Pay easy.</p>

                        <button class="cardbtn"><a href="appointment.php">Book an appointment</a></button>

                    </div>
                </div>


                <div class="cards">
                    <div class="cardimage">
                        <img src="images/lab.png" class="cardimage">
                    </div>

                    <div class="cardtitle">

                        <h2>Laboratory Services</h2>

                    </div>

                    <div class="carddescrip">

                        <p>Our Laboratory and diagnostics department details.</p>

                        <button class="cardbtn"><a href="laboratoryservices.php">Read More</a></button>

                    </div>
                </div>


                <div class="cards">
                    <div class="cardimage">
                        <img src="images/inq.png" class="cardimage">
                    </div>

                    <div class="cardtitle">

                        <h2>Inquiries</h2>

                    </div>

                    <div class="carddescrip">

                        <p>We welcome your needs, comments and complaints.</p>

                        <button class="cardbtn"><a href="#">Ask us</a></button>

                    </div>
                </div>


                <div class="cards">
                    <div class="cardimage">
                        <img src="images/OPD.png" class="cardimage">
                    </div>

                    <div class="cardtitle">

                        <h2>O.P.D. Services</h2>

                    </div>

                    <div class="carddescrip">

                        <p>Provide 24 hours services for O.P.D patients.</p>

                        <button class="cardbtn"><a href="opdservice.php">Read More</a></button>

                    </div>
                </div>

            </div>


            <!-- Cards end-->

            <footer>
                <div class="footer-content">
                    <h3><span class="footerh3">City</span> Hospital</h3>
                    <p>We don't just care for your health conditions. We care about you.
                         That means our providers take the time to listen to what's important
                         to you before recommending next steps.</p>
                    
                    <ul class="socials">
                        <li><a href="https://web.facebook.com/?_rdc=1&_rdr"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="https://twitter.com/tweeter?lang=en"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="https://www.google.com/gmail/about/"><i class="fa fa-google-plus"></i></a></li>
                        <li><a href="https://www.youtube.com/"><i class="fa fa-youtube"></i></a></li>
                        <li><a href="https://lk.linkedin.com/"><i class="fa fa-linkedin-square"></i></a></li>
                    </ul>
                </div>

                <div class="footer-bottom">
                    <p>copyright &copy; 2023 cityHospital. designed by <span>Tharindu</span></p>
                </div>
            </footer>
            
            


        </div>




    </body>



</html>