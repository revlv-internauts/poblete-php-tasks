<?php
	function speedCalc($d, $t) {
		$s = $d / $t;
		return $s;	
	}
	$distance = 100;
	$time = 2.0;
	$speed = speedCalc($distance, $time);
	echo "1. For distance = $distance km and time = $time hours, the speed is $speed km/h.";

	function moonWeightCalc($eW) {
		$mW = $eW / 6;
		return $mW;
	}
	$earthWeight = 70.0;
       	$moonWeight = round(moonWeightCalc($earthWeight), 2);
	echo "\n2. The person would weight approximately $moonWeight kg on the moon when his/her earth weight is $earthWeight kg.";

	function tempConverter($c) {
		$f = ($c * 9/5) + 32;
		return $f;
	}
	$celsius = 25.0;
	$fahrenheit = tempConverter($celsius);
	echo "\n3. The Fahrenheit is $fahrenheit when Celsius is $celsius.";

	function kECalc($m, $v) {
		$kE = 0.5 * $m * ($v * $v);
		return $kE;
	}
	$mass = 10.0;
	$velocity = 3.0;
	$kineticEnergy = kECalc($mass, $velocity);
	echo "\n4. The kinetic energy is $kineticEnergy Joules, when mass is $mass kg and $velocity m/s.";

	$distanceInKm = 100;
	$speedOfLightKmPerSec = (3.0 * (10.0 * 8.0));
	$timeInSeconds = speedCalc($distanceInKm, $speedOfLightKmPerSec);
	echo "\n5. The light travel time is $timeInSeconds seconds when distance in kilometers is $distanceInKm and speed of light kilometers per seconds is $speedOfLightKmPerSec."; 	
			
