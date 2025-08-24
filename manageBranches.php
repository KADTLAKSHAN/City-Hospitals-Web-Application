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
                        <a href="manageBranches.php" class="active"><span class="las la-procedures"></span>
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

                    Branch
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
                                <h3>Branches</h3>

                                <button type="submit" class="btn btn-info" onclick="refresh();">Refresh</button>

                                </span></button>
                            </div>


                            <div class="card-body">
                                <div class="table-responsive">
                                    <table width="100%">
                                        <thread>
                                            <tr>
                                                <td>Branch ID</td>
                                                <td>Branch Name</td>
                                            </tr>
                                        </thread>

                                        <tbody>
                                        
                                        <?php

                                            $sql = "SELECT * FROM tblbranch";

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
                                <h3>Manage Branches</h3>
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

                    $bran = $_POST['txtEnter'];
                    $checked = true;

                    if($bran != ""){
                
                        $sql = "SELECT * FROM tblbranch WHERE branID=$bran";
        
                        $result = mysqli_query($conn,$sql);
        
                        if(mysqli_num_rows($result)==0){
                            $checked = false;
                        }
        
                        
                    }



                    $sql = "DELETE FROM tblbranch WHERE branID='$bran'";




                    if(mysqli_query($conn,$sql) && $bran!="" && $checked){
                        ?>

                            <script>

                                Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Branch Record Deleted!',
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
                                        text: 'Branch not found!',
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
                        <label for="recipient-name" class="col-form-label">Branch Name:</label>
                        <input type="text" class="form-control" id="recipient-name" name="txtbranname" required>
                    </div>


                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="btnAddpatient">Add New Branch</button>
                    </form>
                </div>
                </div>
            </div>
            </div>


            <?Php

            if(isset($_POST['btnAddpatient'])){

                $branName = $_POST['txtbranname'];

                $sql = "INSERT INTO `tblbranch`(`branName`) VALUES ('$branName')";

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

                        $branID= "";
                        $branName = "";
                    
                        if(isset($_POST['txtEnter'])){

                            $branID = $_POST['txtEnter'];
                            $checked = true;

                            $sql = "SELECT * FROM tblbranch WHERE branID='$branID'";

                            $result = mysqli_query($conn,$sql);

                            if(mysqli_num_rows($result)>0){
                                
                                $row = mysqli_fetch_row($result);

                                    $branID = $row[0];
                                    $branName = $row[1];
                                    
                            }else{

                                ?>

                                <script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Oops...',
                                        text: 'Branch Record Not Found!',
                                    })

                                </script>

                                <?php
                            }

                        }
                            
                    }

                    if(isset($_POST['btnUpdate'])){
                            
                        $branID = $_POST['txtbranID2'];
                        $branName = $_POST['txtbranname2'];


                        $sql = "UPDATE `tblbranch` SET `branID`=$branID,`branName`='$branName' WHERE branID='$branID'";

                        if(mysqli_query($conn,$sql) && $branID !=""){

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
                                <span class="details">Department ID</span>
                                <input type="text" placeholder="Enter Department ID" name="txtbranID2" value="<?php if(isset($_POST['btnSearch'])) echo $branID ?>">
                            </div>

                            <div class="pinput-box">
                                <span class="details">Department Name</span>
                                <input type="text" placeholder="Enter Department Name" name="txtbranname2" value="<?php if(isset($_POST['btnSearch'])) echo $branName ?>">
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