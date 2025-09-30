<?php
if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:../index.php');
    exit;
}
?>

<style>


#table_exam_mark{
	padding-left:0 !important;	
	margin-left:0 !important;	
}

.noScroll{
	overflow-y:hidden;	
}

body { 
	overflow-y:scroll;
}
.form-control-feedback {
   pointer-events: auto;
}

.msk-set-width-tooltip + .tooltip > .tooltip-inner { 
     min-width:180px;
}
.msk-set-color-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
	 background-color:red;
}

.msk-fade {  
      
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.5s;
    animation-name: animatetop;
    animation-duration: 0.5s

}
.star1,.star2,.star3,.star4,.star5,.star6,.star7{
  font-size: 6vh;
  cursor: pointer;
}



.one {
  color: rgb(255, 0, 0);
}
 
.two {
  color: rgb(255, 106, 0);
}
 
.three {
  color: rgb(251, 255, 120);
}
 
.four {
  color: purple;
}
 
.five {
  color: rgb(24, 159, 14);
}

.checked {
  color: orange;
}
#modalBookSlotform .div-logo {
	float: left;
	height: 130px;
}

#modalBookSlotform .logo{
	float: left;
	width: 90px;
	height: 90px;
	margin-right: 10px;
	border-radius: 50%;
	text-align: center;
	background-color:#fff;
}

#modalBookSlotform .class-name{
	float: left;		
	margin-top:0;
	padding-top:0;			
}

#modalBookSlotform h1,#modalBookSlotform h2,#modalBookSlotform h3{
	margin-top:0;
	color:#0c807f;

}

#modalBookSlotform .class-address {
	float: left;
			
}

#modalBookSlotform .class-email {
	float: right;
	margin-right:15px;
	padding-right:0;
	color:white;
	background-color:#1ed7bd;
}


/* Add Animation */
@-webkit-keyframes animatetop {
    from {top:-300px; opacity:0} 
    to {top:0; opacity:1}
}

@keyframes animatetop {
    from {top:-300px; opacity:0}
    to {top:0; opacity:1}
}

/* #modalINV css  */

@media print{

	body{
		
		visibility: hidden;
	
	}

	#modalINV{
		
	   visibility: visible;
	
	}

	#divPhoto{
		display:none;	
	}

}

#modalINV .div-logo {
	float: left;
	height: 130px;
}

#modalINV .logo{
	float: left;
	width: 90px;
	height: 90px;
	margin-right: 10px;
	border-radius: 50%;
	text-align: center;
	background-color:#fff;
}

#modalINV .class-name{
	float: left;		
	margin-top:0;
	padding-top:0;			
}

#modalINV h1,#modalINV h2,#modalINV h3{
	margin-top:0;
	color:#8860a7;

}

#modalINV .class-address {
	float: left;
			
}

#modalINV .class-email {
	float: right;
	margin-right:15px;
	padding-right:0;
	color:white;
	background-color:#8860a7;
}

#modalINV th{			
	background-color:#8860a7;
	color:white;
}
#modalINV .std-name{
	color:#8860a7;
	font-size:16px;
}
#modalINV #h1{
display:none;	
}

#modalINV .pdetail1 {
	padding:0;
	float:right;
	margin-right:7px; 
	
}

#modalINV .pdetail2 {
	float: right;
	
}

@media print{

#modalINV .logo{
		background-color:#8860a7 !important;	
	}

#modalINV h1,#modalINV h2,#modalINV h3,#modalINV .std-name{
		color:#8860a7 !important;	
	}
	
	
#modalINV .table-bordered th{
			
		color:white!important;
		background-color:#8860a7 !important;		
				
	}
#modalINV .class-email {
		color:white!important;
		background-color:#8860a7 !important;
		
} 
	
#modalINV .panel{
		border:hidden!important;
}
#modalINV #btn1,#modalINV .panel-footer ,#modalINV .msk-heading {
		display:none;
			
}
	
#modalINV #h1{
		display:inline;	
}

#modalINV .close{
		display:none;	
}
	
@-moz-document url-prefix() {
		
	.panel{
		
		margin:0;
		padding:0;
	}
	#modalINV{
		
		margin:0!important;
		padding:0!important;
		position:absolute;
		left:-150px;
	}
	@page{
		margin:0;
		padding:0;	
	}

}


/* #modalINV css  */

@media print{

	body{
		
		visibility: hidden;
	
	}

	#modalINV{
		
	   visibility: visible;
	
	}

	#divPhoto{
		display:none;	
	}

}

#modalINV .div-logo {
	float: left;
	height: 130px;
}

#modalINV .logo{
	float: left;
	width: 90px;
	height: 90px;
	margin-right: 10px;
	border-radius: 50%;
	text-align: center;
	background-color:#fff;
}

#modalINV .class-name{
	float: left;		
	margin-top:0;
	padding-top:0;			
}

#modalINV h1,#modalINV h2,#modalINV h3{
	margin-top:0;
	color:#8860a7;

}

#modalINV .class-address {
	float: left;
			
}

#modalINV .class-email {
	float: right;
	margin-right:15px;
	padding-right:0;
	color:white;
	background-color:#8860a7;
}

#modalINV th{			
	background-color:#8860a7;
	color:white;
}
#modalINV .std-name{
	color:#8860a7;
	font-size:16px;
}
#modalINV #h1{
display:none;	
}


@media print{

#modalINV .logo{
		background-color:#8860a7 !important;	
	}

#modalINV h1,#modalINV h2,#modalINV h3,#modalINV .std-name{
		color:#8860a7 !important;	
	}
	
	
#modalINV .table-bordered th{
			
		color:white!important;
		background-color:#8860a7 !important;		
				
	}
#modalINV .class-email {
		color:white!important;
		background-color:#8860a7 !important;
		
} 
	
#modalINV .panel{
		border:hidden!important;
}
#modalINV #btn1,#modalINV .panel-footer ,#modalINV .msk-heading {
		display:none;
			
}
	
#modalINV #h1{
		display:inline;	
}

#modalINV .close{
		display:none;	
}
	
@-moz-document url-prefix() {
		
	.panel{
		
		margin:0;
		padding:0;
	}
	#modalINV{
		
		margin:0!important;
		padding:0!important;
		position:absolute;
		left:-150px;
	}
	@page{
		margin:0;
		padding:0;	
	}

}
}
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

<!-- //MSK-00148 modalviewform-->
   
<div class="modal fade" id="modalBookSlotform" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="modalTitle">Available Slots</h4>
      </div>

      <div class="modal-body">
        <div id="slot-container">Loading.</div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-success" onclick="submitBooking()">Book Selected Slots</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<!-- //MSK-00148 modalviewform-->
   
<div class="modal fade" id="modalBookSlotform1" tabindex="-1" role="dialog" aria-labelledby="modalTitle1" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="modalTitle1">Available Slots</h4>
      </div>

      <div class="modal-body">
        <div id="slot-container1">Loading.</div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-success" onclick="submitBooking1()">Book Selected Slots</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<script>

let returnToUpdateForm = false;

function openBookSlotModal(el) {
  returnToUpdateForm = true; // flag to reopen the previous modal later
  $('#modalUpdateform').modal('hide');

  // Slight delay to allow modal hide animation
  setTimeout(() => {
    showBookSlotModal(el); // your existing slot modal handler
    $('#modalBookSlotform').modal('show');
  }, 300);
}

function openBookSlotModal1(el) {
  returnToUpdateForm = true; // flag to reopen the previous modal later
  $('#modalUpdateform2').modal('hide');

  // Slight delay to allow modal hide animation
  setTimeout(() => {
	//console.log('Timeout triggered'); 
    showBookSlotModal1(el); // your existing slot modal handler
    $('#modalBookSlotform1').modal('show');
  }, 300);
}

$('#modalBookSlotform').on('hidden.bs.modal', function () {
   $('.modal-backdrop').remove(); // clean up leftover backdrop
  if (returnToUpdateForm) {
    $('#modalUpdateform').modal('show');
     $('body').addClass('modal-open'); // ensure body scroll lock is restored
    returnToUpdateForm = false;
  }
});

// Ensure modal B is always clickable when reopened
$('#modalBookSlotform').on('shown.bs.modal', function () {
    $('.modal-backdrop').last().css('z-index', 1040);
    $(this).css('z-index', 1050);
});

$('#modalBookSlotform1').on('hidden.bs.modal', function () {
   $('.modal-backdrop').remove(); // clean up leftover backdrop
  if (returnToUpdateForm) {
    $('#modalUpdateform2').modal('show');
         $('body').addClass('modal-open'); // ensure body scroll lock is restored
    returnToUpdateForm = false;
  }
});

$('#modalBookSlotform1').on('shown.bs.modal', function () {
    $('.modal-backdrop').last().css('z-index', 1040);
    $(this).css('z-index', 1050);
});

function showBookSlotModal(el) {
  const data = el.getAttribute('data-id').split(',');
  const std_id = data[0];
  const subject_id = data[1];
  //console.log(subject_id);
  const modal = document.querySelector('#modalBookSlotform');
  document.getElementById('slot-container').innerHTML = 'Loading...';
  modal.setAttribute('data-std-id', std_id);
  modal.setAttribute('data-subject-id', subject_id);
  // Open modal
  $(modal).modal('show');

  // AJAX to fetch slot info
  const xhr = new XMLHttpRequest();
  xhr.open('POST', '../model/get_slots.php', true);
  xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
  xhr.onload = function () {
	//console.log(this.responseText);
    if (this.status === 200) {
        //console.log(this.responseText);
      const response = JSON.parse(this.responseText);
      renderSlots(response);
      document.addEventListener('click', function(e) {
  if (e.target.classList.contains('slot-radio')) {
    if (e.target.dataset.waschecked === 'true') {
      e.target.checked = false;
      e.target.dataset.waschecked = 'false';
    } else {
      document.querySelectorAll(`input[name="${e.target.name}"]`).forEach(r => r.dataset.waschecked = 'false');
      e.target.dataset.waschecked = 'true';
    }
  }
});

    }
  };
  xhr.send(`subject_id=${subject_id}&std_id=${std_id}`);
}

function showBookSlotModal1(el) {
  const data = el.getAttribute('data-id').split(',');
  const std_id = data[0];
  const subject_id = data[1];
  //console.log(subject_id);
  const modal = document.querySelector('#modalBookSlotform1');
  document.getElementById('slot-container1').innerHTML = 'Loading...';
  modal.setAttribute('data-std-id', std_id);
  modal.setAttribute('data-subject-id', subject_id);
  // Open modal
  $(modal).modal('show');

  // AJAX to fetch slot info
  const xhr = new XMLHttpRequest();
  xhr.open('POST', '../model/get_slots.php', true);
  xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
  xhr.onload = function () {
	//console.log(this.responseText);
    if (this.status === 200) {
        //console.log(this.responseText);
      const response = JSON.parse(this.responseText);
      renderSlots1(response);
      document.addEventListener('click', function(e) {
  if (e.target.classList.contains('slot-radio')) {
    if (e.target.dataset.waschecked === 'true') {
      e.target.checked = false;
      e.target.dataset.waschecked = 'false';
    } else {
      document.querySelectorAll(`input[name="${e.target.name}"]`).forEach(r => r.dataset.waschecked = 'false');
      e.target.dataset.waschecked = 'true';
    }
  }
});

    }
  };
  xhr.send(`subject_id=${subject_id}&std_id=${std_id}`);
}

function renderSlots(data) {
  let html = '';
  for (const day in data) {
    html += `<h5>${day}</h5>`;
    html += '<div class="row">';
    data[day].forEach(slot => {
      const disabled = slot.available ? '' : 'disabled';
      const labelClass = slot.available ? 'btn-success' : 'btn-secondary';
      const id = `${day}_${slot.slot_id}`;
      html += `
        <div class="col-md-6">
          <div class="form-check">
            <input class="form-check-input slot-radio" type="radio" name="slot_${day}" id="${id}" value="${slot.slot_id}" ${disabled}>
            <label class="btn ${labelClass} form-check-label w-100" for="${id}">
  ${formatTimeRange(slot.start_time, slot.end_time)} ${slot.available ? '' : '(Booked)'}
</label>
          </div>
        </div>
      `;
    });
    html += '</div><hr>';
  }
  document.getElementById('slot-container').innerHTML = html;
}

function renderSlots1(data) {
  let html = '';
  for (const day in data) {
    html += `<h5>${day}</h5>`;
    html += '<div class="row">';
    data[day].forEach(slot => {
      const disabled = slot.available ? '' : 'disabled';
      const labelClass = slot.available ? 'btn-success' : 'btn-secondary';
      const id = `${day}_${slot.slot_id}`;
      html += `
        <div class="col-md-6">
          <div class="form-check">
            <input class="form-check-input slot-radio" type="radio" name="slot_${day}" id="${id}" value="${slot.slot_id}" ${disabled}>
            <label class="btn ${labelClass} form-check-label w-100" for="${id}">
  ${formatTimeRange(slot.start_time, slot.end_time)} ${slot.available ? '' : '(Booked)'}
</label>
          </div>
        </div>
      `;
    });
    html += '</div><hr>';
  }
  document.getElementById('slot-container1').innerHTML = html;
}

function submitBooking() {
  const selected = Array.from(document.querySelectorAll('.slot-radio:checked')).map(el => el.value);
  if (selected.length === 0) {
    alert("Please select at least one slot.");
    return;
  }

  const std_id = document.querySelector('#modalBookSlotform').getAttribute('data-std-id');
  const subject_id = document.querySelector('#modalBookSlotform').getAttribute('data-subject-id');

  const xhr = new XMLHttpRequest();
  xhr.open('POST', '../model/book_course_slots.php', true);
  xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

  xhr.onload = function () {
    if (this.status === 200) {
      //  console.log(this.responseText);
      const response = JSON.parse(this.responseText);
     /* if (response.success) {
        alert("Record updated successfully. Check your timetable now.");
        $('#modalBookSlotform').modal('hide'); // close modal
      } */
	   if (response.success) {
  alert("Slot booked successfully. Proceed to pay to secure your booking.");
  $('#modalBookSlotform').modal('hide');

  setTimeout(() => {
    if (returnToUpdateForm) {
      $('#modalUpdateform').modal('show');
	  $('body').addClass('modal-open');
      returnToUpdateForm = false;
    }
  }, 300);
}else {
        alert("You have already booked. Proceed to pay to secure your booking.");
        $('#modalBookSlotform').modal('hide');
      }
    }
  };

  const postData = `std_id=${encodeURIComponent(std_id)}&subject_id=${encodeURIComponent(subject_id)}&slots=${encodeURIComponent(JSON.stringify(selected))}`;
  xhr.send(postData);
}


function submitBooking1() {
  const selected = Array.from(document.querySelectorAll('.slot-radio:checked')).map(el => el.value);
  if (selected.length === 0) {
    alert("Please select at least one slot.");
    return;
  }

  const std_id = document.querySelector('#modalBookSlotform1').getAttribute('data-std-id');
  const subject_id = document.querySelector('#modalBookSlotform1').getAttribute('data-subject-id');

  const xhr = new XMLHttpRequest();
  xhr.open('POST', '../model/book_course_slots.php', true);
  xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

 xhr.onload = function () {
  if (this.status === 200) {
    const response = JSON.parse(this.responseText);

    if (response.success) {
      if (response.status === 'partial') {
        alert("Some new slots were booked. You had already booked others. Proceed to pay.");
      } else if (response.status === 'new') {
        alert("Slot(s) booked successfully. Proceed to pay to secure your booking.");
      }
      $('#modalBookSlotform1').modal('hide');

      setTimeout(() => {
        if (returnToUpdateForm) {
          $('#modalUpdateform2').modal('show');
          $('body').addClass('modal-open');
          returnToUpdateForm = false;
        }
      }, 300);
    } else {
      if (response.status === 'already_all') {
        alert("You have already booked these slots. Proceed to pay.");
              $('#modalBookSlotform1').modal('hide');

      setTimeout(() => {
        if (returnToUpdateForm) {
          $('#modalUpdateform2').modal('show');
          $('body').addClass('modal-open');
          returnToUpdateForm = false;
        }
      }, 300);
      } else {
        alert(response.message || "Booking failed. Try again.");
      }
    }
  }
};


  const postData = `std_id=${encodeURIComponent(std_id)}&subject_id=${encodeURIComponent(subject_id)}&slots=${encodeURIComponent(JSON.stringify(selected))}`;
  xhr.send(postData);
}


function formatToFullDate(datetimeStr) {
  const date = new Date(datetimeStr);

  const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
  const months = [
    "January", "February", "March", "April", "May", "June", "July",
    "August", "September", "October", "November", "December"
  ];

  const dayName = days[date.getDay()];
  const day = date.getDate();
  const monthName = months[date.getMonth()];
  const year = date.getFullYear();

  const hours = String(date.getHours()).padStart(2, '0');
  const minutes = String(date.getMinutes()).padStart(2, '0');

  return `${dayName} ${day} ${monthName} ${year} ${hours}:${minutes}`;
}


function formatTimeRange(start, end) {
  const date = new Date(start);
  const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
  const months = [
    "January", "February", "March", "April", "May", "June", "July",
    "August", "September", "October", "November", "December"
  ];

  const dayName = days[date.getDay()];
  const day = date.getDate();
  const monthName = months[date.getMonth()];
  const year = date.getFullYear();

  const startHours = String(date.getHours()).padStart(2, '0');
  const startMinutes = String(date.getMinutes()).padStart(2, '0');

  const endDate = new Date(end);
  const endHours = String(endDate.getHours()).padStart(2, '0');
  const endMinutes = String(endDate.getMinutes()).padStart(2, '0');

  return `${monthName} ${year}, ${startHours}:${startMinutes} – ${endHours}:${endMinutes}`;
}


</script>

</div><!-- /.content-wrapper -->