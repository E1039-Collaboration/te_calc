<?php
include '../inc/CalcCalConst.php';
if (! isset($_POST['value_type'])) {
  print json_encode(array( 'return' => 1 ));
  return;
}
$value_type = $_POST['value_type'];
$te_data    = $_POST['te_data'];
$species    = $_POST['species'];
$field      = $_POST['field' ];
$area_fix   = $_POST['area_fix'];
$temp_fix   = $_POST['temp_fix'];
//print json_encode(
//  array( 'value_type' => $value_type,
//         'te_data'    => $te_data,
//         'species'    => $species,
//         'field'      => $field,
//    ));
//return;

$res1 = CalcCalConst\ParseDataText($te_data);
$n_pt       = $res1['n_pt'      ];
$avg_area   = $res1['avg_area'  ];
$std_area   = $res1['std_area'  ];
$avg_value  = $res1['avg_value' ];
$std_value  = $res1['std_value' ];
$data_array = $res1['data_array'];
//print json_encode(array( $n_pt, $avg_area, $std_area, $avg_value, $std_value, $data_array ));
//return;
if ($area_fix != '') {
  $avg_area = floatval($area_fix);
  $std_area = 0;
}

if ($temp_fix != '') {
  $avg_temp = floatval($temp_fix);
  $std_temp = 0;
} else {
  $res2 = CalcCalConst\ConvertToTemp($value_type, $avg_value, $std_value);
  $avg_temp = $res2['avg_temp'];
  $std_temp = $res2['std_temp'];
  //print json_encode(array( $avg_temp, $std_temp ));
  //return;
}

$res3 = CalcCalConst\EvalCalConst($species, $field, $avg_area, $std_area, $avg_temp, $std_temp);
$nmr_name_this = $res3['nmr_name'     ];
$spin_name     = $res3['spin_name'    ];
$te_pol        = $res3['te_pol'       ];
$cal_const     = $res3['cal_const'    ];
$cal_const_err = $res3['cal_const_err'];
//print json_encode(array( $nmr_name_this, $spin_name, $te_pol, $cal_const, $cal_const_err ));
//return;

print json_encode(
  array(
    'n_pt'          => $n_pt,
    'avg_area'      => $avg_area,
    'std_area'      => $std_area,
    'avg_value'     => $avg_value,
    'std_value'     => $std_value,
    'avg_temp'      => $avg_temp,
    'std_temp'      => $std_temp,
    'data_array'    => $data_array,
    'nmr_name'      => $nmr_name_this,
    'spin_name'     => $spin_name,
    'te_pol'        => $te_pol,
    'cal_const'     => $cal_const,
    'cal_const_err' => $cal_const_err,
    ));

?>
