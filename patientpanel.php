<!DOCTYPE html>
<?php include('DB_Operations.php'); 
      session_start();


      if(isset($_SESSION['username'])){
            $Un = $_SESSION['username'];
      }else{
            header("Location: patientlogin.php");
      }

      if(isset($_POST['btnLogout'])){
            unset($_SESSION['username']);
            header("Location: patientlogin.php");

      }
?>


<html>

    <head>

        <title>City Hospital || Patient</title>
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
                        <span>Patient</span></a>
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

                    Welcome to City Hospital!
                </h2>



                <div class="user-wrapper">
                    <img src="images/shield.png" width="30px" height="30px" alt="">
                    <div>
                        <form method="post">
                        <h4 class="loginFont"><?php echo $Un; ?></h4>
                        <small>Patient</small>
                        <button type="submit" class="btn btn-danger btn-sm" name="btnLogout">Logout</button>
                        </form>
                    </div>
                </div>

            </header>



            <main>
                
                <div class="recent-gridPatientM">
                    <div class="project">

                        <div class="card">
                            <form action="<?php echo $_SERVER['PHP_SELF']?>" method="post">

                            <div class="card-header">
                                <h3>Your appointments</h3>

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

                                            $sql = "SELECT * FROM tblappointment WHERE patUsername='$Un'";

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
                            
                            </form>
                        </div>

                    </div>

                </div>


            </main>


        </div>


            

    </body>




</html>