class MyPieChart {

	constructor(userInteractDiv, pieChartCanvas, listRef, data){
		this.userInteractDiv = userInteractDiv;
		this.pieChartCanvas = pieChartCanvas;
        this.listRef = listRef;
		this.data = data;

		this.total = 0;
		this.mouseAngle = -1;
		this.initAnimValues = {index: 0, angle: 0};
        //console.log(this.pieChartCanvas);
        //this.init();
		//this.test();
	}

	test(){
		this.total++;
		var canvas = this.pieChartCanvas.getContext('2d');
		canvas.fillStyle = "#00ff00";
		canvas.fillRect(0,0, this.total, this.pieChartCanvas.height);
		//requestAnimationFrame(this.test.bind(this));
		requestAnimationFrame(this.init.bind(this));
	}

    chartAnim(){
		var lastAngle = 0;

		var chart = this.pieChartCanvas;
  		var canvas = chart.getContext('2d');
		//var canvas = this.pieChartCanvas.getContext('2d');
		const padding = 5;
		const center = {x: chart.width/2, y: chart.height/2};
		
  		canvas.clearRect(0, 0, chart.width, chart.height);
		canvas.shadowColor = "#000000";
		canvas.shadowOffsetX = 1;
		canvas.shadowOffsetY = 1;
		for(let i = 0; i < this.data.length; i++){
			canvas.beginPath();
			canvas.strokeStyle = "#000000";
			canvas.lineWidth = 1;
			var currentAngle = this.calcPercent(this.data[i].value);
			if(this.mouseAngle > lastAngle && this.mouseAngle < (currentAngle + lastAngle)){

				var offsetDegrees = (currentAngle / 2) + lastAngle;
				var offset = this.getPointOnCircle(center.x, center.y, padding * 2, offsetDegrees);
				var textOffset = this.getPointOnCircle(center.x, center.y, center.x/2, offsetDegrees);

				canvas.fillStyle = this.data[i].color;
				canvas.moveTo(offset.x, offset.y);
				canvas.arc(offset.x, offset.y, center.x - padding * 4, this.degreesToRadians(lastAngle), this.degreesToRadians(currentAngle + lastAngle), false);
				canvas.lineTo(offset.x, offset.y);

				canvas.closePath();
				canvas.stroke();
				canvas.fill();
			} else {
				canvas.fillStyle = this.data[i].color;
				canvas.arc(center.x, center.y, center.x - padding * 4, this.degreesToRadians(lastAngle), this.degreesToRadians(currentAngle + lastAngle), false);
				canvas.lineTo(center.x, center.y);

				canvas.closePath();

				canvas.fill();
			}
			
			lastAngle+= currentAngle;
		}
		lastAngle = 0;
		canvas.save();
		for(let i = 0; i < this.data.length; i++){

			var currentAngle = this.calcPercent(this.data[i].value);

			if(this.mouseAngle > lastAngle && this.mouseAngle < (currentAngle + lastAngle)){
				canvas.shadowColor = "#000000";
				canvas.shadowOffsetX = 2;
				canvas.shadowOffsetY = 2;
				canvas.fillStyle = "#ffffff";
				canvas.font = "30px Serif";
				canvas.fillText(this.data[i].text, textOffset.x, textOffset.y);
			}
			lastAngle+= currentAngle;
		}
		canvas.restore();

        requestAnimationFrame(this.chartAnim.bind(this));
		
	}

    initAnim(){
		if(this.initAnimValues.index === this.data.length){
			requestAnimationFrame(this.chartAnim.bind(this));
		} else {
			requestAnimationFrame(this.initAnim.bind(this));
			//setTimeout(this.initAnim.bind(this), 1);
		}
		var lastAngle = 0;

		var chart = this.pieChartCanvas;
  		var canvas = chart.getContext('2d');
		canvas.height = window.innerWidth;
		//var canvas = this.pieChartCanvas.getContext('2d');
		const padding = 5;
		const center = {x: chart.width/2, y: chart.height/2};

  		canvas.clearRect(0, 0, chart.width, chart.height);
		canvas.shadowColor = "#000000";
		canvas.shadowOffsetX = 1;
		canvas.shadowOffsetY = 1;

		//test to check if drawing works
		//canvas.fillStyle = "#00ff00";
		//canvas.fillRect(0,0, this.total, this.pieChartCanvas.height);
		
		for(let i = 0; i < this.data.length; i++){
			if(i > this.initAnimValues.index){
				break;
			}
			canvas.beginPath();
			canvas.strokeStyle = "#000000";
			canvas.lineWidth = 1;
			
			var currentAngle = this.calcPercent(this.data[i].value);
		
			canvas.fillStyle = this.data[i].color;
			if(this.initAnimValues.index === i && this.initAnimValues.angle < currentAngle){
				canvas.arc(center.x, center.y, center.x - padding * 4, this.degreesToRadians(lastAngle), this.degreesToRadians(this.initAnimValues.angle + lastAngle), false);
				this.initAnimValues.angle++;
				if(this.initAnimValues.angle >= currentAngle){
					this.initAnimValues.index++;
					this.initAnimValues.angle = 0;
				}
			} else {
				canvas.arc(center.x, center.y, center.x - padding * 4, this.degreesToRadians(lastAngle), this.degreesToRadians(currentAngle + lastAngle), false);
			}
			canvas.lineTo(center.x, center.y);
			canvas.closePath();
			canvas.fill();
			lastAngle+= currentAngle;
		}

	}


	init(){
 		this.pieChartCanvas.addEventListener(
			"mousemove",
			(event) => {
				this.mouseAngle = this.calcAngleFromMouse(event.offsetY, event.offsetX, this.pieChartCanvas.clientWidth/2);
			},
			false,
		);
		this.pieChartCanvas.addEventListener(
			"mouseout",
			(event) => {
				this.mouseAngle = -1;
			},
			false,
		);

		this.listRef.innerHTML = "";

		for(let j = 0; j < this.data.length; j++){
			var li = `<li><span style="background-color: ${this.data[j].color};"> _ </span>${this.data[j].value} - ${this.data[j].text}</li>`;
			this.listRef.innerHTML += li;
			this.total += parseInt(this.data[j].value, 10);
		}
		requestAnimationFrame(this.initAnim.bind(this));
	}

	randomColor(){
		return Math.floor(Math.random() * 0xffffff).toString(16);
	}

	randomNumber(){
		return Math.floor(Math.random() * 100);
	}

	calcPercent(value){
		var newVal = 360.0 * (value / this.total);
		return newVal;
	}

	getPointOnCircle(centerX, centerY, radius, angleInDegrees) {
		console.log(angleInDegrees);
		const angleInRadians = this.degreesToRadians(angleInDegrees);
		const x = centerX + radius * Math.cos(angleInRadians);
		const y = centerY + radius * Math.sin(angleInRadians);
		return { x, y };
	}

	calcAngleFromMouse(y, x, center){
		var newVal = Math.atan2(y-center, x-center) * 180 / Math.PI;
		if(newVal < 0){
			newVal = 180 - Math.abs(newVal) + 180;
		}
		return newVal;
	}

	degreesToRadians(degrees) {
		return degrees * (Math.PI / 180);
	}

	radiansToDegrees (radians) {
   		return radians * (180/Math.PI);
	}

}