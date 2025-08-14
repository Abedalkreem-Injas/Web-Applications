
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yousef Injass</title>
</head>
<body>
    <h1>Serch for Valuable information</h1>
    <form method="post" action="" enctype="multipart/form-data">
    <fieldset>
        <legend>Search</legend>
        <label>What tobics are you searching for:</label>
        <br>
        <div>
            <input type="checkbox" name="Discussions" value="resources">
            <label>Relevant Discussions</label>
        </div>
        <div>
            <input type="checkbox" name="Resources" value="templates">
            <label>Relevant Resources</label>
        </div>
        <div>
            <input type="checkbox" name="Expert" value="bestpractice">
            <label>Find an Expert</label>
        </div>
        <br>
        <label>Search:</label>
        <input type="text" name="search" placeholder="About keywords, members or topics" style="width: 220px;">
        <br>
        <br>
        <input type="submit" value="Search">
    </fieldset>
    </form>
</body>
</html>

<?php

session_start();
include "db.inc";

$profileId = $_SESSION["profile_id"];

if(isset($_POST["search"])){

    $valueOfSearch = $_POST["search"];

    if($valueOfSearch == ""){
        echo "";
    }else{

        $sql = "SELECT * FROM  file_sharing where keywords LIKE :research OR
        title LIKE :research OR descriptions LIKE :research OR user_name LIKE :research";
        $sqlFSharing = $pdo->prepare($sql);
        $sqlFSharing->bindValue(":research", '%' . $valueOfSearch . '%');
        $sqlFSharing->execute();
        $sqlFResult = $sqlFSharing->fetchAll(PDO::FETCH_ASSOC);

        if ($sqlFSharing->rowCount() > 0) {
            echo "<br><hr style='opacity: 0.4;'>";
            echo "<h2>File Sharing Results</h2>";
            echo "
                <strong>Title</strong>
                <strong>Author</strong>
                <strong>Description</strong>
                <br> ";
                foreach ($sqlFResult as $row) {
                    $itemIdF = $row['file_sharing_id'];
                    echo "
                        <a href='full_description.php?type=file&id={$itemIdF}'>{$row['title']}</a>
                        {$row['user_name']}
                        {$row['descriptions']}";
                }
        
        }
    }
}

if(isset($_POST["search"])){
    
    if($valueOfSearch == ""){
        echo "";
    }else{

        $sqlKnowledge = "SELECT * FROM  knowledge_base where article_keywords LIKE :search OR
        article_title LIKE :search OR article_description LIKE :search OR name_user LIKE :search";
        $sqlKnowledgeResult = $pdo->prepare($sqlKnowledge);
        $sqlKnowledgeResult->bindValue(":search", '%' . $valueOfSearch . '%');
        $sqlKnowledgeResult->execute();
        $sqlKResult = $sqlKnowledgeResult->fetchAll(PDO::FETCH_ASSOC);

        if ($sqlKnowledgeResult->rowCount() > 0) {
            echo "<h2>Knowledge Base Results</h2>";
            echo "
                <strong>
                    Title
                </strong>
                <strong>Author</strong>
                <strong>Description</strong>
                <br>";
                foreach ($sqlKResult as $row) {
                    $itemIdK = $row['id'];
                    echo "
                        <a href='full_description.php?type=knowledge&id={$itemIdK}'>{$row['article_title']}</a>
                        {$row['name_user']}</td>
                        {$row['article_description']}
                    ";
                }
        }
    }
}


?>