<!DOCTYPE html>

<?php
    session_start();
    include ("DB_Operations.php");
?>

<html>

    <head>

        <title>City Hospital || Patient</title>

        <!--CSS sheet-->
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="stylesheet" href="CSS/laboratoryser.css">
        <link rel="stylesheet" href="CSS/patientlogin.css">
        <link rel="stylesheet" href="CSS/stafflogin.css">

        <!--Google fonts-->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300&family=Roboto+Mono:wght@400;500;600&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@300;400;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@200;400;700&display=swap" rel="stylesheet">

        <!--Bootstrap-->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

        <!--Javascript-->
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

            <?php

                $un="";
                $pw="";
                $ut="";

                if(isset($_POST['btnStaffLogin'])){
                    $un = $_POST['txtUsername'];
                    $pw = $_POST['txtUserpass'];
                    $ut = $_POST['dplUsertype'];

                    if($ut=="Admin"){
                        $sql = "SELECT * FROM tbladmin WHERE adminID='$un' AND adminPassword='$pw'";
                        $result = mysqli_query($conn,$sql);

                        if(mysqli_num_rows($result)==1){
                            unset($_SESSION['username']);
                            $_SESSION['username'] = $un;
                            header("Location:managePatient.php");
                        }else{

                            ?>

                            <script>

                            Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Login Failed!',
                            })

                            </script>

                        <?php

                        }

                    }
                    
                    
                    if($ut=="Doctor"){
                        
                        $sql = "SELECT * FROM tbldoctor WHERE docID='$un' AND docPassword='$pw'";
                        $result = mysqli_query($conn,$sql);

                        if(mysqli_num_rows($result)==1){
                            unset($_SESSION['username']);
                            $_SESSION['username'] = $un;
                            header("Location:doctorpanel.php");
                        }else{

                            ?>

                            <script>

                            Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Login Failed!',
                            })

                            </script>

                        <?php


                        }

                    }
                }


            ?>


            <div class="mainploginmenu">
                <div class="mainplogin">
                    <div class="titleplogin">Hospital Staff Login</div>
                    <form action="#" method="post">
                        <div class="field">
                            <input type="text" required name="txtUsername">
                            <label>User ID</label>
                        </div>
                        <div class="field">
                            <input type="password" required name="txtUserpass">
                            <label>Password</label>
                        </div>

                        <div class="field">
                            <select class="cmbStafflogin" name="dplUsertype">
                                <option value="Doctor">Doctor</option>
                                <option value="Admin">Administrator</option>
                            </select>
                        </div>

                        <div class="field">
                            <input type="submit" class="btnPlogin" name="btnStaffLogin" value="Login">
                        </div>
                    </form>
                </div>
            </div>




            
            <footer class="stafflogin-footer">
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