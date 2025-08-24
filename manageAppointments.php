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
                        <a href="manageAppointments.php" class="active"><span class="las la-calendar-check"></span>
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

                    Manage Appointments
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
                                <h3>Appointments</h3>

                                <button type="submit" class="btn btn-info" onclick="refresh();">Refresh</button>

                                </span></button>
                            </div>


                            <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%">
                                        <thread>
                                            <tr>
                                                <td>Appointment ID</td>
                                                <td>Name</td>
                                                <td>Date</td>
                                                <td>Time</td>
                                                <td>Department</td>
                                                <td>Doctor</td>
                                                <td>Patient</td>
                                                <td>Branch</td>
                                                <td>Availability</td>
                                            </tr>
                                        </thread>

                                        <tbody>
                                        
                                        <?php

                                            $sql = "SELECT * FROM tblappointment";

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
                                <h3>Manage Appointments</h3>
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

                    $appid = $_POST['txtEnter'];
                    $checked = true;

                    if($user != ""){
                
                        $sql = "SELECT * FROM tblappointment WHERE appID='$appid'";
        
                        $result = mysqli_query($conn,$sql);
        
                        if(mysqli_num_rows($result)==0){
                            $checked = false;
                        }
        
                        
                    }



                    $sql = "DELETE FROM tblappointment WHERE appID='$appid'";




                    if(mysqli_query($conn,$sql) && $appid !="" && $checked){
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
                        <label for="recipient-name" class="col-form-label">Appointment Name:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtAppUsername2" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Patient Username:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtAppPatientusername" required>
                    </div>

                    
                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Appointment Date:</label>
                        <input type="date" name="appDate" required>
                    </div>

                    <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Appointment Time:</label>
                        <input type="time" name="appTime" required>
                    </div>

                    <div class="pinput-box mb-3">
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


                    <div class="pinput-box mb-3">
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

                    <div class="pinput-box mb-3">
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

                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="btnAddpatient">Add New Appointment</button>
                    </form>
                </div>
                </div>
            </div>
            </div>


            <?Php

            if(isset($_POST['btnAddpatient'])){

                $appName = $_POST['txtAppUsername2'];
                $appPatient = $_POST['txtAppPatientusername'];
                $appDate = date('Y-m-d', strtotime($_POST['appDate']));
                $appTime = date('H:i:sa',strtotime($_POST['appTime']));
                $depID = $_POST['dplDep'];
                $doc = $_POST['dplDoc'];
                $branch = $_POST['dplBranch'];
                $avail = "pending";


                $sql = "INSERT INTO `tblappointment`(`appName`, `appDate`, `appTime`, `depID`, `docID`, `patUsername`, `branID`, `appAvailability`) VALUES ('$appName','$appDate','$appTime','$depID','$doc','$appPatient','$branch','pending')";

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

                        $appName = "";
                        $appPatient = "";
                        $appDate = "";
                        $appTime = "";
                        $depID = "";
                        $doc = "";
                        $branch = "";
                        $appid ="";
                        $depName1 ="";
                        $docName1 = "";
                        $branchName1 = "";
                    
                        if(isset($_POST['txtEnter'])){

                            $appID = $_POST['txtEnter'];
                            $checked = true;

                            $sql = "SELECT * FROM tblappointment WHERE appID='$appID'";

                            $result = mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result)>0){
                                
                                $row = mysqli_fetch_row($result);

                                $appid = "$row[0]";
                                $appName = "$row[1]";
                                $appPatient = "$row[6]";
                                $appDate = "$row[2]";
                                $appTime = "$row[3]";
                                $depID = "$row[4]";
                                $doc = "$row[5]";
                                $branch = "$row[7]";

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

                            $sql = "SELECT tblappointment.appID, tbldepartment.depName FROM tblappointment INNER JOIN tbldepartment ON tblappointment.depID = tbldepartment.depID WHERE tblappointment.depID=$depID";

                            $result = mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result)>0){

                                $row = mysqli_fetch_row($result);

                                $depName1 = $row[1];
                            }


                            $sql = "SELECT tblappointment.appID, tbldoctor.docFullname FROM tblappointment INNER JOIN tbldoctor ON tblappointment.docID = tbldoctor.docID WHERE tblappointment.docID='$doc'";

                            $result = mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result)>0){

                                $row = mysqli_fetch_row($result);

                                $docName = $row[1];
                            }

                            $sql = "SELECT tblappointment.appID, tblbranch.branName FROM tblappointment INNER JOIN tblbranch ON tblappointment.branID = tblbranch.branID WHERE tblappointment.branID=$branch";

                            $result = mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result)>0){

                                $row = mysqli_fetch_row($result);

                                $branchName1 = $row[1];
                            }



                        }
                            
                    }

                    if(isset($_POST['btnUpdate'])){
                            
                        $appName = $_POST['txtappname2'];
                        $appPatient = $_POST['txtappusername2'];
                        $appDate = date('Y-m-d', strtotime($_POST['appDate']));
                        $appTime = date('H:i:sa',strtotime($_POST['appTime']));
                        $depID = $_POST['dplDep'];
                        $doc = $_POST['dplDoc'];
                        $branch = $_POST['dplBranch'];
                        $appid = $_POST['txtappID2'];

                        $sql = "UPDATE `tblappointment` SET `appID`='$appid',`appName`='$appName',`appDate`='$appDate',`appTime`='$appTime',`depID`='$depID',`docID`='$doc',`patUsername`='$appPatient',`branID`='$branch' WHERE appID='$appid'";

                        if(mysqli_query($conn,$sql) && $appid!=""){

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
                                <span class="details">Appointment ID</span>
                                <input type="text" placeholder="" name="txtappID2" value="<?php if(isset($_POST['btnSearch'])) echo $appid ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Appointment Name</span>
                                <input type="text" placeholder="" name="txtappname2" value="<?php if(isset($_POST['btnSearch'])) echo $appName ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Patient Username</span>
                                <input type="text" placeholder="Enter your username" name="txtappusername2" value="<?php if(isset($_POST['btnSearch'])) echo $appPatient ?>">
                            </div>


                            <div class="pinput-date pinput-box">
                                <span class="details">Apointment Date</span>
                                <input type="date" name="appDate" value="<?php if(isset($_POST['btnSearch'])) echo $appDate ?>">
                            </div>

                            <div class="pinput-date pinput-box">
                                <span class="details">Appointment Time</span>
                                <input type="time" name="appTime" value="<?php if(isset($_POST['btnSearch'])) echo $appTime ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Choose Department</span>

                            
                                <select class="selectapp" name="dplDep">
                                    <option value=""><?php if(isset($_POST['btnSearch'])) echo $depName1 ?></option>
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
                                    <option value=""><?php if(isset($_POST['btnSearch'])) echo $docName ?></option>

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
                                    <option value=""><?php if(isset($_POST['btnSearch'])) echo $branchName1 ?></option>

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


                        </div>

                        

                        <button type="submit" class="btn btn-success" name="btnUpdate">Update</button>
                        <button type="submit" class="btn btn-warning" name="btnConfirm">Confirm</button>
                        <button type="submit" class="btn btn-danger" name="btnCancel">Cancel</button>
                    </form>
                </div>
            </div>


            <?php

                function refresh(){
                    header("Location:managePatient.php");
                }

                

                if(isset($_POST['btnConfirm'])){
                    $appid = $_POST['txtappID2'];

                    $sql = "UPDATE `tblappointment` SET `appAvailability`='Confirm' WHERE appID='$appid'";

                    if(mysqli_query($conn,$sql) && $appid!=""){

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

                if(isset($_POST['btnCancel'])){
                    $appid = $_POST['txtappID2'];

                    $sql = "UPDATE `tblappointment` SET `appAvailability`='Cancel' WHERE appID='$appid'";

                    if(mysqli_query($conn,$sql) && $appid!=""){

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

            
            
            
            
            


    </body>




</html>