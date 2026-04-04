
<script type="text/javascript">

  const typeofItemCategory = {
    field:"categoryid",
    message:"Do you really want to delete this category ?",
    url:"http://localhost/tracking/categories/deleteRequest.php"
  };


  document.getElementById('message').innerHTML = typeofItemCategory.message

function toggleModal(id) {
  document.getElementById(typeofItemCategory.field).value = id;
  const modal = document.getElementById('popup-modal');
  modal.classList.toggle('hidden');
} 

function sendAjaxRequest() {
  const url = typeofItemCategory.url;
  const data = { categoryID: document.getElementById(typeofItemCategory.field).value};

  
fetch(url, {
    method: 'POST', // Specify the method
    headers: {
        'Content-Type': 'application/json', // Indicate the data format
    },
    body: JSON.stringify(data), // Convert the data object to a JSON string
})
.then((response) => (response.text())) // Parse the JSON response
.then(text => {
    console.log('Raw Response: ',text);
    return JSON.parse(text);
})
.then(json => {
   const message = json?.message ?? json?.data?.message ?? json?.msg;
   document.getElementById("confirmation").classList.add('hidden');
   document.getElementById("message").innerText = message;
   console.log('PARSED JSON:', json);
})
.catch((error) => {
    console.log(error);
    document.getElementById("message").innerText = error;
});

}
</script>

<!-- Modal Overlay & Content Container -->
<div id="popup-modal" class="fixed inset-0 flex items-center justify-center bg-black/40 hidden">
  
  
  <!-- Modal content -->
  <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
    <!-- Modal Header -->
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-xl font-semibold">Delete Confirmation</h3>

      <button onclick="toggleModal()" class="text-gray-500 hover:text-gray-700">
        &times; <!-- Close symbol (X) -->
      </button>
    </div>
    
    <span id="message"></span>
    </br>
    <input type="hidden" name="fieldstore" id="fieldstore"/>

    <!-- Modal Body -->
     <div id="confirmation">
        <span id="message"></span>
         <div class="flex flex-row p-4 gap-4">
        <div class="p4">
            <button class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded" title="confirm" type="button" onclick="sendAjaxRequest()">Confirm</button>
        </div>
        <div class="p4">
            <button class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded" title="cancel" type="button" onclick="toggleModal()">Cancel</button>
        </div>
      </div>
    </div>
    
    <!-- Modal Footer -->
    <div class="mt-4 flex justify-end">
      <button onclick="toggleModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
        Close
      </button>
    </div>
  </div>

</div>