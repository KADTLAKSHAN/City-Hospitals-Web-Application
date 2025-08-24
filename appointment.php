<!DOCTYPE html>
<?php include('DB_Operations.php'); ?>
<html>

    <head>

        <title>City Hospital | Leading Private Hospital in Sri Lanka</title>

        <!--CSS sheet-->
        <link rel="stylesheet" href="CSS/style.css">
        <link rel="stylesheet" href="CSS/appointment.css">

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


            <div class="mainpregistermenu">
            <div class="container">
                    <div class="pregistertitle">Book An Appointment</div>
                    <form action="<?Php $_SERVER['PHP_SELF']; ?>" method="post">
                        <div class="puser-details">

                        
                            <div class="pinput-box">
                                <span class="details">Choose Department</span>

                            
                                <select class="selectapp" name="dplDep">
                                    <option value="">Choose Department</option>
                                <?php
                                    $sql = "SELECT depID,depName FROM tbldepartment";
                                    $result = mysqli_query($conn,$sql);
                                if(mysqli_num_rows($result)>0){
                                    while($row = mysqli_fetch_row($result)){
                                        $depID = $row[0];
                                        $depName = $row[1];
                                    
                                ?>  
                                    <option value="<?php echo $depID; ?>"><?php echo $depName; ?></option>
                                <?php
                                    }
                                }
                                ?>
                                
                                </select>
                                

                            </div>

                            <div class="pinput-box">
                                <span class="details">Select Doctor</span>
                        

                                <select class="selectapp" name="dplDoc">
                                    <option value="">Select Doctor</option>

                                    <?php

                                    $sql = "SELECT docID,docFullname FROM tbldoctor";
                                    $result = mysqli_query($conn,$sql);
                                if(mysqli_num_rows($result)>0){
                                    while($row = mysqli_fetch_row($result)){
                                        $docID = $row[0];
                                        $docName = $row[1];
                                    
                                ?>  
                                    <option value="<?php echo $docID; ?>"><?php echo $docName; ?></option>
                                    <?php
                                    }
                                }
                                ?>
                                </select>


                            </div>

                            <div class="pinput-box">
                                <span class="details">Select Branch</span>


                                <select class="selectapp" name="dplBranch">
                                    <option value="">Select Branch</option>

                                    <?php
                                    
                                    $sql = "SELECT branID,branName FROM tblbranch";
                                    $result = mysqli_query($conn,$sql);
                                if(mysqli_num_rows($result)>0){
                                    while($row = mysqli_fetch_row($result)){
                                        $branchID = $row[0];
                                        $branchName = $row[1];
                                    
                                ?>  
                                    <option value="<?php echo $branchID ?>"><?php echo $branchName ?></option>

                                    <?php
                                    }
                                }
                                ?>
                                </select>


                            </div>

                            <div class="pinput-box">
                                <span class="details">Username</span>
                                <input type="text" placeholder="Enter your name" required name="txtUsername">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Patient name</span>
                                <input type="text" placeholder="Enter patient name" required name="txtPatientName">
                            </div>

                            <div class="pinput-date pinput-box">
                                <span class="details">Date</span>
                                <input type="date" required name="dateApp">
                            </div>

                            <div class="pinput-time pinput-box">
                                <span class="details">Time</span>
                                <input type="time" required name="timeApp">
                            </div>
                        </div>


                        <div class="pregisterbutton">
                            <input type="submit" value="Make An Appointment" name="btnApp">
                        </div>
                    </form>
                </div>
            </div>



            <footer class="appointmentfooter">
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

            if(isset($_POST['btnApp'])){
                $checked = true;

                $depID = $_POST['dplDep'];
                $docID = $_POST['dplDoc'];
                $branchID = $_POST['dplBranch'];
                $username = $_POST['txtUsername'];
                $patientName = $_POST['txtPatientName'];
                $appdate = date('Y-m-d', strtotime($_POST['dateApp']));
                $apptime = date('H:i:sa',strtotime($_POST['timeApp']));

                if($username != ""){
                
                    $sql = "SELECT * FROM tblpatient WHERE patUsername='$username'";
    
                    $result = mysqli_query($conn,$sql);
    
                    if(mysqli_num_rows($result)==0){
                        $checked = false;
    
                        ?>
                            <script>
    
                                    Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Username not found!',
                                    })
    
                            </script>
    
                        <?php
    
                    }
    
                    
                }

                if($checked){

                    $sql = "INSERT INTO tblappointment(`appName`, `appDate`, `appTime`, `depID`, `docID`, `patUsername`, `branID`, `appAvailability`) VALUES ('$patientName','$appdate','$apptime','$depID','$docID','$username','$branchID','Pending')";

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
                        ?>

                        <script>
                        
                        Swal.fire({
                                    icon: 'error',
                                    title: 'Oops...',
                                    text: 'Records not inserted!',
                                    })

                        </script>


                        <?php
                    }
                }


            }




        ?>




    </body>



</html>