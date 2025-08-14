<?php
session_start();
include "db.inc";

$type = $_GET["type"];
$id = $_GET["id"];

if($type == "knowledge"){
    $sql = "SELECT * FROM knowledge_base WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        echo "<p>Article Title: {$result["article_title"]}</p>";
        echo "<p>Article Description: {$result["article_description"]}</p>";
        echo "<p>Article Body: {$result["article_bodytext"]}</p>";
        $filePath = 'images/' . $result["atricle_imgORvideo"];
        echo "<p>Upload File: <a href='" . $filePath . "' download>" . $result["atricle_imgORvideo"] . "</a></p>";
        echo "<p>Article Author: {$result["name_user"]}</p>";
    } else {
        echo "No article found with the given ID.";
    }
}else{

    $sql = "SELECT * FROM file_sharing WHERE file_sharing_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(":id", $id);
    $stmt->execute();
    $resultFData = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultFData) {
        
        echo "<h2>file sharing Details</h2>";
        $filePath = 'images/' . $resultFData["upload_file"];
        echo "<p>Upload File: <a href='" . $filePath . "' download>" . $resultFData["upload_file"] . "</a></p>";
        echo "<p>Title: {$resultFData["title"]}</p>";
        echo "<p>Description: {$resultFData["descriptions"]}</p>";
        echo "<p>Keywords: {$resultFData["keywords"]}</p>";
    } else {
        echo "No article found with the given ID.";
    }

}
?>
