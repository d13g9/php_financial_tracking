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
<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
        <link rel="stylesheet" href="/resources/demos/style.css">
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
        <script>
            $( function() {
              $( "#datepicker" ).datepicker({ dateFormat: 'dd/mm/yy'});
            });
			 $( function() {
              $( "#datepicker2" ).datepicker({ dateFormat: 'dd/mm/yy'});
            });
      </script>
</head>
<body>
	<?php include("../navbar/navbar.php")?>
	<div>
		<div class="flex p-4">
			<form>
				<label for="start">Start Date</label>
				<input type="text" id="datepicker" name="start" id="start" value=<?php echo date("d/m/y",strtotime($start_month))?>>
				<label for="end">End Date</label>
				<input type="text" id="datepicker2" name="end" id="end" value=<?php echo  date("d/m/y",strtotime($end_month))?>>
				<button type="button" class="text-white bg-green-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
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