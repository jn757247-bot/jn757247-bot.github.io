<?PHP


	$adresat = 'artur.giersz@interia.pl'; 	// pod ten adres zostanie wys³ana 							// wiadomosc
        $temat = $_POST['temat'];
        $adres = $_POST['adres'];
	@$email = $_POST['email'];
        $blad = false;

	@$content = $_POST['tresc'];
	$header = 	"From: $adres \nContent-Type:".
			' text/plain;charset="iso-8859-2"'.
			"\nContent-Transfer-Encoding: 8bit";

	if ($temat == "") {

echo "<p style=\"text-align:right;padding:100px;padding-top:10px;padding-bottom:10px;font-family:tahoma;font-size:20px;color:#91150e;\"><b>Nie wpisano tematu!!!</p></b>
";
	  $blad = true; }

        if ($content == "") {
echo "<p style=\"text-align:right;padding:115px;padding-top:10px;padding-bottom:10px;font-family:tahoma;font-size:20px;color:#91150e;\"><b>Nie wpisano tresci!!!</p></b>
";
	  $blad = true; }

        if ($adres == "") {
echo "<p style=\"text-align:right;padding:100px;padding-top:10px;padding-bottom:10px;font-family:tahoma;font-size:20px;color:#91150e;\"><b>Nie wpisano adresu!!!</p></b>
";
	  $blad = true; }


	if ($blad) {
echo "<p style=\"text-align:right;padding:200px;padding-top:150px;padding-bottom:10px;font-family:tahoma;font-size:25px;color:#91150e;\"><b>E-mail nie zosta³ wys³any!!!</p></b>
"; }
	else {
echo "<p style=\"text-align:right;padding:200px;padding-top:150px;padding-bottom:10px;font-family:tahoma;font-size:25px;color:#2b6f09;\"><img src=\"Check.png\" tppabs=\"http://www..pl/obrazy/Check.png\"><b>Dziêkujemy e-mail zosta³ wys³any!</p></b>
"; 
echo "<p style=\"text-align:right;padding:200px;padding-top:150px;padding-bottom:10px;font-family:tahoma;font-size:25px;color:#2b6f09;\"><b>Odpowiemy najszybciej, jak to tylko mo¿liwe.</p></b>
"; 
mail($adresat, $temat, $content, $header); }


print "
<p style=\"text-align:right;padding:0px;padding-top:200px;\"><a href=\"
";
print "prace-posadzkarskie.html";
print "\" tppabs=\"http://www..pl/oferta.html\" style=\"text-decoration:none;background-color:#2b6f09;font-family:tahoma;padding:3px;color:#ffffff;border:1px dashed #000000;\"><<< POWRÓT DO STRONY</a></p>
";


//          echo "<script type=\"text/javascript\">
//            window.setTimeout(\"window.location.replace('strona_gdzie_ma_isc.php');\",1500);
//             window.location.reload()
//	else 
//		echo '<p><b>NIE</b> wys³ano maila!</p>';


?>