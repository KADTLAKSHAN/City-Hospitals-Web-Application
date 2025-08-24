<!DOCTYPE html>
<?php include('DB_Operations.php'); ?>

<html>

    <head>

        <title>City Hospital | Leading Private Hospital in Sri Lanka</title>

        <!--CSS sheet-->
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="stylesheet" href="CSS/patientregister.css">

        <!--Google fonts-->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300&family=Roboto+Mono:wght@400;500;600&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@200;400;700&display=swap" rel="stylesheet">

        <!--Bootstrap-->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

            
            <div class="mainpregistermenu">
            <div class="container">
                    <div class="pregistertitle">Registration</div>
                    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
                        <div class="puser-details">
                            <div class="pinput-box">
                                <span class="details">Full Name</span>
                                <input type="text" placeholder="Enter your name" name="txtFullname" required>
                            </div>

                            <div class="pinput-box">
                                <span class="details">Username</span>
                                <input type="text" placeholder="Enter your username" name="txtUsername" required>
                            </div>

                            <div class="pinput-box">
                                <span class="details">Email</span>
                                <input type="email" placeholder="Enter your email" name="txtEmail" required>
                            </div>

                            <div class="pinput-box">
                                <span class="details">Phone Number</span>
                                <input type="number" placeholder="Enter your contact number" name="txtPhoneNumber" required>
                            </div>

                            <div class="pinput-box">
                                <span class="details">Password</span>
                                <input type="password" placeholder="Enter your password" name="txtPassword" required>
                            </div>

                            <div class="pinput-box">
                                <span class="details">Confirm Password</span>
                                <input type="password" placeholder="Confirm your password" name="txtConfPassword" required>
                            </div>

                            <div class="pinput-box">
                                <span class="details">Address</span>
                                <input type="text" placeholder="Enter your address" name="txtAddress" required>
                            </div>

                            <div class="pinput-date pinput-box">
                                <span class="details">Birth Date</span>
                                <input type="date" name="dateBirthdate" required>
                            </div>
                        </div>

                        <div class="pgender-details">
                            <input type="radio" name="gender" id="dot-1" value="Male">
                            <input type="radio" name="gender" id="dot-2" value="Female">
                            <input type="radio" name="gender" id="dot-3" value="Other">

                            <span class="pgender-title">Gender</span>
                            <div class="pcategory">
                                <label for="dot-1">
                                    <span class="dot one"></span>
                                    <span class="gender">Male</span>
                                </label>
                                <label for="dot-2">
                                    <span class="dot two"></span>
                                    <span class="gender">Female</span>
                                </label>
                                <label for="dot-3">
                                    <span class="dot three"></span>
                                    <span class="gender">Prefer not to say</span>
                                </label>
                            </div> 
                        </div>
                        <div class="pregisterbutton">
                            <input type="submit" value="Register" name="btnRegister">
                        </div>
                    </form>
                </div>
            </div>
        

            <div class="prbackground">

            </div>
         
                
            

            <footer class="patientregfooter">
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


        <?php

        if(isset($_POST['btnRegister'])){

            $checked = true;

            if($_POST['txtPassword'] != $_POST['txtConfPassword']){
                $checked = false;
                
                ?>
                <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Password not match!',
                  })

                </script>

                  <?php
            }

            
            if($checked){
                $fullName = $_POST['txtFullname'];
                $userName = $_POST['txtUsername'];
                $email = $_POST['txtEmail'];
                $phoneNumber = $_POST['txtPhoneNumber'];
                $password = $_POST['txtPassword'];
                $address = $_POST['txtAddress'];
                $bdate = date('Y-m-d', strtotime($_POST['dateBirthdate']));
                $userid = 3;
                $gender = $_POST['gender'];

                $sql = "INSERT INTO tblpatient(`patUsername`, `patFullname`, `patPassword`, `userTypeID`, `patGender`, `patBirthdate`, `patEmail`, `patContactnumber`, `patAddress`) VALUES ('$userName','$fullName','$password',$userid,'$gender','$bdate','$email','$phoneNumber','$address')";

                if(mysqli_query($conn,$sql)){

                    ?>

                        <script>

                                Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Registration successful.',
                                showConfirmButton: false,
                                timer: 1500
                                })

                        </script>



                    <?php
                }else{
                    echo mysqli_error($conn);
                }


                
            }

            

        }




        ?>

        


    </body>



</html>