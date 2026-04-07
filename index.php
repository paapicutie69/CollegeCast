<?php 
    require_once("admin/inc/config.php");

    $fetchingElections = mysqli_query($db, "SELECT * FROM elections") OR die(mysqli_error($db));
    while($data = mysqli_fetch_assoc($fetchingElections))
    {
        $stating_date = $data['starting_date'];
        $ending_date = $data['ending_date'];
        $curr_date = date("Y-m-d");
        $election_id = $data['id'];
        $status = $data['status'];

        // Active = Expire = Ending Date
        // InActive = Active = Starting Date

        if($status == "Active")
        {
            $date1=date_create($curr_date);
            $date2=date_create($ending_date);
            $diff=date_diff($date1,$date2);
            
            if((int)$diff->format("%R%a") < 0)
            {
                // Update! 
                mysqli_query($db, "UPDATE elections SET status = 'Expired' WHERE id = '". $election_id ."'") OR die(mysqli_error($db));
            }
        }else if($status == "InActive")
        {
            $date1=date_create($curr_date);
            $date2=date_create($stating_date);
            $diff=date_diff($date1,$date2);
            

            if((int)$diff->format("%R%a") <= 0)
            {
                // Update! 
                mysqli_query($db, "UPDATE elections SET status = 'Active' WHERE id = '". $election_id ."'") OR die(mysqli_error($db));
            }
        }
        

    }
?>


<!DOCTYPE html>
<html>
<head>
	<title>Login - Online Voting System</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
	<div class="container h-100">
		<div class="d-flex justify-content-center h-100">
			<div class="user_card">
				<div class="d-flex justify-content-center">
					<div class="brand_logo_container">
						<img src="assets/images/logo.gif" class="brand_logo" alt="Logo">
					</div>
				</div>

                <?php 
                    if(isset($_GET['sign-up']))
                    {
                ?>
                        <div class="d-flex justify-content-center form_container">
                            <form method="POST" id="signup-form">
                                <div class="input-group mb-3">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" name="su_username" class="form-control input_user" placeholder="Username" required />
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="email" name="su_email" class="form-control input_user" placeholder="Email" required />
                                </div>
                                <div class="input-group mb-2">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    </div>
                                    <input type="text" name="su_contact_no" class="form-control input_pass" placeholder="PR Number/ID Number" required />
                                </div>
                                <div class="input-group mb-2">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    </div>
                                    <input type="password" name="su_password" id="su_password" class="form-control input_pass" placeholder="Password" required />

                                </div>     
                                <div class="input-group mb-2">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    </div>
                                    <input type="password" name="su_retype_password" class="form-control input_pass" placeholder="Retype Password" required />
                                </div>
                                
                                    <div class="d-flex justify-content-center mt-3 login_container">
                            <button type="submit" name="sign_up_btn" class="btn login_btn">Sign Up</button>
                        </div>
                            </form>
                        </div>
                
                        <div class="mt-4">
                            <div class="d-flex justify-content-center links text-white">
                                Already Created Account? <a href="index.php" class="ml-2 text-white">Sign In</a>
                            </div>
                        </div>
                <?php
                    }else {
                ?>
                        <div class="d-flex justify-content-center form_container">
                            <form method="POST">
                                <div class="input-group mb-3">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" name="contact_no" class="form-control input_user" placeholder="PR Number/ID Number" required />
                                </div>
                                <div class="input-group mb-2">
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                    </div>
                                    <input type="password" name="password" class="form-control input_pass" placeholder="Password" required />
                                </div>
                                    <div class="d-flex justify-content-center mt-3 login_container">
                            <button type="submit" name="loginBtn" class="btn login_btn">Login</button>
                        </div>
                            </form>   
                        </div>
                
                        <div class="mt-4">
                            <div class="d-flex justify-content-center links text-white">
                                Don't have an account? <a href="?sign-up=1" class="ml-2 text-white">Sign Up</a>
                            </div>
                            
                        </div>
                <?php
                    }
                    
                ?>

                <?php 
                    if(isset($_GET['registered']))
                    {
                ?>
                        <span class="bg-white text-success text-center my-3"> Your account has been created successfully! </span>
                <?php
                    }else if(isset($_GET['Exist'])) {
                ?>
                        <span class="bg-white text-danger text-center my-3"> This PR-number or Email already exist  </span>
                <?php
                    }else if(isset($_GET['invalid'])) {
                ?>
                        <span class="bg-white text-danger text-center my-3"> Passwords mismatched, please try again! </span>
                <?php
                    }else if(isset($_GET['not_registered'])) {
                ?>
                        <span class="bg-white text-warning text-center my-3"> Sorry, you are not registered! </span>
                <?php
                    }else if(isset($_GET['invalid_access'])) {
                ?>
                        <span class="bg-white text-danger text-center my-3"> Invalid username or password! </span>
                <?php
                    }
                ?>
                       
			</div>
		</div>
	</div>

    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>
</html>


<?php 
    require("admin/inc/config.php");

    if(isset($_POST['sign_up_btn'])) {
        $su_username = trim($_POST['su_username']);
        $su_email = trim($_POST['su_email']);
        $su_contact_no = trim($_POST['su_contact_no']);
        $su_password = $_POST['su_password'];
        $su_retype_password = $_POST['su_retype_password'];
        $user_role = "Voter";

        $checkStmt = mysqli_prepare($db, "SELECT id FROM users WHERE contact_no = ? OR email = ?");
        mysqli_stmt_bind_param($checkStmt, "ss", $su_contact_no, $su_email);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if(mysqli_stmt_num_rows($checkStmt) > 0)
        {
            mysqli_stmt_close($checkStmt);
            ?>
            <script> location.assign("index.php?sign-up=1&Exist=1"); </script>
            <?php
        }
        else
        {
            mysqli_stmt_close($checkStmt);

            if($su_password === $su_retype_password ) {
                $hashed_password = password_hash($su_password, PASSWORD_DEFAULT);
                $insertStmt = mysqli_prepare($db, "INSERT INTO users(username, email, contact_no, password, user_role) VALUES(?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($insertStmt, "sssss", $su_username, $su_email, $su_contact_no, $hashed_password, $user_role);
                mysqli_stmt_execute($insertStmt);
                mysqli_stmt_close($insertStmt);
                ?>
                <script> location.assign("index.php?sign-up=1&registered=1"); </script>
                <?php
            }
            else
            {
                ?>
                <script> location.assign("index.php?sign-up=1&invalid=1"); </script>
                <?php
            }
        }
    }
    else if(isset($_POST['loginBtn']))
    {
        $contact_no = trim($_POST['contact_no']);
        $password = $_POST['password'];

        $fetchingData = mysqli_prepare($db, "SELECT id, user_role, username, contact_no, password FROM users WHERE contact_no = ? LIMIT 1");
        mysqli_stmt_bind_param($fetchingData, "s", $contact_no);
        mysqli_stmt_execute($fetchingData);
        $result = mysqli_stmt_get_result($fetchingData);

        if($result && mysqli_num_rows($result) > 0)
        {
            $data = mysqli_fetch_assoc($result);
            $storedPassword = $data['password'];

            $isValidPassword = password_verify($password, $storedPassword);
            $isLegacySha1Password = sha1($password) === $storedPassword;

            if($contact_no === $data['contact_no'] && ($isValidPassword || $isLegacySha1Password))
            {
                if($isLegacySha1Password)
                {
                    $upgradedHash = password_hash($password, PASSWORD_DEFAULT);
                    $updateStmt = mysqli_prepare($db, "UPDATE users SET password = ? WHERE id = ?");
                    mysqli_stmt_bind_param($updateStmt, "si", $upgradedHash, $data['id']);
                    mysqli_stmt_execute($updateStmt);
                    mysqli_stmt_close($updateStmt);
                }

                session_start();
                $_SESSION['user_role'] = $data['user_role'];
                $_SESSION['username'] = $data['username'];
                $_SESSION['user_id'] = $data['id'];

                if($data['user_role'] == "Admin")
                {
                    $_SESSION['key'] = "AdminKey";
            ?>
                    <script> location.assign("admin/index.php?homepage=1"); </script>
            <?php
                }else {
                    $_SESSION['key'] = "VotersKey";
            ?>
                    <script> location.assign("voters/index.php"); </script>
            <?php
                }

            }else {
        ?>
                <script> location.assign("index.php?invalid_access=1"); </script>
        <?php
            }


        }else {
    ?>
            <script> location.assign("index.php?not_registered=1"); </script>
    <?php

        }

        mysqli_stmt_close($fetchingData);
    }

?>
<script>
    // Function to validate password format
    function validatePassword() {
        var passwordInput = document.getElementById('su_password');
        var password = passwordInput.value.trim();

        // Regular expression to match exactly 9 digits
        var passwordRegex = /^\d{9}$/;

        if (!passwordRegex.test(password)) {
            alert('Password must be exactly 9 digits.');
            passwordInput.value = '';
            passwordInput.focus();
            return false;
        }

        return true;
    }

    // Attach the validation function to the form submission
    var signupForm = document.getElementById('signup-form');
    if (signupForm) {
        signupForm.addEventListener('submit', function(event) {
            if (!validatePassword()) {
                event.preventDefault(); // Prevent form submission if validation fails
            }
        });
    }
</script>
