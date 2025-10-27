<?php

include("../database/database.php");

function getAllCategories(){
    $con = Database::getInstance();
    $result = $con->runQuery("select CategoryID,CategoryName from Category");
    $con->close();

    return $result;
}
?>