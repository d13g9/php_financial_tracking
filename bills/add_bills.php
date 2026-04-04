<?php
include_once (dirname(__DIR__).'\categories\DAO\CategoryDAOImpl.php');
include_once (dirname(__FILE__).'\Models\Bill.php');
include_once (dirname(__DIR__).'\database\database.php');
include_once (dirname(__FILE__).'\DAO\BillDAOImpl.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\TRACKING\log.php');
include_once (dirname(__DIR__).'\auth\bootstrap.php');
include_once (dirname(__DIR__).'/auth/auth.php');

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
      <script type="text/javascript" src="https://js-cdn.dynatracelabs.com/jstag/145e049b9b1/ruxitagent_ICA15789NPRTUVXfqrux_10333260303165926.js" data-dtconfig="app=be718d0b11198899|owasp=1|featureHash=ICA15789NPRTUVXfqrux|reportUrl=/rb_bf39977uaa|rdnt=1|uxrgce=1|cuc=4yxckw8y|mel=100000|expw=1|dpvc=1|lastModification=1772809339225|tp=500,50,0|srbbv=2|agentUri=https://js-cdn.dynatracelabs.com/jstag/145e049b9b1/ruxitagent_ICA15789NPRTUVXfqrux_10333260303165926.js" data-config='{"revision":1772809339225,"beaconUri":"/rb_bf39977uaa","agentUri":"https://js-cdn.dynatracelabs.com/jstag/145e049b9b1/ruxitagent_ICA15789NPRTUVXfqrux_10333260303165926.js","environmentId":"4yxckw8y","modules":"ICA15789NPRTUVXfqrux"}' data-envconfig='{"tracestateKeyPrefix":"fb3278f3-79acea87"}' data-appconfig='{"app":"be718d0b11198899"}' crossorigin="anonymous" async></script>
    </head>
  <?php include("../navbar/navbar.php")?> 
  <div class="w-xl m-20"> 
    <p><?php echo $message?></p>
    <?php include("./forms_bill.php")?>
</div>

</html>