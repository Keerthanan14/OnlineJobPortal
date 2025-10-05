<?php
session_start();
include_once "config/database.php";


if (isset($_SESSION['RecruiterID'])) {
    $recruiterID = $_SESSION['RecruiterID'];
    $seekerID = null; 
} elseif (isset($_SESSION['SeekerID'])) {
    $seekerID = $_SESSION['SeekerID'];
    $recruiterID = null; 
} else{
    header("Location: contact.php");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' &&isset($_POST['submit']) ) {

    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);


    function generateMessageID($db) {
        // Query to get the last recruiter_ID
        $sql = "SELECT Message_ID FROM contact ORDER BY Message_ID DESC LIMIT 1";
        $result = $db->query($sql);
    
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $lastMessageID = $row['Message_ID'];
            $lastNumericPart = (int) substr($lastMessageID, 4); 
            $newNumericPart = str_pad($lastNumericPart + 1, 3, '0', STR_PAD_LEFT);
        } else {
        
            $newNumericPart = '001';
        }
    
        return 'MsG' . $newNumericPart; 
    }
    $newMessageID = generateMessageID($db);
   

    // Validate inputs
    if (empty($firstName) || empty($lastName) || empty($email) || empty($message)) {
        $error = "All fields are required.";
    } else {
        // Insert the feedback into the database
        $sql = "INSERT INTO contact (Message_ID,FirstName, LastName, Email, Message, Recruiter_ID, Seeker_ID) 
                VALUES (?, ?, ?, ?, ?, ?,?)";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("sssssss",$newMessageID, $firstName, $lastName, $email, $message, $recruiterID, $seekerID);

        if ($stmt->execute()) {
            echo "<script>
                        alert('Your message has been sent successfully!');
                        window.location.href='contact.php';
                     </script>";
        } else {
            echo "<script>
                        alert('Could not send the message. Please try again!');
                        window.location.href='contact.php';
                     </script>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h3 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }
        form input, form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        form button {
            padding: 10px 15px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        form button:hover {
            background-color: #0056b3;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            color: #fff;
        }
        .alert-success {
            background-color: #28a745;
        }
        .alert-error {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Send Us a Message</h3>

    <!-- Display success or error message -->
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>

</div>

</body>
</html>
