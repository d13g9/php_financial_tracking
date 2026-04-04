<?php

include_once './DAO/CategoryDAOImpl.php';
include_once '../database/Database.php';
include_once ($_SERVER['DOCUMENT_ROOT'].'\TRACKING\log.php');
include_once (dirname(__DIR__).'\auth\bootstrap.php');
include_once (dirname(__DIR__).'/auth/auth.php');

function handleDeleteRequest(){
$json_data = file_get_contents('php://input');

// Decode the JSON string into a PHP associative array
$data = json_decode($json_data, true);

    $response = [];

    if (isset($data['categoryID'])) {
        try{
            writeToLog("category ID received to execute delete: ".$data['categoryID'],"delete.log","logs");
            $db = Database::getInstance();
            $CategoryDAOImpl = new CategoryDAOImpl($db);
            $result = $CategoryDAOImpl->deleteCategory($data['categoryID']);

            $response['message'] = "Category was deleted";
            writeToLog($response,"delete.log","logs");
        }catch(Exception $ex){
            $response['message'] = $ex->getMessage();
            writeToLog($ex->getMessage(),"delete.log","logs");
        }
    } else {
        $response['message'] = "Error: Missing data";
    }

    writeToLog(json_encode($response),"delete.log","logs");
     echo json_encode($response);
}
handleDeleteRequest();
?>