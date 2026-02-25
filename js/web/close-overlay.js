
	$(document).keyup(function(e) {
	  // Enter + Esc
	  if (e.keyCode === 13 || e.keyCode === 27) 
	  {
	  	var base_url = String( document.location.href );
        var splitString = base_url.split("#");

	  	window.location.replace(splitString[0]+"#");
	  }
	});

