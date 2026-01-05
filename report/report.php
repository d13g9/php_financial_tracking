<?php
include("../database/database.php");
include_once (dirname(__DIR__).'\report\DAO\ReportDAOImpl.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\TRACKING\log.php');

$start_month = "";
$end_month    = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
	$start_month = $_POST['start'];
	$end_month   = $_POST['start'];
}else{
	$start_month = date('Y-m-01');
	$end_month    =  date('Y-m-t');
}

$db = Database::getInstance();
$daoreportimpl = new ReportDAOImpl($db);
function getDataPoints(){
	$datapoints = array();
	$resultgraph = $GLOBALS["daoreportimpl"]->getTotalExpensesByCategory($GLOBALS['start_month'],$GLOBALS['end_month']);

	if(is_null($resultgraph)){
			return 0;
		}else{
		foreach($resultgraph as $row){
			$datapoints[] = $row;
		}
		return $datapoints;
	}
}
function getSumOfExpenses(){
	 $sum = 0; 
     $totalexpense =  $GLOBALS["daoreportimpl"]->getTotalBillValues($GLOBALS['start_month'],$GLOBALS['end_month']);

	

	if(is_null($totalexpense) || empty($totalexpense)){
		return 0;
	}else {
		foreach($totalexpense as $row){
			$sum = $row;
		}
		return $sum;
	}
	
}

  
?>

<!DOCTYPE HTML>
<html>
<head>
<script>
window.onload = function() {
 
var chart = new CanvasJS.Chart("chartContainer", {
	theme: "light2",
	animationEnabled: true,
	title: {
		text: "Expenses per category"
	},
	data: [{
		type: "doughnut",
		indexLabel: "{symbol} - {y}",
		yValueFormatString: "#,##0.0\"%\"",
		showInLegend: true,
		legendText: "{label} : {y}",
		dataPoints: <?php echo json_encode(getDataPoints(), JSON_NUMERIC_CHECK);?>
	}]
});
chart.render();
 
}
</script>
</head>
<body>
	<?php include("../navbar/navbar.php")?>
	<div>
		<div class="flex">
			<form>
				<label for="start">Start Date</label>
				<input type="date" name="start" id="start">
				<label for="end">End Date</label>
				<input type="date" name="end" id="end">
				<button type="submit">Search</button>
            </form>	
         </div>
    </div>
	</div>
	<div class="flex justify-content: center;">
		<div class="flex-1"><div id="chartContainer"></div></div>
		<div class="flex-1"><h1><?php echo getSumOfExpenses();?></h1></div>
	</div>

	
	
	
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
</body>
</html>  