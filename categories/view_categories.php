<?php 

include_once './DAO/CategoryDAOImpl.php';
include_once '../database/Database.php';
include_once '../view_helper/popup_confirm_delete.php';
include_once (dirname(__DIR__).'\auth\bootstrap.php');
include_once (dirname(__DIR__).'/auth/auth.php');


try{
    $db = Database::getInstance();
    $CategoryDAOImpl = new CategoryDAOImpl($db);
    $result = $CategoryDAOImpl->getAllCategories();
}catch(Exception $ex){
    echo "Error: ".$ex->getMessage();
}

?>
<html>
    <head>
    </head>
  <?php include("../navbar/navbar.php")?> 
  <div class="flex flex-row min-h-screen justify-center items-center"> 
        <div class="mb-5 width-50 ">
            <table class="table-auto border-spacing-2 border-separate border">
                 <thead>
                    <tr>
                        <th>Category ID</th>
                        <th>Category Name</th>
                        <th>Edit</th>
                        <th>delete</th>
                    </tr>
                </thead>
                    <tbody>
                        <?php foreach($result as $row) {?>
                         <tr>
                            <td><?php echo $row["CategoryID"]?></td>
                            <td><?php echo $row["CategoryName"]?></td>
                            <td><a href="../categories/add_categories?id=<?php echo $row["CategoryID"]?>">📝</td>
                            <td><a href="javascript:void(0)" onclick=toggleModal(<?php echo $row["CategoryID"]?>)>🗑️</td>
                        </tr>
                        <?php }?>
                    </tbody>
            </table>
        </div>
    </div>
</html>