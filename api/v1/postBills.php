<?php 
include_once ($_SERVER['DOCUMENT_ROOT'].'\Tracking\categories\DAO\CategoryDAOImpl.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\Tracking\bills\Models\Bill.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\Tracking\bills\DAO\BillDAOImpl.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\Tracking\log.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\Tracking\database\database.php');

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');


if($_SERVER['REQUEST_METHOD']  == 'POST'){
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    
    $categoryId = $data['category'];
    $description = $data['description'];
    $bill_value = $data['bill_value'];
    $date_of_payment  = $data['date_of_payment'];

    $db = Database::getInstance();
    $bill = new Bill("",$description,$bill_value,$date_of_payment,$categoryId);

    $serilizedobject = serialize($bill);
    writeToLog($serilizedobject,"add_bill.log","logs");

    $billdao = new BillDAO($db);
    
    try{
      $billdao->createBills($bill);
      $message= "New Bill saved successfully";
      
    }catch(Exception $ex){
      $message = "Ocorreu um erro ao salvar a conta!!" ;
       writeToLog($ex,"add_bill.log","logs");
    }

    echo json_encode($message);
}
?>