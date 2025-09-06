<?php
	$cotação = 5.56;
	$real = 1000;
	$dólar = $real / $cotação;
	
	// Biblioteca intl(internallization PHP)
	$padrão = numfmt_create("ru_RU", NumberFormatter::CURRENCY);
	
	echo "Seus " . numfmt_format_currency($padrão, $real, "BRL")  . " equivalem a " . numfmt_format_currency($padrão, $dólar, "USD");
?>