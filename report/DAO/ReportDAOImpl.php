<?php
include_once (dirname(__FILE__).'\IReportDAO.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\TRACKING\log.php');

class ReportDAOImpl implements IReportDAO {
    private $db;

    function __construct($db){
        $this->db = $db;
    }

    public function getTotalExpensesByCategory(String $startdate,String $enddate){
        $sql = "SELECT (100 * (sum(BillValue)/(select SUM(BillValue) from bill where DateOfPayment between STR_TO_DATE(:startdate,'%Y-%m-%d') and STR_TO_DATE(:enddate,'%Y-%m-%d') and userid   = :userid))) as y ,category.CategoryName as label from bill INNER JOIN category on bill.CategoryID = category.CategoryId where DateOfPayment between STR_TO_DATE(:startdate,'%Y-%m-%d') and STR_TO_DATE(:enddate,'%Y-%m-%d')  and category.userid = :userid group by category.CategoryName";
              
        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':startdate', $startdate);
        $stmt->bindParam(':enddate', $enddate);
        $stmt->bindParam(':userid', $_SESSION['user_id']);

        $stmt->execute();
         writeToLog("SQL getTotalExpensesByCategory".$sql,"report.log","logs");
        //$stmt->debugDumpParams();

        return $stmt->fetchAll();
    }

    public function getTotalBillValues(String $startdate,String $enddate){
        $sql = "select sum(BillValue) as soma from  bill where DateOfPayment between STR_TO_DATE(:startdate,'%Y-%m-%d') and STR_TO_DATE(:enddate,'%Y-%m-%d') and userid = :userid";

        $stmt = $this->db->prepare($sql);

        $stmt->bindParam(':startdate', $startdate);
        $stmt->bindParam(':enddate', $enddate);
        $stmt->bindParam(':userid', $_SESSION['user_id']);

        
        $stmt->execute();
        writeToLog("SQL getTotalBillValues".$sql,"report.log","logs");

        return $stmt->fetch();
    }


}

?>