function error(tekst) {
	if (errfound) return;
		window.alert(tekst);
errfound = true;
}

function reloadPage()
   {
   window.location.reload()
   }

function validate() {
	errfound = false;

	var bledy = "";        
	with (document.forms[0]) {
		if (temat.value == "") temat.value += "               Nie wpisano tematu!!!\n";
                if (tresc.value == "") tresc.value += "               Nie wpisano tresci!!!\n";
		if (adres.value == "") adres.value += "               Nie wpisano e-maila!!!\n";		
//		if (bledy != "")  error(bledy); 
	}
return !errfound;
}