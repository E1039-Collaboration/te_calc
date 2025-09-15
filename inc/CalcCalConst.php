<?php
namespace CalcCalConst;
include 'NMRSpecies.php';
include 'helium_p2t.php';

function ParseDataText($te_data)
{
  $lines     = explode("\n", $te_data);
  $num_lines = sizeof($lines);

  $n_pt       = 0;
  $avg_area   = 0;
  $avg_value  = 0;
  $data_array = array();
  for ($il = 0; $il < $num_lines; $il++) {
    $line = rtrim(ltrim($lines[$il]));
    if (strlen($line) == 0) continue;
    $n_pt++;
    preg_match("/([-+0-9.eE]+)[ \t]*([0-9.+-eE]+)/", $line, $val);
    $area  = floatval($val[1]);
    $value = floatval($val[2]);
    $avg_area  += $area;
    $avg_value += $value;
    //sprintf("%10.8f %6.3f\n", $area_i, $value_i);
    $data_array[] = array($area, $value);
  }
  
  $std_area  = 0;
  $std_value = 0;
  if ($n_pt > 1) {
    $avg_area  /= $n_pt;
    $avg_value /= $n_pt;
    for ($i_pt = 0; $i_pt < $n_pt; $i_pt++) {
      $std_area  += pow($data_array[$i_pt][0] - $avg_area , 2);
      $std_value += pow($data_array[$i_pt][1] - $avg_value, 2);
    }
    $std_area  = sqrt($std_area  / $n_pt);
    $std_value = sqrt($std_value / $n_pt);
  }
  
  return array(
    'n_pt'       => $n_pt,
    'avg_area'   => $avg_area,
    'std_area'   => $std_area,
    'avg_value'  => $avg_value,
    'std_value'  => $std_value,
    'data_array' => $data_array,
    );
}

function ConvertToTemp($value_type, $avg_value, $std_value)
{
  $avg_temp = 0;
  switch ($value_type) {
  case 1: /* user entered temp directly */
    $avg_temp = $avg_value;
    break;
  case 2: /* user entered he3 pressure */
    $avg_temp = \HeliumP2T\he3_p2t($avg_value);
    break;
  case 3: /* user entered he4 pressure */
    $avg_temp = \HeliumP2T\he4_p2t($avg_value);
    break;
  default:
    //echo "Wrong data type ".$value_type." for Column 2.<br>\n";
    break;
  }
  $std_temp = $avg_temp*($std_value/$avg_value);
  return array(
    'avg_temp' => $avg_temp,
    'std_temp' => $std_temp,
    );
}

function EvalCalConst($species, $field, $avg_area, $std_area, $avg_temp, $std_temp)
{
  $nuc_magneton = 3.152451e-14;
  $boltz_const  = 8.617385e-11;

  $nmr_name = \NMRSpecies\NMRName($species);
  $nmr_spin = \NMRSpecies\NMRSpin($species);
  $nmr_momt = \NMRSpecies\NMRMomt($species);

  $spin_name     = '';
  $te_pol        = 0;
  $cal_const     = 0;
  $cal_const_err = 0;
  switch ($nmr_spin) {
  case 1: /* spin one-half */
    $arg           = ($nmr_momt*$nuc_magneton*$field)/($boltz_const*$avg_temp);
    $te_pol        = 100 * tanh($arg);
    $cal_const     = $te_pol/$avg_area;
    $dcc_da        = $std_area*$te_pol/pow($avg_area,2);
    $dcc_partial_t = 1/pow(cosh($arg),2)*$arg/$avg_temp;
    $dcc_dt        = $std_temp*$dcc_partial_t/$avg_area;
    $cal_const_err = sqrt(pow($dcc_da,2)+pow($dcc_dt,2));
    $spin_name     = "1/2";
    break;
  case 2: /* spin two-halves, using Josh Pierce's method */
    $arg           = ($nmr_momt*$nuc_magneton*$field)/($boltz_const*$avg_temp);
    $te_pol        = 100 * 2*sinh($arg)/(1+2*cosh($arg));
    $cal_const     = $te_pol/$avg_area;
    $dcc_da        = $std_area*$te_pol/pow($avg_area,2);
    $dcc_partial_t = (4+2*cosh($arg))/pow(1+2*cosh($arg),2)*$arg/$avg_temp;
    $dcc_dt        = $std_temp*$dcc_partial_t/$avg_area;
    $cal_const_err = sqrt(pow($dcc_da,2)+pow($dcc_dt,2));
    $spin_name     = "1";
    break;
  case 3: /* spin three-halves */
    $arg           = ($nmr_momt*$nuc_magneton*$field)/(3*$boltz_const*$avg_temp);
    $te_pol        = 100 * (5*tanh($arg)+pow(tanh($arg),3))/(3*(1+pow(tanh($arg),2)));
    $cal_const     = $te_pol/$avg_area;
    $spin_name     = "3/2";
    break;
  default:
    echo "Error in determining spin for ".$nmr_name.".<br>\n";
    break;
  }

  return array(
    'nmr_name'      => $nmr_name,
    'spin_name'     => $spin_name,
    'te_pol'        => $te_pol,
    'cal_const'     => $cal_const,
    'cal_const_err' => $cal_const_err,
    );
}

?>
