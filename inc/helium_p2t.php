<?php
namespace HeliumP2T;

function he3_p2t($press) {
  $a=array( 1.053477, 0.980106, 0.676380, 0.372692, 0.151656,
           -0.002263, 0.006596, 0.088966,-0.004770,-0.054943);
  $b=7.3;
  $c=4.3;

  /* convert from torr to kPa */
  $press_kpa=$press*133.3;

  $temp=0.0;
  $x=(log($press_kpa)-$b)/$c;
  for($i=0;$i<=9;$i++) $temp+=$a[$i]*pow($x,$i);
  return($temp);
}

/********************************************************************/
function he4_p2t($press) {
  $a=array(array(1.392408, 0.527153, 0.166756, 0.050988, 0.026514,
                 0.001975,-0.017976, 0.005409, 0.013259, 0.000000),
           array(3.146631, 1.357655, 0.413923, 0.091159, 0.016349,
                 0.001826,-0.004325,-0.004973, 0.000000, 0.000000));
  $b=array(5.6,10.3);
  $c=array(2.9,1.9);

  /* converts he4 pressure in torr to temp in kelvin using ITS90 */
  /* see Pobell, Eq 11.6, p. 201 */

  /* convert from torr to kPa */
  $press_kpa=$press*133.3;

  /* ITS90 is broken into 2 parts: above and below 2.18K(=5082kPa) */
  if ($press_kpa<5082.0) {
    $range=0;
  } else {
    $range=1;
  }

  $temp=0.0;
  $x=(log($press_kpa)-$b[$range])/$c[$range];
  for($i=0;$i<=9;$i++) $temp+=$a[$range][$i]*pow($x,$i);
  return($temp);
}

?>
