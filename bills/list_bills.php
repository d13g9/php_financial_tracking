<?php
include_once './popupdeleteBills.php';
include_once (dirname(__DIR__).'\auth\bootstrap.php');
include_once (dirname(__DIR__).'/auth/auth.php');
include_once (dirname(__DIR__).'\categories\DAO\CategoryDAOImpl.php');
include_once (dirname(__FILE__).'\Models\Bill.php');
include_once (dirname(__FILE__).'\DAO\BillDAOImpl.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\TRACKING\log.php');
include_once (dirname(__DIR__).'\database\database.php');



$action = "list_bills.php";

$db = Database::getInstance();
$CategoryDAOImpl = new CategoryDAOImpl($db);
$BillDAOImpl = new BillDAO($db);
$result_category = $CategoryDAOImpl->getAllCategories();


$result_table    = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $categoryId = $_POST['category'];
    $date_of_payment = $_POST['dateofpayment'];
    $date_of_payment = $date_of_payment == null ? "null" : $date_of_payment;
    
    $result_table  = $BillDAOImpl->getCategoryByCategoryAndDateOfPayment($categoryId, $date_of_payment);
   
}


/*foreach ( $result_category as [$category_name,$category_id]) {
    echo $category_id;
}*/

?>

<html>
    <head>
        <script type="text/javascript" src="https://js-cdn.dynatracelabs.com/jstag/145e049b9b1/bf39977uaa/be718d0b11198899_complete.js" crossorigin="anonymous"></script>
    </head>
  <?php require_once '../navbar/navbar.php' ?> 
  <div class="w-xl m-20 flex-wrap"> 
         <form method="POST" action="<?php echo "./".$action;?>"> 
           <div class="flex space-x-4">
            <div class="flex-1 gap-2">
                <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Category</label>
                    <select id="category" name="category" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder=""  >
                        <?php foreach ( $result_category as $category_loop) { ?>
                            <option value="<?php echo $category_loop["CategoryID"]?>"><?php echo $category_loop["CategoryName"]?></option>
                    <?php }?>
                </select>
                  <input type="submit" value="search" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            </div>
            <div class="flex-1">                
                <label for="dateofpayment" class="block mb-2 text-sm font-medium text-gray-900">Date of Payment</label>
                <input type="date" id="dateofpayment" name="dateofpayment" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder=""  >
            </div>
    </div>
     </form>
   </div>
   <div class="flex flex-row justify-center items-center"> 
        <div class="mb-5 width-50 ">
            <table class="table-auto border-spacing-2 border-separate border">
                 <thead>
                    <tr>
                        <th>Bill ID</th>
                        <th>Bill Description</th>
                        <th>Bill Value</th>
                        <th>Date of Payment</th>
                        <th>Category ID</th>
                        <th>Edit</th>
                        <th>delete</th>
                    </tr>
                </thead>
                    <tbody>
                        <?php foreach($result_table as $row) { ?>
                         <tr>
                            <td><?php echo $row["BillID"]?></td>
                            <td><?php echo $row["Description"]?></td>
                            <td><?php echo $row["BillValue"]?></td>
                            <td><?php echo $row["DateOfPayment"]?></td>
                            <td><?php echo $row["CategoryID"]?></td>
                            <td><a href="../bills/edit_bills?id=<?php echo $row["BillID"]?>">📝</td>
                            <td><a href="javascript:void(0)"  onclick=toggleModal(<?php echo $row["BillID"]?>)>🗑️</td>
                        </tr>
                        <?php }?>
                    </tbody>
            </table>
        </div>
    </div>
   </div>
</html>