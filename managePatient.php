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

}
?>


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
                        <a href="managePatient.php" class="active"><span class="las la-user-injured"></span>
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
                        <a href="manageInquiries.php"><span class="las la-question-circle"></span>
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

                    Patient Accounts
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
                                <h3>Patients</h3>

                                <button type="submit" class="btn btn-info" onclick="refresh();">Refresh</button>

                                </span></button>
                            </div>


                            <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%">
                                        <thread>
                                            <tr>
                                                <td>Patient Username</td>
                                                <td>Patient Name</td>
                                                <td>Patient Password</td>
                                                <td>Patient Gender</td>
                                                <td>Patient Birthdate</td>
                                                <td>Patient Email</td>
                                                <td>Patient Contact No</td>
                                                <td>Patient Address</td>
                                            </tr>
                                        </thread>

                                        <tbody>
                                        
                                        <?php

                                            $sql = "SELECT * FROM tblpatient";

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
                                                <td><?php echo $row[4]; ?></td>
                                                <td><?php echo $row[5]; ?></td>
                                                <td><?php echo $row[6]; ?></td>
                                                <td><?php echo $row[7]; ?></td>
                                                <td><?php echo $row[8]; ?></td>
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
                                <h3>Manage Accounts</h3>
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

                    $user = $_POST['txtEnter'];
                    $checked = true;

                    if($user != ""){
                
                        $sql = "SELECT * FROM tblpatient WHERE patUsername='$user'";
        
                        $result = mysqli_query($conn,$sql);
        
                        if(mysqli_num_rows($result)==0){
                            $checked = false;
                        }
        
                        
                    }



                    $sql = "DELETE FROM tblpatient WHERE patUsername='$user'";




                    if(mysqli_query($conn,$sql) && $user !="" && $checked){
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
                        <label for="recipient-name" class="col-form-label">Patient Username:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtPatientUsername2" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Fullname:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtPatientFullname2" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Password:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtPatientPassword2" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Email:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtPatientEmail2" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Contact Number:</label>
                        <input type="number" class="form-control" id="recipient-name" required name="txtPatientContactNumber2">
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Address:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtPatientAddress2" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Birthdate:</label>
                        <input type="date" name="dateBirthdate" required>
                    </div>

                    <div class="pgender-details">
                            <input type="radio" name="flexRadioDefault" id="dot-1" value="Male">
                            <input type="radio" name="flexRadioDefault" id="dot-2" value="Female">
                            <input type="radio" name="flexRadioDefault" id="dot-3" value="Other">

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

                    


                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="btnAddpatient">Add New Patient</button>
                    </form>
                </div>
                </div>
            </div>
            </div>


            <?Php

            if(isset($_POST['btnAddpatient'])){

                $fullName = $_POST['txtPatientFullname2'];
                $userName = $_POST['txtPatientUsername2'];
                $email = $_POST['txtPatientEmail2'];
                $phoneNumber = $_POST['txtPatientContactNumber2'];
                $password = $_POST['txtPatientPassword2'];
                $address = $_POST['txtPatientAddress2'];
                $bdate = date('Y-m-d', strtotime($_POST['dateBirthdate']));
                $userid = 3;
                $gender = $_POST['flexRadioDefault'];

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

            ?>


            <?php

                    if(isset($_POST['btnSearch'])){

                        $fullName2 = "";
                        $userName2 = "";
                        $email2 = "";
                        $phoneNumber2 = "";
                        $password2 = "";
                        $address2 = "";
                        $bdate2 = "";
                        $gender2 = "";
                    
                        if(isset($_POST['txtEnter'])){

                            $user = $_POST['txtEnter'];
                            $checked = true;

                            $sql = "SELECT * FROM tblpatient WHERE patUsername='$user'";

                            $result = mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result)>0){
                                
                                $row = mysqli_fetch_row($result);

                                    $fullName2 = $row[1];
                                    $userName2 = $row[0];
                                    $email2 = $row[6];
                                    $phoneNumber2 = $row[7];
                                    $password2 = $row[2];
                                    $address2 = $row[8];
                                    $bdate2 = $row[5];
                                    $gender2 = $row[4];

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
                            
                        $fullName2 = $_POST['txtFullname3'];
                        $userName2 = $_POST['txtUsername3'];
                        $email2 = $_POST['txtEmail3'];
                        $phoneNumber2 = $_POST['txtPhoneNumber3'];
                        $password2 = $_POST['txtPassword3'];
                        $address2 = $_POST['txtAddress3'];
                        $bdate2 = date('Y-m-d', strtotime($_POST['dateBirthdate3']));
                        $gender2 = $_POST['gender'];

                        $sql = "UPDATE tblpatient SET patFullname='$fullName2',patPassword='$password2',patGender='$gender2',patBirthdate='$bdate2',patEmail='$email2',patContactnumber='$phoneNumber2',patAddress='$address2' WHERE patUsername='$userName2'";

                        if(mysqli_query($conn,$sql) && $userName2!=""){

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
                                <span class="details">Full Name</span>
                                <input type="text" placeholder="Enter your name" name="txtFullname3" value="<?php if(isset($_POST['btnSearch'])) echo $fullName2 ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Username</span>
                                <input type="text" placeholder="Enter your username" name="txtUsername3" value="<?php if(isset($_POST['btnSearch'])) echo $userName2 ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Email</span>
                                <input type="email" placeholder="Enter your email" name="txtEmail3" value="<?php if(isset($_POST['btnSearch'])) echo $email2 ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Phone Number</span>
                                <input type="number" placeholder="Enter your contact number" name="txtPhoneNumber3" value="<?php if(isset($_POST['btnSearch'])) echo $phoneNumber2 ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Password</span>
                                <input type="password" placeholder="Enter your password" name="txtPassword3" value="<?php if(isset($_POST['btnSearch'])) echo $password2 ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Address</span>
                                <input type="text" placeholder="Enter your address" name="txtAddress3" value="<?php if(isset($_POST['btnSearch'])) echo $address2 ?>">
                            </div>

                            <div class="pinput-date pinput-box">
                                <span class="details">Birth Date</span>
                                <input type="date" name="dateBirthdate3" value="<?php if(isset($_POST['btnSearch'])) echo $bdate2 ?>">
                            </div>
                        </div>

                        <div class="pgender-details">
                            <input type="radio" name="gender" id="dot-1" value="Male" <?php if(isset($_POST['btnSearch']) && $gender2=="Male") echo 'checked' ?>>
                            <input type="radio" name="gender" id="dot-2" value="Female" <?php if(isset($_POST['btnSearch']) && $gender2=="Female") echo 'checked' ?>>
                            <input type="radio" name="gender" id="dot-3" value="Other" <?php if(isset($_POST['btnSearch']) && $gender2=="Other") echo 'checked' ?>>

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