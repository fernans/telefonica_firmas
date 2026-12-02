<?php
  // Check if 'IdCookie' is set
  if (isset($_COOKIE["locked"]) && $_COOKIE["locked"]=="true") {
  	include("locked.php");
  	exit;
  }
?>
<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=1920px, user-scalable=yes">
	<script>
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
						//x: evt.touches[0].pageX,
						//y: evt.touches[0].pageY
						//x: evt.touches[0].clientX+document.body.screenLeft,
						//y: evt.touches[0].clientY+document.body.screenTop
						//x: evt.touches[0].clientX+document.documentElement.screenLeft,
						//y: evt.touches[0].clientY+document.documentElement.screenTop
						//x: evt.touches[0].pageX-this.offsetLeft,
						//y: evt.touches[0].pageY-this.offsetTop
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
		  e.preventDefault();
		  drawing=true;
		  var pos=getMousePos(e);
		  context.moveTo(pos.x,pos.y);
		}
		function endDraw(e) {
		  lineDraw(e);
		  drawing=false;
		}
		function lineDraw(e) {
		  e.preventDefault();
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
		
		window.onload=function () {
			window.scroll(0,0);
			canvas=document.getElementById("canvas");
			context=canvas.getContext("2d");
			borrarCanvas();
			if (window.navigator.msPointerEnabled) {
				  canvas.addEventListener("MSPointerDown", startDraw, false);
				  canvas.addEventListener("MSPointerUp", endDraw, false);
				  canvas.addEventListener("MSPointerMove", lineDraw, false);
				  canvas.addEventListener("MSPointerOut", function(){out=true;}, false);
			} else {
				window.onmousedown=startDraw;
				window.onmouseup=endDraw;
				canvas.onmousedown=startDraw;
				canvas.onmouseup=endDraw;
				canvas.onmousemove=lineDraw;
				canvas.onmouseout=function() {out=true;}
				canvas.addEventListener("touchstart", startDraw, false);
				canvas.addEventListener("touchend", endDraw, false);
				canvas.addEventListener("touchmove", lineDraw, true);
			}
		}
		
		function SetCookie(cookieName,cookieValue,nDays) {
		 	var today = new Date();
		 	var expire = new Date();
		 	if (nDays==null || nDays==0) nDays=1;
		 		expire.setTime(today.getTime() + 3600000*24*nDays);
		 		document.cookie = cookieName+"="+escape(cookieValue)
		                 + ";expires="+expire.toGMTString();
		}
		
		function enviarCanvas() {
			if (modified) {
		  		var canvasData = canvas.toDataURL("image/png");
		  		var ajax = new XMLHttpRequest();
				ajax.open("POST","firmaSave.php",false);
				ajax.setRequestHeader("Content-Type", "application/upload");
				ajax.send(canvasData );
				if (ajax.responseText=="OK") {
					SetCookie("locked","true",1);
					document.location.reload();
				} else {
					alert("Error de Comunicación.\nIntentelo de nuevo.");
				}
			} else {
				alert("No has firmado.")
			}
		}
	</script>
	<link rel="stylesheet" href="app.css" type="text/css" media="screen" charset="utf-8"/>
</head>
<body>
	<div id="wrap">
		<div id="header">
			&nbsp;
		</div>
		<div id="content">
			<div id="main">
				<!-- Main content start -->
				Sign Here:<br/>
				<canvas id="canvas" width="640" height="360" >[ No Canvas ]</canvas><br/>
				<!-- Main content end -->
			</div>
			<div id="side">
				<div id="innerside">
					<span class="button" onclick="borrarCanvas();">Clear</span>
				</div>
				<div id="innerside">
					<span class="button" onclick="enviarCanvas();">Send</span>
				</div>
			</div>
		</div>
	</div>

</body>
</html>
