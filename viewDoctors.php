<!DOCTYPE html>
<?php include('DB_Operations.php'); ?>
<html>

    <head>

        <title>City Hospital || Doctors</title>

        <!--CSS sheet-->
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="stylesheet" href="CSS/aboutstyle.css">

        <!--Google fonts-->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300&family=Roboto+Mono:wght@400;500;600&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@200;400;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-aFq/bzH65dt+w6FI2ooMVUpc+21e0SRygnTpmBvdBgSdnuTN7QbdgL+OapgHtvPp" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js" integrity="sha384-qKXV1j0HvMUeCBQ+QVp7JcfGl760yU08IQ+GpUo5hlbpg51QRiuqHAJz8+BrxE/N" crossorigin="anonymous"></script>

        <!--Bootstrap-->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css">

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
                        
                            <div class="subServicesDoctors">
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
                        
                            <div class="subServicesDoctors2">
                                <ul>
                                    <li><a href="stafflogin.php">Staff Login</a></li>
                                    <li><a href="#">Doctors</a></li>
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
            
            
            <div class="aboutcontent">
                

            <div class="mtcardmain">


            <?php

                $sql = "SELECT * FROM tbldoctor";
                $result = mysqli_query($conn,$sql);



                if(mysqli_num_rows($result)>0){
                
                    
                while($row = mysqli_fetch_row($result)){

            ?>
                
                <div class="cards">

                <div class="card" style="width: 18rem;">
                     <div class="card-body">
                        <h5 class="card-title"><?php echo $row[1]; ?></h5>
                        <p class="card-text"><?php echo $row[3]; ?></p>
                        <p class="card-text">DOCTOR ID - <?php echo $row[0]; ?></p>
                        <a href="appointment.php" class="btn btn-primary">Book an appointment</a>
                     </div>
                </div>
                    
                </div>
                <?php
                }

                }
                ?>

            </div>





            </div>

            <footer class="aboutfooter">
                <div class="footer-content">
                    <h3><span class="footerh3">City</span> Hospital</h3>
                    <p>We don't just care for your health conditions. We care about you.
                         That means our providers take the time to listen to what's important
                         to you before recommending next steps.</p>
                    
                    <ul class="socials">
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                        <li><a href="#"><i class="fa fa-youtube"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin-square"></i></a></li>
                    </ul>
                </div>

                <div class="footer-bottom">
                    <p>copyright &copy; 2023 cityHospital. designed by <span>Tharindu</span></p>
                </div>
            </footer>
            
            


        </div>




    </body>



</html>