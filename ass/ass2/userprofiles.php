<!DOCTYPE html>
<html>
<head>
    <title>User Profile Form</title>
</head>
<body style="text-align: center;">
    <h1>User Profile</h1>

    <center><h3>Create your Profile!</h3></center>
    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="action" value="profile">
        <div align="center">
            <table border="1" width="300px" cellpadding="5">
                <tr>
                    <th width="40%" nowrap>Name:</th>
                    <td width="60%"><input type="text" name="name" size="30" maxlength="30" required></td>
                </tr>
                <tr>
                    <th width="40%" nowrap>Photo:</th>
                    <td width="60%">   <input type="file" name="photo" accept="image/png, image/gif, image/jpeg" required></td>
                </tr>
                <tr>
                    <th width="40%" nowrap>Bio:</th>
                    <td width="60%"><textarea name="bio" rows="4" cols="50" required></textarea></td>
                </tr>
                <tr>
                    <th width="40%" nowrap>CV (PDF file):</th>
                    <td width="60%"><input type="file" name="CV" accept="application/pdf" required></td>
                </tr>
                <tr>
                    <th width="40%" nowrap>Area of Experience:</th>
                    <td width="60%"><input type="text" name="experience" required></td>
                </tr>
                <tr>
                    <th width="40%" nowrap>Level of Experience:</th>
                    <td width="60%"><select name="level_of_experience" required>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                        <option value="expert">Expert</option>
                        </select></td>
                </tr>
                <tr>
                    <th width="40%" nowrap>Area of Interest:</th>
                    <td width="60%"> <input type="text" name="interest" required></td>
                </tr>
                <tr>
                    <th colspan="2" align="center">
                        <input type="submit" value="Submit">
                    </th>
                </tr>
            </table>
        </div>
    </form>

</body>
</html>

<?php

session_start();
include "db.inc";

$user_email = $_SESSION["username"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $photo = $_FILES["photo"]["name"];
    $bio = $_POST["bio"];
    $cv = $_FILES["CV"]["name"];
    $experience = $_POST["experience"];
    $level_of_experience = $_POST["level_of_experience"];
    $interest = $_POST["interest"];

    $photo_tmp = $_FILES['photo']['tmp_name'];

    $photo_name = uniqid('photo_', true) . '.' . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);

    move_uploaded_file($photo_tmp, "images/" . $photo_name);

    $sql = "INSERT INTO userprofile (name, photo, bio, cv, area_of_experience, level_of_experience, interest, user_email) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $statement = $pdo->prepare($sql);
    $statement->bindValue(1, $name);
    $statement->bindValue(2, $photo);
    $statement->bindValue(3, $bio);
    $statement->bindValue(4, $cv);
    $statement->bindValue(5, $experience);
    $statement->bindValue(6, $level_of_experience);
    $statement->bindValue(7, $interest);
    $statement->bindValue(8, $user_email);

    $lastInsertId = $pdo->lastInsertId();

    if ($statement->execute()) {
        $sqlIdProfile = $pdo->prepare("SELECT id,name from userprofile as u JOIN login as l where u.user_email = :loginEmail");
                $sqlIdProfile->bindValue(":loginEmail",$user_email);
                $sqlIdProfile->execute();
                $result = $sqlIdProfile->fetch(PDO::FETCH_ASSOC);
                $profileId = $result["id"];
                $profileName = $result["name"];
                $_SESSION["profile_id"] = $profileId;
                $_SESSION["profile_name"] = $profileName;
        header(("Location: welcomepage.html"));
        exit();
    } else {
        echo "An error occurred";
    }
}
?>
