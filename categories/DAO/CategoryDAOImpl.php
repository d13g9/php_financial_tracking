<?php
include_once (dirname(__DIR__).'/DAO/ICategoryDAO.php');
include_once (dirname(__DIR__).'/Models/Category.php');

class CategoryDAOImpl implements ICategoryDAO {

    private $db;

    function __construct($db){
        $this->db = $db;
    }

    public function getCategoryById(string $billid){
        $sql = "select categoryid,CategoryName from category where categoryid = :id and userid = :userid";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $billid);
        $stmt->bindParam(':userid', $_SESSION['user_id']);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function getAllCategories(){
        $sql = "select CategoryID,CategoryName from category where userid = :userid";

        try{
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':userid', $_SESSION['user_id']);
            $stmt->execute();
        }catch(Exception $ex){
            echo "Exception: ". $ex;
        }
        
        return  $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createCategories(Category $category){
        $sql = "insert into category (CategoryName) values (:name,:userid)";

        $name = trim($category->get_name());

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':userid', $_SESSION['user_id']);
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
    public function deleteCategory(int $p_category_id){
      
        $stmt = $this->db->prepare("CALL DeleteCategory(:p_category_id)");
        $stmt->bindValue(':p_category_id', $p_category_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }
    
}
?>