<?php

include_once (dirname(__DIR__).'\categories\DAO\CategoryDAOImpl.php');
include_once (dirname(__FILE__).'\Models\Bill.php');
include_once (dirname(__DIR__).'\database\database.php');
include_once (dirname(__FILE__).'\DAO\BillDAOImpl.php');
include_once (dirname(__DIR__).'\auth\bootstrap.php');
include_once (dirname(__DIR__).'/auth/auth.php');

$validate_message = "";
$business_error = "";
$action = "edit_bills.php";
$message = "";
$id = 0;

$db = Database::getInstance();
$BillDAO = new BillDAO($db);
$categoriesdao = new CategoryDAOImpl($db);

$result = $categoriesdao->getAllCategories();

if($_SERVER['REQUEST_METHOD'] === 'GET'){
  if (isset($_GET['id'])) {
  
    $bill = new Bill($_GET['id'], null, null,null,null);
  
    $resultbill = $BillDAO->getBillById($bill->get_billid());
  
    $bill->set_description($resultbill["Description"]);
    $bill->set_billvalue($resultbill["BillValue"]);
    $bill->set_dateofpayment($resultbill["DateOfPayment"]);
    $bill->set_categoryid($resultbill["CategoryID"]);
  
  }else{
      $business_error = "No ID provided";
  }
}else if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    $bill = new Bill($_POST['id'], $_POST['description'], $_POST['bill_value'],$_POST["date_of_payment"],$_POST["category"]);
  
    if($BillDAO->updateBillById($bill) == 1) {
      global $validate_message;
      $validate_message = "Bill updated successfully";
    }else {
      global $validate_message;
      $validate_message = "There was an error while updating the bill";
    }

  
}
 
?>
<html>
    <head>
    </head>
  <?php include("../navbar/navbar.php")?> 
  <div class="w-xl m-20"> 
    <p><?php  
      if( $business_error != ""){ 
        echo $business_error;
        sleep(3);
        //header("Location: ./edit_bills.php");
        exit();
    }else{
      ?></p>
    <p><?php echo $validate_message?></p>
    <?php include("./forms_bill.php")?>
    <?php }?>
</div>

</html>