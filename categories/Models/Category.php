<?php
class Category {

    public $categoryid;
    public $name;
    
    function __construct($categoryid = null,$name = null){
        $this->categoryid = $categoryid;
        $this->set_name($name);
    }

    function set_categoryid($categoryid){
        $this->categoryid = $categoryid;
    }
    function get_categoryid(){
        return $this->categoryid;
    }
    function set_name($name){
        $this->name = $name;
    }
    function get_name(){
        return $this->name;
    }
}
?>