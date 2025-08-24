<!DOCTYPE html>
<?php include('DB_Operations.php');
session_start(); 

if(isset($_SESSION['username'])){
    $Un = $_SESSION['username'];
}else{
    header("Location: stafflogin.php");
}

if(isset($_POST['btnLogout'])){
    unset($_SESSION['username']);
    header("Location: stafflogin.php");

} ?>


<html>

    <head>

        <title>City Hospital || Administrator</title>
        <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
        <link rel="stylesheet" href="CSS/adminpanelstyle.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-aFq/bzH65dt+w6FI2ooMVUpc+21e0SRygnTpmBvdBgSdnuTN7QbdgL+OapgHtvPp" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.min.js" integrity="sha384-heAjqF+bCxXpCWLa6Zhcp4fu20XoNIA98ecBC1YkdXhszjoejr5y9Q77hIrv8R9i" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <link rel="stylesheet" href="CSS/patientregister.css">
        <script src="JS/myScripts.js"></script>

    </head>



    <body>

        <input type="checkbox" id="nav-toggle">
        <div class="sidebar">
            <div class="sidebar-brand">
                <h2><span class="las la-user-shield"></span><span>City Hospital</span></h2>
            </div>


            <div class="sidebar-menu">

                <ul> 

                    <li>
                        <a href="managePatient.php"><span class="las la-user-injured"></span>
                        <span>Patient Accounts</span></a>
                    </li>

                    <li>
                        <a href="manageDoctors.php"><span class="las la-stethoscope"></span>
                        <span>Doctors Accounts</span></a>
                    </li>

                    <li>
                        <a href="manageAdmins.php"><span class="las la-user-lock"></span>
                        <span>Admin Accounts</span></a>
                    </li>

                    <li>
                        <a href="manageDepartments.php"><span class="las la-hospital-alt"></span>
                        <span>Departments</span></a>
                    </li>

                    <li>
                        <a href="manageBranches.php"><span class="las la-procedures"></span>
                        <span>Branches</span></a>
                    </li>

                    <li>
                        <a href="manageAppointments.php"><span class="las la-calendar-check"></span>
                        <span>Appointments</span></a>
                    </li>

                    <li>
                        <a href=""><span class="las la-vial"></span>
                        <span>Lab Reports</span></a>
                    </li>

                    <li>
                        <a href="manageInquiries.php" class="active"><span class="las la-question-circle"></span>
                        <span>Inquiry</span></a>
                    </li>
                </ul>

            </div>
        </div>

        <div class="main-content">
            <header>
                <h2>
                    <label for="nav-toggle">
                        <span class="las la-bars"></span>
                    </label>

                    Inquiry
                </h2>



                <div class="user-wrapper">
                    <img src="images/shield.png" width="30px" height="30px" alt="">
                    <form method="post">
                        <h4><?php echo $Un; ?></h4>
                        <small>Administrator</small>
                        <button type="submit" class="btn btn-danger btn-sm" name="btnLogout">Logout</button>
                        </form>
                </div>

            </header>



            <main>
                
                <div class="recent-gridPatientM">
                    <div class="project">

                        <div class="card">
                            <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post">

                            <div class="card-header">
                                <h3>Inquiry</h3>

                                <button type="submit" class="btn btn-info" onclick="refresh();">Refresh</button>

                                </span></button>
                            </div>


                            <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%">
                                        <thread>
                                            <tr>
                                                <td>Inquiry ID</td>
                                                <td>Name</td>
                                                <td>Email</td>
                                                <td>Contact</td>
                                                <td>Message</td>
                                                <td>Patient Username</td>
                                            </tr>
                                        </thread>

                                        <tbody>
                                        
                                        <?php

                                            $sql = "SELECT * FROM tblinquiry";

                                            $result = mysqli_query($conn,$sql);
                                            $nRows = mysqli_num_rows($result);

                                        if($nRows>0){

                                        
                                        ?>
                                            <?php
                                                while($row = mysqli_fetch_row($result)){

                                            ?>
                                            <tr>
                                                <td><?php echo $row[0]; ?></td>
                                                <td><?php echo $row[1]; ?></td>
                                                <td><?php echo $row[2]; ?></td>
                                                <td><?php echo $row[3]; ?></td>
                                                <td><?php echo $row[4]; ?></td>
                                                <td><?php echo $row[5]; ?></td>
                                                
                                            </tr>

                                            <?php

                                                }

                                            ?>
                                        </tbody>

                                        <?php
                                        }
                                        ?>

                                    </table>
                                </div>
                            </div>

                            <div class="card-header">
                                <h3>Manage Inquiries</h3>
                                <button type="submit" class="btn btn-primary" name="btnSearch">Search</button>
                                <button type="button" onclick="myFunction()">Hide Search Panel</button>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo">Add</button>
                                <button type="submit" class="btn btn-danger" name="btnDelete">Delete</button>
                                <input type="text" name="txtEnter" placeholder="Type here..">
                            </div>
                            
                            </form>
                        </div>

                    </div>

                </div>


            </main>


        </div>


        <?php

            if(isset($_POST['btnDelete'])){
            
                if(isset($_POST['txtEnter'])){

                    $inqID = $_POST['txtEnter'];
                    $checked = true;

                    if($user != ""){
                
                        $sql = "SELECT * FROM tblinquiry WHERE inqID='$inqID'";
        
                        $result = mysqli_query($conn,$sql);
        
                        if(mysqli_num_rows($result)==0){
                            $checked = false;
                        }
        
                        
                    }



                    $sql = "DELETE FROM tblinquiry WHERE inqID='$inqID'";




                    if(mysqli_query($conn,$sql) && $inqID !="" && $checked){
                        ?>

                            <script>

                                Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'User Record Deleted!',
                                showConfirmButton: false,
                                timer: 1500
                                })


                            </script>
                            
                        <?php

                        header('Location:managePatient.php');


                    }else{

                        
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
                
            }


        ?>



            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Add Record</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Name:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtName3" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Username:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtusername3" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Email:</label>
                        <input type="email" class="form-control" id="recipient-name" name="txtemail3" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Phone Number:</label>
                        <input type="number" class="form-control" id="recipient-name" name="txtNumber3" required>
                    </div>

                    <div class="pinput-box mb-3">
                                <label for="recipient-name" class="col-form-label">Message:</label>
                                <textarea class="inqtextarea form-control" rows="4" cols="50" required name="txtinqMessage3"></textarea>
                        </div>

        


                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="btnAddpatient">Add New Inquiry</button>
                    </form>
                </div>
                </div>
            </div>
            </div>


            <?Php

            if(isset($_POST['btnAddpatient'])){

                $name = $_POST['txtName3'];
                $uName = $_POST['txtusername3'];
                $email = $_POST['txtemail3'];
                $phoneNumber = $_POST['txtNumber3'];
                $message = $_POST['txtinqMessage3'];

                $sql = "INSERT INTO `tblinquiry`(`inqFullname`, `inqEmail`, `inqContactNumber`, `inqMessage`, `patUsername`) VALUES ('$name','$email','$phoneNumber','$message','$uName')";

                if(mysqli_query($conn,$sql)){

                    ?>

                        <script>

                                Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Inqury added - successful.',
                                showConfirmButton: false,
                                timer: 1500
                                })

                        </script>



                    <?php
                }else{
                    echo mysqli_error($conn);
                }


            }

            ?>


            <?php

                    if(isset($_POST['btnSearch'])){

                        $name = "";
                        $uName = "";
                        $email = "";
                        $phoneNumber = "";
                        $message = "";
                        $inqID = "";
                    
                        if(isset($_POST['txtEnter'])){

                            $user = $_POST['txtEnter'];
                            $checked = true;

                            $sql = "SELECT * FROM tblinquiry WHERE inqID='$user'";

                            $result = mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result)>0){
                                
                                $row = mysqli_fetch_row($result);

                                $name = "$row[1]";
                                $uName = "$row[5]";
                                $email = "$row[2]";
                                $phoneNumber = "$row[3]";
                                $message = "$row[4]";
                                $inqID = "$row[0]";

                                    
                            }else{

                                ?>

                                <script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Oops...',
                                        text: 'User Record Not Found!',
                                    })

                                </script>

                                <?php
                            }

                        }
                            
                    }

                    if(isset($_POST['btnUpdate'])){
                            
                        $name = $_POST['txtinqfullname'];
                        $uName = $_POST['txtinqusername'];
                        $email = $_POST['txtinqemail'];
                        $phoneNumber = $_POST['txtinqphonenumber'];
                        $message = $_POST['textMessage'];
                        $inqID = $_POST['txtinqID4'];

                        $sql = "UPDATE `tblinquiry` SET `inqFullname`='$name',`inqEmail`='$email',`inqContactNumber`='$phoneNumber',`inqMessage`='$message',`patUsername`='$uName' WHERE inqID='$inqID'";

                        if(mysqli_query($conn,$sql) && $inqID!=""){

                            ?>

                                <script>

                                Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Records update successful.',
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
                                    text: 'Records Not Update!',
                                    })

                                </script>

                            <?php

                        }
                    }
                        
                       
            ?>



        <div class="mainpregistermenu" id="formrHide">
            <div class="container">
                    <div class="pregistertitle">Search,Update and Delete</div>
                    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
                        <div class="puser-details">
                            <div class="pinput-box">
                                <span class="details">Inq ID</span>
                                <input type="text" placeholder="" name="txtinqID4" value="<?php if(isset($_POST['btnSearch'])) echo $inqID ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Full Name</span>
                                <input type="text" placeholder="" name="txtinqfullname" value="<?php if(isset($_POST['btnSearch'])) echo $name ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Username</span>
                                <input type="text" placeholder="" name="txtinqusername" value="<?php if(isset($_POST['btnSearch'])) echo $uName ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Email</span>
                                <input type="email" placeholder="" name="txtinqemail" value="<?php if(isset($_POST['btnSearch'])) echo $email ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Phone Number</span>
                                <input type="number" placeholder="" name="txtinqphonenumber" value="<?php if(isset($_POST['btnSearch'])) echo $phoneNumber ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Message</span>
                                <input type="text" placeholder="" name="textMessage" value="<?php if(isset($_POST['btnSearch'])) echo $message ?>">
                            </div>
                        </div>


                        <button type="submit" class="btn btn-success" name="btnUpdate">Update</button>
                    </form>
                </div>
            </div>


            <?php

                function refresh(){
                    header("Location:managePatient.php");
                }
                    


            ?>
            
            
            
            


    </body>




</html>