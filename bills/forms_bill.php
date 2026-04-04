<?php
  include_once (dirname(__DIR__).'\auth\bootstrap.php');
  include_once (dirname(__DIR__).'/auth/auth.php');
?>
<head>
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
        <link rel="stylesheet" href="/resources/demos/style.css">
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>
        <script>
            $( function() {
              $("#datepicker").datepicker({ dateFormat: 'dd/mm/yy'});
            });
             $( function() {
                  $('#timeFrequencyMonthly').on('change', function() {
                      if ($(this).is(':checked')) {
                      // Target your div and remove the class
                      $('#monthly').removeClass('hidden');
                  }
              }
          )
        });
      </script>
</head>
<form method="POST" action="<?php echo "./".$action;?>">  
        <div class="mb-5 width-50">
          <label for="category" class="block mb-2 text-sm font-medium text-gray-900">Category</label>
          <input type="hidden" name="id" value="<?php echo isset($bill) && $_SERVER['REQUEST_METHOD'] == 'GET'? $bill->get_billid() : ""?>">
          <select id="category" name="category" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="" required >
          <span><?php echo isset($bill) ? "is empty" : "is not empty"  ?></span>
          <?php foreach($result as $row) { ?>
              <?php if(isset($bill)) {?>
                <?php if ($row["CategoryID"] === $bill->get_categoryid()) {?>
                  <option value="<?php echo $row["CategoryID"]?>" selected><?php echo $row["CategoryName"]?></option>
                  <?php }}?>
                <option value="<?php echo $row["CategoryID"]?>"><?php echo $row["CategoryName"]?></option>
           <?php }?>
         </select>
        </div>
        <div class="mb-5 width-50">
          <label for="description" class="block mb-2 text-sm font-medium text-gray-900">Description</label>
          <input type="text" id="description" name="description"  value="<?php echo isset($bill) && $_SERVER['REQUEST_METHOD'] == 'GET' ? $bill->get_description() : ""?>" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="" required />
        </div>
         <div class="mb-5 width-50">
          <label for="bill_value" class="block mb-2 text-sm font-medium text-gray-900">Value</label>
          <input type="number" step="0.01" id="bill_value" value="<?php echo isset($bill) && $_SERVER['REQUEST_METHOD'] == 'GET' ?  $bill->get_billvalue() : ""?>" name="bill_value" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="R$" required min="0.00" step="0.01" required />
        </div>
         <div class="mb-5 width-50">
          <label for="date_of_payment" class="block mb-2 text-sm font-medium text-gray-900">Date</label>
          <input type="text" id="datepicker" value="<?php echo isset($bill) && $_SERVER['REQUEST_METHOD'] == 'GET' ? $bill->get_dateofpayment() : ""?>" name="date_of_payment" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"/>
        </div>
        <div class="flex flex-row mb-5 width-50">
         <div class="mb-5 width-50">
          <span for="timeFrequency" class="block mb-2 text-sm font-medium text-gray-900">Recurring</span>
          <input type="radio" name="timeFrequency" value="DAILY" id="timeFrequencydaily"/>
          <label for="timeFrequencydaily">DAILY</label><br>
          <input type="radio" name="timeFrequency" value="MONTHLY" id="timeFrequencyMonthly"/>
          <label for="timeFrequencyMonthly">MONTHLY</label><br>
          <input type="radio" name="timeFrequency" value="YEARLY" id="timeFrequencyYearly"/>
          <label for="timeFrequencyYearly">YEARLY</label><br>
         </div>
          <div class="mb-5 width-50 flex flex-row hidden"id="monthly">
                <label for="dayofthemonth">Day</label>
                <input type="text" name="dayofthemonth" id="dayofthemonth" class="w-10 h-10"/>
                <label for="numberofmonths">Of Every</label>
                <input type="text" name="dayofthemonth" id="numberofmonths" class="w-10 h-10"/>
            </div>
         </div>
          <div class="mb-5">
             <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Submit</button>
          </div>         
</form>
