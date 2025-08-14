<?php
include "db.inc";

$errorMessage = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["username"]) && isset($_POST["password"])) {
        if ($_POST["username"] == "") {
            $errorMessage = "You must enter an email";
        }else{
            session_start();
        
        if (isset($_SESSION["profile_id"]) && isset($_SESSION["profile_name"])) {
            unset($_SESSION["profile_id"]);
            unset($_SESSION["profile_name"]);
            session_destroy();
            session_start();
        }

        $sqlQuery = $pdo->prepare("SELECT email, password FROM login WHERE login.email = :username");
        $sqlQuery->bindValue(":username", $_POST["username"]);
        $sqlQuery->execute();
        $userInfo = $sqlQuery->fetch(PDO::FETCH_ASSOC);

        if ($sqlQuery->rowCount() != 0) {
            $storedUsername = $userInfo["email"];
            $storedPassword = $userInfo["password"];

            if ($storedPassword == $_POST["password"]) {
                $sqlIdProfile = $pdo->prepare("SELECT id,name from userprofile as u JOIN login as l where u.user_email = :loginEmail");
                $sqlIdProfile->bindValue(":loginEmail", $_POST["username"]);
                $sqlIdProfile->execute();
                $result = $sqlIdProfile->fetch(PDO::FETCH_ASSOC);
                $profileId = $result["id"];
                $profileName = $result["name"];
                $_SESSION["logged_in"] = true;
                $_SESSION["profile_id"] = $profileId;
                $_SESSION["profile_name"] = $profileName;
                
                header("Location: welcomepage.html");
                exit();
                
            } else {
                $errorMessage = "Incorrect password. Please try again.";
            }
        } else {
            $errorMessage = "You entered email incorrect or you do not have account in our database";
        }
            }
        }
    }
       // session_start();
        
//         if (isset($_SESSION["profile_id"]) && isset($_SESSION["profile_name"])) {
//             unset($_SESSION["profile_id"]);
//             unset($_SESSION["profile_name"]);
//             session_destroy();
//             session_start();
//         }

//         $sqlQuery = $pdo->prepare("SELECT email, password FROM login WHERE login.email = :username");
//         $sqlQuery->bindValue(":username", $_POST["username"]);
//         $sqlQuery->execute();
//         $userInfo = $sqlQuery->fetch(PDO::FETCH_ASSOC);

//         if ($sqlQuery->rowCount() != 0) {
//             $storedUsername = $userInfo["email"];
//             $storedPassword = $userInfo["password"];

//             if ($storedPassword == $_POST["password"]) {
//                 $sqlIdProfile = $pdo->prepare("SELECT id,name from userprofile as u JOIN login as l where u.user_email = :loginEmail");
//                 $sqlIdProfile->bindValue(":loginEmail", $_POST["username"]);
//                 $sqlIdProfile->execute();
//                 $result = $sqlIdProfile->fetch(PDO::FETCH_ASSOC);
//                 $profileId = $result["id"];
//                 $profileName = $result["name"];
//                 $_SESSION["logged_in"] = true;
//                 $_SESSION["profile_id"] = $profileId;
//                 $_SESSION["profile_name"] = $profileName;
//               //  echo "Welcome, " . $_SESSION["profile_name"] . "!";
                
//                 header("Location: welcomepage.html");
//                 exit();
                
//             } else {
//                 $errorMessage = "Incorrect password. Please try again.";
//             }
//         } else {
//             $errorMessage = "You entered email incorrect or you do not have account in our database";
//         }
//     }
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>
    <form action="" method="post" style="margin-left: 15px;">
        <h1>Login</h1>
        <input type="email" name="username" placeholder="e-mail"><br><p>
        <input type="password" name="password" placeholder="password" required><br><p>
        <?php if ($errorMessage) { ?>
            <p style="color: red;"><?php echo $errorMessage; ?></p>
        <?php } ?>
        <input type="submit" name="login" value="Login" style="margin-left: 25px;font-size: 17px;"><br><br>
        <label style="font-family: Arial, Helvetica, sans-serif; font-size: small; opacity: 0.5;">Not registered?:</label>
        <a href="signupphp.php">Create an account</a>
    </form>
</body>
</html>
