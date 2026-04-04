<?php
include_once (dirname(__DIR__).'/Models/Category.php');

 interface ICategoryDAO {
    public function getCategoryById(String $id);
    public function getAllCategories();
    public function createCategories(Category $category);
    public function updateCategories(Category $category);
    public function deleteCategory(int $id);
 }
?>