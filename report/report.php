<?php
include("../database/database.php");
include_once (dirname(__DIR__).'\report\DAO\ReportDAOImpl.php');
include_once ($_SERVER['DOCUMENT_ROOT'].'\TRACKING\log.php');
include_once (dirname(__DIR__).'\auth\bootstrap.php');
include_once (dirname(__DIR__).'/auth/auth.php');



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
	  <script type="text/javascript" src="https://js-cdn.dynatracelabs.com/jstag/145e049b9b1/ruxitagent_ICA15789NPRTUVXfqrux_10333260303165926.js" data-dtconfig="app=be718d0b11198899|owasp=1|featureHash=ICA15789NPRTUVXfqrux|reportUrl=/rb_bf39977uaa|rdnt=1|uxrgce=1|cuc=4yxckw8y|mel=100000|expw=1|dpvc=1|lastModification=1772809339225|tp=500,50,0|srbbv=2|agentUri=https://js-cdn.dynatracelabs.com/jstag/145e049b9b1/ruxitagent_ICA15789NPRTUVXfqrux_10333260303165926.js" data-config='{"revision":1772809339225,"beaconUri":"/rb_bf39977uaa","agentUri":"https://js-cdn.dynatracelabs.com/jstag/145e049b9b1/ruxitagent_ICA15789NPRTUVXfqrux_10333260303165926.js","environmentId":"4yxckw8y","modules":"ICA15789NPRTUVXfqrux"}' data-envconfig='{"tracestateKeyPrefix":"fb3278f3-79acea87"}' data-appconfig='{"app":"be718d0b11198899"}' crossorigin="anonymous" async></script>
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