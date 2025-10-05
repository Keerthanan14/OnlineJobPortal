<?php
include"config/database.php";
// Start the session
session_start();


// Handle login 
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST["login"]) ){
    $username = $_POST['uname'];
    $password = $_POST['psw'];

    
    $sql_sk = "SELECT * FROM seeker WHERE Username = '{$_POST["uname"]}'";
    $sql_st = "SELECT * FROM staff WHERE Username = '{$_POST["uname"]}'";
    $sql_rc = "SELECT * FROM recruiter WHERE Username = '{$_POST["uname"]}'";
    
    
        $result = $db->query($sql_sk);
        if($result->num_rows>0)
        {
            $row = $result->fetch_assoc();
            // Verify password
            if(password_verify($password,$row["Password"])){
                $_SESSION["SeekerID"] = $row["Seeker_ID"];
                $_SESSION["Username"] = $row["Username"];
                $_SESSION['Role'] = 'Seeker';
                $_SESSION['img'] = $row["Img"];
                header("Location:index.php");
                exit;
            } else {
                echo "<script>
                        window.location.href='login.php';
                        alert('Invalid Username or Password!');
                     </script>";
            }
        }
    
        $result = $db->query($sql_rc);
        if($result->num_rows>0)
        {
            $row = $result->fetch_assoc();
            // Verify password
            if(password_verify($password,$row["Password"])){
                $_SESSION["RecruiterID"] = $row["Recruiter_ID"];
                $_SESSION["Username"] = $row["Username"];
                $_SESSION['Role'] = 'Recruiter';
                $_SESSION['img'] = $row["Img"];
                header("Location:index.php");
                exit;
            } else {
                echo "<script>
                        window.location.href='login.php';
                        alert('Invalid Username or Password!');
                     </script>";
            }
        }
    
        $result = $db->query($sql_st);
        if($result->num_rows>0)
        {
            $row = $result->fetch_assoc();
            // Verify password
            
            if(password_verify($password,$row["Password"])){
                $_SESSION["StaffID"] = $row["Staff_ID"];
                $_SESSION["Username"] = $row["Username"];
                $_SESSION["Role"] = $row["Role_Type"];
                $_SESSION['img'] = $row["Img"];
                header("Location: index.php");
                exit;
            } else {
                echo "<script>
                        window.location.href='login.php';
                        alert('Invalid Username or Password!');
                     </script>";
            }
        }
        else{
            echo "<script>
                        window.location.href='login.php';
                        alert('Invalid Username or Password!');
                     </script>";
        }
    
}
?>
<?php 

// Handle signup
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    $username = filter_input(INPUT_POST,"new-username",FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST,"new-email",FILTER_SANITIZE_SPECIAL_CHARS);
    $role = $_POST['role'];
    $new_password = filter_input(INPUT_POST,"new-password",FILTER_SANITIZE_SPECIAL_CHARS);
    $confirm_password = filter_input(INPUT_POST,"confirm-password",FILTER_SANITIZE_SPECIAL_CHARS);
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $phone=$_POST['pnum'];
    $nic=$_POST['nic'];
    $dob=$_POST['dob'];
    $gender=$_POST['gender'];
    $cname=$_POST['cname'];
    $cemail=$_POST['cemail'];
    $website=$_POST['website'];
    $cphone=$_POST['cphone'];
    $ctype=$_POST['ctype'];
    $caddress=$_POST['caddress'];
    $description=$_POST['description'];


    // Check if passwords match
    if ($new_password !== $confirm_password) {
        echo "Passwords do not match.";
        exit();
    }
    
    // Hash the password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

     // Insert into database
    if( $role=="employer"){

        // recruiter Id generate
            function generateRecruiterID($db) {
                // Query to get the last recruiter_ID
                $sql = "SELECT Recruiter_ID FROM recruiter ORDER BY Recruiter_ID DESC LIMIT 1";
                $result = $db->query($sql);
            
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $lastRecruiterID = $row['Recruiter_ID'];
            
                    // Extract the numeric part and increment it
                    $lastNumericPart = (int) substr($lastRecruiterID, 4); // Extract number after 'recruiter'
                    $newNumericPart = str_pad($lastNumericPart + 1, 3, '0', STR_PAD_LEFT); // Increment and pad with zeros
                } else {
                    // If no records, start from recruiter001
                    $newNumericPart = '001';
                }
            
                return 'RC' . $newNumericPart; // Return the new recruiter_ID
            }
            $newRecruiterID = generateRecruiterID($db);

            // company Id generate
            function generateCompanyID($db) {
                // Query to get the last Company_ID
                $sql = "SELECT Company_ID FROM company ORDER BY Company_ID DESC LIMIT 1";
                $result = $db->query($sql);
            
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $lastCompanyID = $row['Company_ID'];
            
                    // Extract the numeric part and increment it
                    $lastNumericPart = (int) substr($lastCompanyID, 4); // Extract number after 'Company'
                    $newNumericPart = str_pad($lastNumericPart + 1, 3, '0', STR_PAD_LEFT); // Increment and pad with zeros
                } else {
                    // If no records, start from Company001
                    $newNumericPart = '001';
                }
            
                return 'CM' . $newNumericPart; // Return the new Company_ID
            }
            $newCompanyID = generateCompanyID($db);

            $sql = "INSERT INTO `recruiter` (`Recruiter_ID`, `FirstName`, `LastName`, `NIC`, `Email`, `Phone`, `DOB`, `Gender`, `Username`, `Password`) VALUES
            ('$newRecruiterID', '$fname', '$lname', '$nic', '$email', '$phone', '$dob', '$gender', ' $username', '$hashed_password')";

            if ($db->query($sql) === TRUE) {

                $sql = "INSERT INTO `company` (`Company_ID`, `CompanyName`, `Email`, `CompanyWebsite`, `Phone`, `Address`, `Description`, `CompanyType`, `Manager_ID`) VALUES
               ('$newCompanyID', '$cname', '$cemail', '$website', '$cphone', '$caddress', '$description', '$ctype', '$newRecruiterID')";
                 $result = $db->query($sql);
                $_SESSION["Username"] = $username;
                $_SESSION['Role'] = 'Recruiter';
                $_SESSION["RecruiterID"] = $newRecruiterID;
                header("Location: index.php");
            } else {
            echo "Error: " . $sql . "<br>" . $db->error;
            header("Location:login.php");
            }
        }
    if( $role=="seeker"){
        // seeker Id generate
            function generateSeekerID($db) {
                // Query to get the last Seeker_ID
                $sql = "SELECT Seeker_ID FROM seeker ORDER BY Seeker_ID DESC LIMIT 1";
                $result = $db->query($sql);
            
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $lastSeekerID = $row['Seeker_ID'];
            
                    // Extract the numeric part and increment it
                    $lastNumericPart = (int) substr($lastSeekerID, 4); // Extract number after 'Role'
                    $newNumericPart = str_pad($lastNumericPart + 1, 3, '0', STR_PAD_LEFT); // Increment and pad with zeros
                } else {
                    // If no records, start from Seeker001
                    $newNumericPart = '001';
                }
            
                return 'ST' . $newNumericPart; // Return the new Role_ID
            }

            $newSeekerID = generateSeekerID($db);
        
            $sql = "INSERT INTO `seeker` (`Seeker_ID`, `FirstName`, `LastName`, `NIC`, `Email`, `Phone`, `DOB`, `Gender`, `Username`, `Password`) VALUES
            ('$newSeekerID', '$fname', '$lname', '$nic', '$email', '$phone', '$dob', '$gender', ' $username', '$hashed_password')";

            try  {
                if($db->query($sql) === TRUE){
                    echo "hi";
                    $_SESSION["Username"] = $username;
                    $_SESSION['Role'] = 'Seeker';
                    $_SESSION["SeekerID"] = $newSeekerID;
                    header("Location:index.php");
                }
                else {
                    echo "Error: " . $sql . "<br>" . $db->error;
                    }
            } catch( mysqli_sql_exception) {
                // header("Location:login.php");
                echo"Username is taken";
            }
    }
}

// Close connection
$db->close();
?>


