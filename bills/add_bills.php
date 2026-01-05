<?php
include_once (dirname(__DIR__).'\categories\DAO\CategoryDAOImpl.php');
include_once (dirname(__FILE__).'\Models\Bill.php');
include_once (dirname(__DIR__).'\database\database.php');
include_once (dirname(__FILE__).'\DAO\BillDAOImpl.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\TRACKING\log.php');

$db = Database::getInstance();
$CategoryDAOImpl = new CategoryDAOImpl($db);
$result = $CategoryDAOImpl->getAllCategories();


$message = "";
$action = "add_bills.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $categoryId = $_POST['category'];
    $description = $_POST['description'];
    $bill_value = $_POST['bill_value'];
    $date_of_payment  = $_POST['date_of_payment'];

    $bill = new Bill("",$description,$bill_value,$date_of_payment,$categoryId);

    $serilizedobject = serialize($bill);
    writeToLog($serilizedobject,"add_bill.log","logs");


    $billdao = new BillDAO($db);
    
    try{
      $billdao->createBills($bill);
      $message= "New Bill saved successfully";
      
    }catch(Exception $ex){
      $message = "Ocorreu um erro ao salvar a obrigação" ;
    }
    
}


?>




<html>
    <head>
    </head>
  <?php include("../navbar/navbar.php")?> 
  <div class="w-xl m-20"> 
    <p><?php echo $message?></p>
    <?php include("./forms_bill.php")?>
</div>

</html>