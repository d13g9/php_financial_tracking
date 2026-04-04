<?php

interface IReportDAO {

    public function getTotalExpensesByCategory(String $startdate,String $enddate);
    public function getTotalBillValues(string $startdate,String $enddate);

}

?>