<?php
require_once 'IBillDAO.php';
include_once (dirname(__DIR__).'\Models\Bill.php');

class BillDAO implements BillDAOInterface {

    private $db;

    function __construct($db){
        $this->db = $db;
    }

    public function getBillById(string $billid){
        $sql = "select Description,BillValue,DateOfPayment,CategoryID from bill where BillID = :id and userid = :userid";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $billid);
        $stmt->bindParam(':userid', $_SESSION['user_id']);
        $stmt->execute();

        return $stmt->fetch();
    }

    public function updateBillById(Bill $bill){
        $sql = "update Bill set Description = :description,BillValue = :billvalue,DateOfPayment = STR_TO_DATE(:dateofpayment, '%d/%m/%Y'),CategoryID = :CategoryID where BillID = :id and and userid = :userid";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':id', $bill->get_billid());
        $stmt->bindValue(':description', $bill->get_description());
        $stmt->bindValue(':billvalue', $bill->get_billvalue());
        $stmt->bindValue(':dateofpayment', $bill->get_dateofpayment());
        $stmt->bindValue(':CategoryID', $bill->get_categoryid());

        $stmt->execute();
        
        return $stmt->rowCount();
    }

    public function getAllBills(){

    }
    public function createBills(Bill &$bill){
        try{
            $sql = "INSERT INTO Bill (Description, BillValue, DateOfPayment, CategoryID,userid) VALUES (:description, :billvalue, STR_TO_DATE(:dateofpayment, '%d/%m/%Y'), :CategoryID,:userid)";

            $stmt = $this->db->prepare($sql);
            
            $stmt->bindValue(':description', $bill->get_description());
            $stmt->bindValue(':billvalue', $bill->get_billvalue());
            $stmt->bindValue(':description', $bill->get_description());
            $stmt->bindValue(':dateofpayment', $bill->get_dateofpayment());
            $stmt->bindValue(':CategoryID', $bill->get_categoryid());
            $stmt->bindParam(':userid', $_SESSION['user_id']);
    
            $stmt->execute();
            
            return $stmt->fetch();
        }catch(PDOException $ex){
            throw new Exception("PDO Exception: " . $ex->getMessage());
        }catch(Exception $e){
            throw new Exception("General Exception: " . $e->getMessage());
        }
       

    }
    public function updateBills(Bill &$bill){

    }
    public function deleteBIlls(String $id){
        
    }
    public function getCategoryByCategoryAndDateOfPayment(String $categoryid,String $dateofpayment){
        $sql = "SELECT * FROM bill where userid = :userid and (CategoryID = :categoryId or DateOfPayment = :date_of_payment)";

        try{
            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(':categoryId', $categoryid);
            $stmt->bindParam(':date_of_payment', $dateofpayment);
            $stmt->bindParam(':userid', $_SESSION['user_id']);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $ex){
            throw new Exception("PDO Exception: " . $ex->getMessage());
        }catch(Exception $e){
            throw new Exception("General Exception: " . $e->getMessage());
        }
    }

}
?>