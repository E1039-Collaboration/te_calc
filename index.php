<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
   <title>TE Calc</title>
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
   <script language="javascript" type="text/javascript" src="/data-summary/e1039/javascript/jquery.js"></script>
   <script language="javascript" type="text/javascript" src="/data-summary/e1039/javascript/jquery.flot.js"></script>
   <script language="javascript" type="text/javascript" src="/data-summary/e1039/javascript/jquery.flot.selection.js"></script>
   <script language="javascript" type="text/javascript" src="/te_calc/javascript/calc_cal_const.js"></script>
</head>

<body bgcolor="faebd7" text="006400">
    
<h1>TE Calculator with Polcalc</h1>

<?php
require("inc/NMRSpecies.php");

$safe_species      = 1;
$safe_field        = 5.0042;
$safe_col_two_type = 3;
$safe_cell         = 'Top';
$safe_format       = 1;
$safe_numevents    = 15;
$safe_data         = "";

$n_nmr = NMRSpecies\NMRCount();

echo "<table>\n";
echo "  <tr>\n";
echo "    <td>Species</td>\n";
echo "    <td>Magnetic Field</td>\n";
echo "    <td>Column 2</td>\n";
echo "    <td>Cell</td>\n";
echo "    <td>Output Format</td>\n";
echo "  </tr>\n";
echo "  <tr valign=top>\n";
echo "    <td>\n";
echo "      <select id=\"select_species\" name=\"species\" size=".$n_nmr." tabindex=1>\n";
for ($i = 1; $i <= $n_nmr; $i++) {
  echo "        <option value=".$i.($i==$safe_species?" selected>":">").NMRSpecies\NMRName($i)."\n";
}
echo "      </select>\n";
echo "    </td>\n";
echo "    <td>\n";
echo "      <input type=text id=\"field\" name=\"field\" value=\"".$safe_field."\" size=7 tabindex=2> T\n";
echo "    </td>\n";
echo "    <td>\n";
echo "      <select id=\"col_two_type\" name=\"col_two_type\" value=\"".$safe_col_two_type."\" size=3 tabindex=3>\n";
echo "        <option value=1".($safe_col_two_type==1?" selected":"").">Temperature\n";
echo "        <option value=2".($safe_col_two_type==2?" selected":"").">He3 Pressure\n";
echo "        <option value=3".($safe_col_two_type==3?" selected":"").">He4 Pressure\n";
echo "      </select>\n";
echo "    </td>\n";
echo "    <td>\n";
echo "      <select id=\"cell\" name=\"cell\" size=2 tabindex=3>\n";
echo "        <option value=Top".($safe_cell=="Top"?" selected":"").">Top\n";
echo "        <option value=Bottom".($safe_cell=="Bottom"?" selected":"").">Bottom\n";
echo "      </select>\n";
echo "    </td>\n";
echo "    <td>\n";
echo "      <select name=\"format\" size=2 tabindex=4>\n";
echo "        <option value=1".($safe_format==1?" selected":"").">Web Page\n";
echo "        <option value=2".($safe_format==2?" selected":"").">Printer\n";
echo "      </select>\n";
echo "    </td>\n";
echo "  </tr>\n";
echo "</table>\n\n";
echo "<br>\n";

echo "Area & Temp/Pressure Data<br>\n";
echo "<textarea id=\"te_data\" name=\"data\" cols=40 rows=16 tabindex=5></textarea>\n";
?>
<!-- ================================================================ -->

<button type="button" id="calculate" onclick="CalcCalConst()">Calculate</button>

<h2>TE CALCULATION RESULTS</h2>
<table>
  <tr>
    <td>Species</td>
    <td><span id="nmr_name">____</span></td> 
    <td><span id="species">____</span></td>
    <td></td>    <td></td>
  </tr>
  <tr>
    <td>Data Points</td>
    <td><span id="num_values">____</span></td> 
    <td></td>   <td></td>    <td></td>
  </tr>
  <tr>
    <td>Target Cup</td>
    <td><span id="tgt_cell">____</span></td> 
    <td></td> <td></td> <td></td>
  </tr>
  <tr>
    <td>Magnetic Field</td>
    <td><span id="mag_field">____</span> T</td> 
    <td></td> <td></td> <td></td>
  </tr>
  <tr>
    <td>Average Area</td> 
    <td><span id="avg_area">____</span></td>   <td>+/-</td>
    <td><span id="avg_area_err">____</span></td> 
    <td>(<span id="avg_area_err_rel">____</span>%)</td>
  </tr>
  <tr>
    <td>Average Temp</td>
    <td><span id="avg_temp">____</span> K</td>   <td>+/-</td>
    <td><span id="avg_temp_err">____</span></td> 
    <td>(<span id="avg_temp_err_rel">____</span>%)</td>
  </tr>
  <tr>
    <td>TE Polarization</td> 
    <td><span id="te_pol">____</span> %</td> 
    <td></td> <td></td> <td></td>
  </tr>
  <tr>
    <td>Calibration Constant</td> 
    <td><span id="cal_const">____</span></td>   <td>+/-</td> 
    <td><span id="cal_const_err">____</span></td> 
    <td>(<span id="cal_const_err_rel">____</span>%)</td>
  </tr>
</table>

<!-- ================================================================ -->
<h2>Original <a href="http://twist.phys.virginia.edu/tools/te_calcnew.php">TE Calculator with Polcalc @ UVA</a></h2>

</body>
</html>
