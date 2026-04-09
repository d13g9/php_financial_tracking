<?php



interface BillDAOInterface {

    public function getBillById(String $id);
    public function getAllBills();
    public function createBills(Bill &$bill);
    public function updateBills(Bill &$bill);
    public function deleteBIlls(String $id);
    public function getCategoryByCategoryAndDateOfPayment(String $categoryid,String $dateofpayment);
}

?>