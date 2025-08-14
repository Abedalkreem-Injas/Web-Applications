<?php
include "db.inc";

session_start();

$errorMessage = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["username"]) && isset($_POST["password"])) {

                $_SESSION["useremail"] = $_POST["username"];
                $checkIfExists = $pdo->prepare("select email from login where login.email = :username");
                $checkIfExists->bindValue(":username", $_POST["username"]);
                $checkIfExists->execute();
                if($checkIfExists->rowCount()>0){
                    $errorMessage = "Account already exist in database";
                }else{
                
                    if(strlen($_POST["password"]) < 8 ) {
                        $errorMessage = "Error:"."Password is too short, must be at least 8 charchter long" . "<br />";
                    }else{
                        $table = "login";
                        $sql = "insert into $table (email,password) values(:username,:password)";
                        $statement = $pdo->prepare($sql);
                        $statement->bindValue(":username",$_POST["username"]);
                        $statement->bindValue(":password",$_POST["password"]);
                        if ($statement->execute()) {
                            header("Location: userprofiles.php");
                            $_SESSION["username"] = $_POST["username"];
                            exit();
                        } else {
                            $errorMessage = "Error inserting data.";
                        }
                    }
                }
            }
         }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <h1>Sign Up</h1>
        <p style="font-family: Arial, Helvetica, sans-serif;">Please fill in this form to create an account.</p>
        <hr style="opacity: 0.4;">
        <label style="font-size: large;"><strong>Email</strong></label>:<br><input type="email" name="username" placeholder="Enter Email" required><br><br>
        <label style="font-size: large;"><strong>Password</strong></label>:<br><input type="password" name="password"
        placeholder="Enter Password" required><br><p>
        <?php if ($errorMessage) { ?>
            <p style="color: red;"><?php echo $errorMessage;?></p>
        <?php } ?>
        <input type="submit" name="submitInfo" value="Signup" style="font-size: 17px"><br><br>
        <label style="font-size: 15px;">Already have an account?</label>:<a href="loginphp.php">Login</a>
    </form>
</body>
</html>