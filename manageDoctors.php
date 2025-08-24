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
        <link rel="stylesheet" href="CSS/appointment.css">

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
                        <a href="manageDoctors.php" class="active"><span class="las la-stethoscope"></span>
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
                        <a href=""><span class="las la-question-circle"></span>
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

                    Doctors Accounts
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
                                <h3>Doctors</h3>

                                <button type="submit" class="btn btn-info" onclick="refresh();">Refresh</button>

                                </span></button>
                            </div>


                            <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%">
                                        <thread>
                                            <tr>
                                                <td>DOC ID</td>
                                                <td>Doctor Name</td>
                                                <td>Doctor Password</td>
                                                <td>Doctor Speciality</td>
                                                <td>Doctor Email</td>
                                                <td>Doctor Contact No.</td>
                                                <td>Doctor Address</td>
                                                <td>Doctor Birthdate</td>
                                                <td>Doctor Department</td>
                                            </tr>
                                        </thread>

                                        <tbody>
                                        
                                        <?php

                                            $sql = "SELECT * FROM tbldoctor";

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
                                                <td><?php echo $row[5]; ?></td>
                                                <td><?php echo $row[6]; ?></td>
                                                <td><?php echo $row[7]; ?></td>
                                                <td><?php echo $row[8]; ?></td>
                                                <td><?php echo $row[9]; ?></td>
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
                
                        $sql = "SELECT * FROM tbldoctor WHERE docID='$user'";
        
                        $result = mysqli_query($conn,$sql);
        
                        if(mysqli_num_rows($result)==0){
                            $checked = false;
                        }
        
                        
                    }



                    $sql = "DELETE FROM tbldoctor WHERE docID='$user'";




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

                        header('Location:manageDoctors.php');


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
                        <label for="recipient-name" class="col-form-label">Doctor ID:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtdoctorid" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Doctor Fullname:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtdoctorfullname" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Doctor Password:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtdoctorpassword" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Doctor Speciality:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtdoctorspeciality" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Doctor Email:</label>
                        <input type="email" class="form-control" id="recipient-name" required name="txtdoctoremail" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Doctor Contact Number:</label>
                        <input type="number" class="form-control" id="recipient-name" name="txtdoctorconnumber" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Doctor Address:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtdoctoraddress" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Doctor Birthdate:</label>
                        <input type="date" name="dateBirthdate" required>
                    </div>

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


                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="btnAddDoctor">Add New Doctor</button>
                    </form>
                </div>
                </div>
            </div>
            </div>


            <?Php

            if(isset($_POST['btnAddDoctor'])){

                $fullName = $_POST['txtdoctorfullname'];
                $docID = $_POST['txtdoctorid'];
                $email = $_POST['txtdoctoremail'];
                $phoneNumber = $_POST['txtdoctorconnumber'];
                $password = $_POST['txtdoctorpassword'];
                $address = $_POST['txtdoctoraddress'];
                $bdate = date('Y-m-d', strtotime($_POST['dateBirthdate']));
                $userid = 2;
                $specialty = $_POST['txtdoctorspeciality'];
                $depid = $_POST['dplDep'];

                $sql = "INSERT INTO tbldoctor(`docID`, `docFullname`, `docPassword`, `docSpeciality`, `userTypeID`, `docEmail`, `docContactNumber`, `docAddress`, `docBirthdate`, `depID`) VALUES ('$docID','$fullName','$password','$specialty',$userid,'$email','$phoneNumber','$address','$bdate',$depid)";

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

                        $fullName = "";
                        $docID = "";
                        $email = "";
                        $phoneNumber = ""; 
                        $password = "";
                        $address = "";
                        $bdate = "";
                        $specialty = ""; 
                        $depid = "";
                    
                        if(isset($_POST['txtEnter'])){

                            $user = $_POST['txtEnter'];
                            $checked = true;

                            $sql = "SELECT * FROM tbldoctor WHERE docID='$user'";

                            $result = mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result)>0){
                                
                                $row = mysqli_fetch_row($result);

                                $fullName = $row[1];
                                $docID = $row[0];
                                $email = $row[5];
                                $phoneNumber = $row[6]; 
                                $password = $row[2];
                                $address = $row[7];
                                $bdate = $row[8];
                                $specialty = $row[3]; 
                                $depid = $row[9];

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
                            
                        $fullName = $_POST['txtFullname3'];
                        $docID = $_POST['txtUsername3'];
                        $email = $_POST['txtEmail3'];
                        $phoneNumber = $_POST['txtPhoneNumber3'];
                        $password = $_POST['txtPassword3'];
                        $address = $_POST['txtAddress3'];
                        $bdate = date('Y-m-d', strtotime($_POST['dateBirthdate3']));
                        $specialty = $_POST['txtdocspeciality']; 
                        $depid = $_POST['dplDep'];

                        $sql = "UPDATE `tbldoctor` SET `docID`='$docID',`docFullname`='$fullName',`docPassword`='$password',`docSpeciality`='$specialty',`docEmail`='$email',`docContactNumber`='$phoneNumber',`docAddress`='$address',`docBirthdate`='$bdate',`depID`='$depid' WHERE docID='$docID'";

                        if(mysqli_query($conn,$sql) && $docID!=""){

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
                    <div class="pregistertitle">Search and Update</div>
                    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post">
                        <div class="puser-details">
                            <div class="pinput-box">
                                <span class="details">Full Name</span>
                                <input type="text" placeholder="Enter your name" name="txtFullname3" value="<?php if(isset($_POST['btnSearch'])) echo $fullName ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Username</span>
                                <input type="text" placeholder="Enter your username" name="txtUsername3" value="<?php if(isset($_POST['btnSearch'])) echo $docID ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Email</span>
                                <input type="email" placeholder="Enter your email" name="txtEmail3" value="<?php if(isset($_POST['btnSearch'])) echo $email ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Phone Number</span>
                                <input type="number" placeholder="Enter your contact number" name="txtPhoneNumber3" value="<?php if(isset($_POST['btnSearch'])) echo $phoneNumber ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Password</span>
                                <input type="password" placeholder="Enter your password" name="txtPassword3" value="<?php if(isset($_POST['btnSearch'])) echo $password ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Address</span>
                                <input type="text" placeholder="Enter your address" name="txtAddress3" value="<?php if(isset($_POST['btnSearch'])) echo $address ?>">
                            </div>

                            <div class="pinput-date pinput-box">
                                <span class="details">Birth Date</span>
                                <input type="date" name="dateBirthdate3" value="<?php if(isset($_POST['btnSearch'])) echo $bdate ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Speciality</span>
                                <input type="text" placeholder="Enter doctor speciality" name="txtdocspeciality" value="<?php if(isset($_POST['btnSearch'])) echo $specialty ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Choose Department</span>

                            
                                <select class="selectapp" name="dplDep">
                                    <option value="">Departments</option>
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