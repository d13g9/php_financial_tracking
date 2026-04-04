<?php

include("../database/database.php");
include_once (dirname(__DIR__).'\auth\bootstrap.php');
include_once (dirname(__DIR__).'/auth/auth.php');

function getAllCategories(){
    $con = Database::getInstance();
    $result = $con->runQuery("select CategoryID,CategoryName from Category");
    $con->close();

    return $result;
}
?>