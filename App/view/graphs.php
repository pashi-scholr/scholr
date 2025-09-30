
<?php $get_active_account=$_SESSION['type'];
$index=$_SESSION['index_number'];?>
<?php if($get_active_account=='Admin'):?>
<script>
document.addEventListener("DOMContentLoaded", function () {
//For Admin
/*
var chart = new CanvasJS.Chart("chartContainer2", {
	animationEnabled: true,
	theme: "light2",
	title:{
		text: "Student Course Chart"
	},
	data: [{        
		type: "line",
      	indexLabelFontSize: 16,
		dataPoints: [
			{ y: 450 },
			{ y: 414},
			{ y: 520, indexLabel: "\u2191 highest",markerColor: "red", markerType: "triangle" },
			{ y: 460 },
			{ y: 450 },
			{ y: 500 },
			{ y: 480 },
			{ y: 480 },
			{ y: 410 , indexLabel: "\u2193 lowest",markerColor: "DarkSlateGrey", markerType: "cross" },
			{ y: 500 },
			{ y: 480 },
			{ y: 510 }
		]
	}]
});
chart.render();



var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	theme: "light2",
	title:{
		text: "Site Traffic"
	},
	axisX:{
		valueFormatString: "DD MMM",
		crosshair: {
			enabled: true,
			snapToDataPoint: true
		}
	},
	axisY: {
		title: "Number of Visits",
		includeZero: true,
		crosshair: {
			enabled: true
		}
	},
	toolTip:{
		shared:true
	},  
	legend:{
		cursor:"pointer",
		verticalAlign: "bottom",
		horizontalAlign: "left",
		dockInsidePlotArea: true,
		itemclick: toogleDataSeries
	},
	data: [{
		type: "line",
		showInLegend: true,
		name: "Total Visit",
		markerType: "square",
		xValueFormatString: "DD MMM, YYYY",
		color: "#F08080",
		dataPoints: [
			{ x: new Date(2017, 0, 3), y: 650 },
			{ x: new Date(2017, 0, 4), y: 700 },
			{ x: new Date(2017, 0, 5), y: 710 },
			{ x: new Date(2017, 0, 6), y: 658 },
			{ x: new Date(2017, 0, 7), y: 734 },
			{ x: new Date(2017, 0, 8), y: 963 },
			{ x: new Date(2017, 0, 9), y: 847 },
			{ x: new Date(2017, 0, 10), y: 853 },
			{ x: new Date(2017, 0, 11), y: 869 },
			{ x: new Date(2017, 0, 12), y: 943 },
			{ x: new Date(2017, 0, 13), y: 970 },
			{ x: new Date(2017, 0, 14), y: 869 },
			{ x: new Date(2017, 0, 15), y: 890 },
			{ x: new Date(2017, 0, 16), y: 930 }
		]
	},
	{
		type: "line",
		showInLegend: true,
		name: "Unique Visit",
		lineDashType: "dash",
		dataPoints: [
			{ x: new Date(2017, 0, 3), y: 510 },
			{ x: new Date(2017, 0, 4), y: 560 },
			{ x: new Date(2017, 0, 5), y: 540 },
			{ x: new Date(2017, 0, 6), y: 558 },
			{ x: new Date(2017, 0, 7), y: 544 },
			{ x: new Date(2017, 0, 8), y: 693 },
			{ x: new Date(2017, 0, 9), y: 657 },
			{ x: new Date(2017, 0, 10), y: 663 },
			{ x: new Date(2017, 0, 11), y: 639 },
			{ x: new Date(2017, 0, 12), y: 673 },
			{ x: new Date(2017, 0, 13), y: 660 },
			{ x: new Date(2017, 0, 14), y: 562 },
			{ x: new Date(2017, 0, 15), y: 643 },
			{ x: new Date(2017, 0, 16), y: 570 }
		]
	}]
});
chart.render();
*/
function toogleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	} else{
		e.dataSeries.visible = true;
	}
	chart.render();
}



 function TopsCourse(){
//MSK-00104
var Id="top";
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				
				var myArray1 = xhttp.responseText;
				const datas = JSON.parse(myArray1);
				var truedata=eval(datas);
				//console.log(truedata[1]);

				let resultArray = [];
				for (let key in datas) {
  if (datas.hasOwnProperty(key)) {  // Optional: check if the property is the datasect's own (not inherited)
    console.log(key + ': ' + datas[key]);
	num=Number(datas[key]);
	stringKey=String(key)
	resultArray.push(stringKey ,num);
  }
}
//console.log(resultArray);
var chart = new CanvasJS.Chart("chartContainer1", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title:{
		text: "Top Courses"
	},
	axisY: {
		title: "Number of students"
	},
	data: [{        
		type: "column",  
		showInLegend: true, 
		legendMarkerColor: "grey",
		legendText: "Scholr offered",
		dataPoints: [      
			{ y:resultArray[1] , label: resultArray[0] },
			{ y:resultArray[3] ,  label:  resultArray[2] },
			{ y:resultArray[5] ,  label:  resultArray[4] },
			{ y: resultArray[7],  label:  resultArray[6] },
			{ y: resultArray[9],  label:  resultArray[8] },
			{ y: resultArray[11], label:  resultArray[10] }/*,
			{ y: resultArray[13],  label:  resultArray[12] },
			{ y: resultArray[15],  label:  resultArray[14] }*/
		]
	}]
});
chart.render();
    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_top_courses.php?id=" + Id , true);												
  	xhttp.send();//MSK-00105-Ajax End
};

	 

TopsCourse();


function toogleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	} else{
		e.dataSeries.visible = true;
	}
	chart.render();
}


});
</script>

<?php elseif($get_active_account=="Teacher"):?>
    <script>
document.addEventListener("DOMContentLoaded", function () {

//For Teacher
/*
var chart = new CanvasJS.Chart("chartContainer12", {
	animationEnabled: true,
	theme: "light2",
	title:{
		text: "Student Course Chart"
	},
	data: [{        
		type: "line",
      	indexLabelFontSize: 16,
		dataPoints: [
			{ y: 450 },
			{ y: 414},
			{ y: 520, indexLabel: "\u2191 highest",markerColor: "red", markerType: "triangle" },
			{ y: 460 },
			{ y: 450 },
			{ y: 500 },
			{ y: 480 },
			{ y: 480 },
			{ y: 410 , indexLabel: "\u2193 lowest",markerColor: "DarkSlateGrey", markerType: "cross" },
			{ y: 500 },
			{ y: 480 },
			{ y: 510 }
		]
	}]
});
chart.render();
*/
function toogleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	} else{
		e.dataSeries.visible = true;
	}
	chart.render();
}



function toogleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	} else{
		e.dataSeries.visible = true;
	}
	chart.render();
}



 function TopsCourse1(){
//MSK-00104
var Id="top";
var myindex=<?php echo $index;?>;
	var xhttp = new XMLHttpRequest();//MSK-00105-Ajax Start  
  		xhttp.onreadystatechange = function() {
    		if (this.readyState == 4 && this.status == 200) {
				//MSK-00107 
				
				var myArray1 = xhttp.responseText;
				//console.log(myArray1);

				const datas = JSON.parse(myArray1);
				var truedata=eval(datas);
				
				let resultArray = [];
				for (let key in datas) {
  if (datas.hasOwnProperty(key)) {  // Optional: check if the property is the datasect's own (not inherited)
   // console.log(key + ': ' + datas[key]);
	num=Number(datas[key]);
	stringKey=String(key)
	resultArray.push(stringKey ,num);
  }
}
console.log(resultArray);
var chart = new CanvasJS.Chart("chartContainer13", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title:{
		text: "My Top Courses"
	},
	axisY: {
		title: "Number of students"
	},
	data: [{        
		type: "column",  
		showInLegend: true, 
		legendMarkerColor: "grey",
		legendText: "Scholr offered",
		dataPoints: [      
			{ y:resultArray[1] , label: resultArray[0] },
			{ y:resultArray[3] ,  label:  resultArray[2] },
			{ y:resultArray[5] ,  label:  resultArray[4] }
		]
	}]
});
chart.render();
    		}
			
  		};	
		
    xhttp.open("GET", "../model/get_top_courses_educator.php?id=" + Id + "&index_number="+myindex, true);												
  	xhttp.send();//MSK-00105-Ajax End
};

	 

TopsCourse1();

});
</script>
<?php endif?>