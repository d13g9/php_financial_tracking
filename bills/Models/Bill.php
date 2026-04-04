<?php

class Bill{

    public $billid;
    public $description;
    public $billvalue;
    public $dateofpayment;
    public $categoryid;

    function __construct($billid = null,$description = null,$billvalue = null,$dateofpayment = null,$categoryid= null){
            $this->set_billid($billid);
            $this->set_description($description);
            $this->set_billvalue($billvalue);
            $this->set_dateofpayment($dateofpayment);
            $this->set_categoryid($categoryid);

    }

    function set_billid($billid){
        $this->billid = $billid;
    }

    function get_billid(){
        return $this->billid;
    }

    function set_description($description){
        $this->description = $description;
    }

    function get_description(){
        return $this->description;
    }

    function set_billvalue($billvalue){
        $this->billvalue = intval(strval($billvalue*100));
    }

    function get_billvalue(){
        return ($this->billvalue/100);
    }
    function set_dateofpayment($dateofpayment){
        $this->dateofpayment = $dateofpayment;
    }

    function get_dateofpayment(){
        return $this->dateofpayment;
    }

    function set_categoryid($categoryid){
        $this->categoryid = $categoryid;
    }

    function get_categoryid(){
        return $this->categoryid;
    }
}

?>