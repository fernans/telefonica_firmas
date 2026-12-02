<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=400px, user-scalable=no">
	<script type="text/javascript">
		var drawing=false;
		var out=false;
		var lastx,lasty;
		var canvas;
		var context;
		var modified=false;
		
		function getMousePos(evt) {
		    var rect = canvas.getBoundingClientRect();
		    if (evt.touches) {
				if (evt.touches.length>0) {
					return {
						x: evt.touches[0].clientX-rect.left,
						y: evt.touches[0].clientY-rect.top
					}
				}
		    } else { 
		        return {
		         x: evt.clientX - rect.left,
		         y: evt.clientY - rect.top
		       };
		   }
		}
		
		function startDraw(e) {
		  if (!e) e=event;
		  if (e.target.nodeName=="CANVAS") e.preventDefault();
		  drawing=true;
		  var pos=getMousePos(e);
		  context.moveTo(pos.x,pos.y);
		}
		function endDraw(e) {
		  lineDraw(e);
		  drawing=false;
		}
		function lineDraw(e) {
		  if (e.target.nodeName=="CANVAS") e.preventDefault();
		  if (drawing) {
		    var pos=getMousePos(e);
		    if (out) {
		      context.moveTo(pos.x,pos.y);
		      out=false;
		    } else {
		      context.lineTo(pos.x,pos.y);
		      context.stroke();
		      if (e.target.nodeName=="CANVAS") {
		      	modified=true;
		      }
		    }
		  }
		}
		
		function borrarCanvas() {
		  context.clearRect(0, 0, canvas.width, canvas.height);
		  context.fillStyle="#FFFFFF";
		  context.fillRect(0, 0, canvas.width, canvas.height);
		  context.strokeStyle="#000000";
		  context.lineWidth=3;
		  context.beginPath();
		  modified=false;
		}
		
		function reqListener() {
  			//console.log(this.responseText);
  			var hora=(new Date().getTime())-initTime;
  			document.getElementById("output").innerHTML=document.getElementById("output").innerHTML+"#"+this.name+" : "+hora+"ms : "+this.responseText+"<br/>";
		};			
		function enviarCanvas() {
			if (modified) {
		  		var canvasData = canvas.toDataURL("image/png");
		  		document.getElementById("output").innerHTML="";
		  		initTime=new Date().getTime();
		  		cuantos=document.getElementById("num").value;
		  		for (i=0;i<cuantos;i++) {
			  		var ajax = new XMLHttpRequest();
			  		ajax.name=i+1;
					ajax.onload = reqListener;
					ajax.open("POST","firmaSave.php",true); // async
					ajax.setRequestHeader("Content-Type", "application/upload");
					ajax.send(canvasData );
				}
			} else {
				alert("No has firmado.")
			}
		}
		
		var initTime;
		var clock;
		var activo=false;
		function stop() {
			activo=false;
		}
		function start() {
			activo=true;
		}
		function myTimer() {
			var d=new Date();
			//var t=d.toLocaleTimeString();
			var t=d.getHours()+":"+d.getMinutes()+":"+d.getSeconds()+"."+d.getMilliseconds()
			document.getElementById("hora").innerHTML=d.getHours();
			document.getElementById("min").innerHTML=d.getMinutes();
			document.getElementById("sec").innerHTML=d.getSeconds();
			document.getElementById("mili").innerHTML=d.getMilliseconds();
			document.getElementById("act").checked=activo;
			// trigger send
			if (activo) {
				if (d.getMinutes()==document.getElementById("minuto").value) {
					stop();
					enviarCanvas();
				}
			}
		}
		
		
		
		window.onload=function () {
		  window.scroll(0,0);
		  canvas=document.getElementById("canvas");
		  context=canvas.getContext("2d");
		  borrarCanvas();
		  window.onmousedown=startDraw;
		  canvas.onmousedown=startDraw;
		  window.onmouseup=endDraw;
		  canvas.onmouseup=endDraw;
		  canvas.onmousemove=lineDraw;
		  canvas.onmouseout=function() {out=true;}
		  canvas.addEventListener("touchstart", startDraw, false);
		  canvas.addEventListener("touchmove", lineDraw, true);
		  canvas.addEventListener("touchend", endDraw, false);
		  var ahora=new Date();
	 	  document.getElementById("minuto").value=ahora.getMinutes();
		  clock=setInterval(function(){myTimer()},100);
		}
		
		
		function SetCookie(cookieName,cookieValue,nDays) {
		 	var today = new Date();
		 	var expire = new Date();
		 	if (nDays==null || nDays==0) nDays=1;
		 		expire.setTime(today.getTime() + 3600000*24*nDays);
		 		document.cookie = cookieName+"="+escape(cookieValue)+";expires="+expire.toGMTString();
		}
		//*/
	</script>
	<link rel="stylesheet" href="app.css" type="text/css" media="screen" charset="utf-8"/>
</head>
<body>
	<div id="wrap">
		<div id="header">&nbsp;</div>
		<div id="content">
			<div id="main">
				<!-- Main content start -->
				Firma aqui:<br/>
				<canvas id="canvas" width="320" height="180" >No Canvas</canvas><br/>
				<!-- Main content end -->
			</div>
			<div id="side">
				<div id="innerside">
					<input type="button" id="clear" value="CLEAR" onclick="borrarCanvas();" />
				</div>
				<div id="innerside">
					<input type="button" id="send" value="SEND" onclick="enviarCanvas();" />
				</div>
			</div>
			<div align="center">
				<div align="center" style="padding: 10px; border: 1px solid black; width:30%;">
					<div align="left">
						Numero de Envios: <input type="number" id="num" value="128" size="4" /><br/>
						Enviar en minuto: &nbsp; <input type="number" value="00" id="minuto" size="4"></input>
							<input type="button" value="start" onclick="start();"/>
							<input type="button" value="stop" onclick="stop();"/>
							<input type="checkbox" id="act" checked="false" readonly/>activo<br/>
						Hora actual: &nbsp; &nbsp; &nbsp; &nbsp;<span id="hora"></span>:<span id="min" style="color: red;"></span>:<span id="sec"></span>.<span id="mili"></span>
					</div>
					<div id="output" style="border: 1px solid black; width: 80%;">
						...
					</div>
				</div>
			</div>
		</div>
	</div>

</body>
</html>
