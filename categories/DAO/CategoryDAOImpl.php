<?php
include_once (dirname(__DIR__).'/DAO/ICategoryDAO.php');
include_once (dirname(__DIR__).'/Models/Category.php');

class CategoryDAOImpl implements ICategoryDAO {

    private $db;

    function __construct($db){
        $this->db = $db;
    }

    public function getCategoryById(string $billid){
        $sql = "select categoryid,CategoryName from category where categoryid = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $billid);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getAllCategories(){
        $sql = "select CategoryID,CategoryName from category";

        try{
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
        }catch(Exception $ex){
            echo "Exception: ". $ex;
        }
        
        return  $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createCategories(Category $category){
        $sql = "insert into category (CategoryName) values (:name)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':name', $category->get_name());
        $stmt->execute();

        return $stmt->fetch();
    }
    public function updateCategories(Category $category){
        $sql = "update category set (CategoryName = :name)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':name', $category->get_name());
        $stmt->execute();

        return $stmt->fetch();
    }
    public function deleteCategory(String $id){
        $sql = "delete category where CategoryID = :categoryid";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':categoryid', $id);
        $stmt->execute();

        return $stmt->fetch();
    }
    
}
?>