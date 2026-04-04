<?php
include_once './DAO/CategoryDAOImpl.php';
include_once '../database/Database.php';
include_once './Models/Category.php';
$message = "";
include_once (dirname(__DIR__).'\auth\bootstrap.php');
include_once (dirname(__DIR__).'/auth/auth.php');


if ($_SERVER['REQUEST_METHOD'] == 'POST'){
  $category_name = $_POST['category_name'];

  if($category_name === null || strlen($category_name) == 0) {
    $message = "Name of the category was empty";
  }else{
    //instantiate new Category
    $category_name  = $_POST["category_name"];
    $category = new Category(null,$category_name);

    try{
       $db = Database::getInstance();
       $CategoryDAOImpl = new CategoryDAOImpl($db);
       $result = $CategoryDAOImpl->createCategories($category);

       $message= "New category saved created successfully";
    }catch(Exception $e){
         $message = "Error: ".  $e->getMessage();
    }
  
  }
}

?>




<html>
    <head>
    </head>
  <?php include("../navbar/navbar.php")?> 
  <div class="w-xl m-20"> 
    <p><?php echo $message?></p>
    <?php include_once (dirname(__DIR__).'\categories\add_edit_categories.php'); ?>
</div>

</html>