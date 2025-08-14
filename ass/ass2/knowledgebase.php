<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knwoledge Base</title>
</head>
<body style="text-align: center;">
    <form method="post" action="" enctype="multipart/form-data">
        <h1>Share your knowledge base here</h1>
        <div align="center">
                <article>

                    <table border="1" cellspacing=4 >
                        <tr>
                            <td>Title:</td>
                            <td><input type="text" name="title" style="width: 300px;" required></td>
                        </tr>
                        <tr>
                            <td>Description:</td>
                            <td><textarea name="description" style="width: 300px; height: 75px;" required></textarea></td>
                        </tr>
                        <tr>
                            <td>keyword:</td>
                            <td><input type="text" name="keyword" style="width: 300px;" required></td>
                        </tr>
                        <tr>
                            <td>Body:</td>
                            <td><textarea name="body_text" style="width: 300px; height: 200px" required></textarea></td>
                        </tr>
                        <tr>
                            <td>Upload Image or Video:</td>
                            <td><input type="file" name="file" required></td>
                        </tr>
                    </table>
                </article>
                <br>
                <input type="submit" name="post article" value="Post Article" >
        </div>
    </form>
</body>
</html>

<?php

session_start();
include "db.inc";

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    // Redirect the user to the login page or perform any other action
    header("Location: login.php");
    exit();
}

// echo "Welcome, " . $_SESSION["profile_name"] . "!";

foreach ($_FILES as $fileKey => $fileArray) {
    if ($fileArray["error"] == UPLOAD_ERR_OK) { // no error
        $allowedMimeTypes = ["video/mp4", "video/mpeg", "video/quicktime", "video/webm","image/png", "image/jpeg", "image/gif"];
        $fileMimeType = $fileArray["type"];

        if(in_array($fileMimeType, $allowedMimeTypes)){

            $nameOfFile = $fileArray["name"];

            $photo_tmp = $fileArray['tmp_name'];

            $photo_name = $fileArray['name'];

            move_uploaded_file($photo_tmp, "images/" . $photo_name);

            $profileId = $_SESSION["profile_id"];
            $profileName = $_SESSION["profile_name"];

            $sql = "INSERT INTO knowledge_base (article_title, article_description, article_keywords, article_bodytext, atricle_imgORvideo, user_id, name_user)
            values (:article_title, :article_description, :article_keywords, :article_bodytext, :atricle_imgORvideo, :userId, :profileName)";
            $result = $pdo->prepare($sql);
            $result->bindValue(":article_title",$_POST["title"]);
            $result->bindValue(":article_description",$_POST["description"]);
            $result->bindValue(":article_keywords",$_POST["keyword"]);
            $result->bindValue(":article_bodytext",$_POST["body_text"]);
            $result->bindValue(":atricle_imgORvideo", $nameOfFile);
            $result->bindValue(":userId", $profileId);
            $result->bindValue(":profileName", $profileName);
            if($result->execute()){
                
            }else{
                echo "An error occurred while inserting the article into the database.";
            }
        }else{
            echo "<p style='color: red;'> has an error because you can only upload video or image files.</p>";
        }
    }
}

?>