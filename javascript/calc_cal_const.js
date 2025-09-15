function CalcCalConst(calc_php="sub/calc_cal_const.php")
{
    $("#msg").html('<em>Calculating the calibration constant...</em>');
    let ele_species = document.getElementById("select_species");
    let idx_species = ele_species.selectedIndex;
    let species     = ele_species.options[idx_species].value;
    //console.log('species = '+species+' ('+idx_species+')');

    let ele_value_type = document.getElementById("col_two_type");
    let idx_value_type = ele_value_type.selectedIndex;
    let value_type     = ele_value_type.options[idx_value_type].value;
    //console.log('value type = '+value_type+' ('+idx_value_type+')');

    let field   = document.getElementById("field"  ).value;
    let te_data = document.getElementById("te_data").value;
    //console.log('te_data = '+te_data);

    let area_fix = '';
    let ele_area_fix = document.getElementById("area_fixed_value");
    if (ele_area_fix) area_fix = ele_area_fix.value;

    let temp_fix = '';
    let ele_temp_fix = document.getElementById("temp_fixed_value");
    if (ele_temp_fix) temp_fix = ele_temp_fix.value;
    
    let args = {
	'species'    : species,
	"value_type" : value_type,
	"field"      : field,
	"te_data"    : te_data,
	"area_fix"   : area_fix,
	"temp_fix"   : temp_fix,
    };
    $.post(
	calc_php, args, 
	function(data, status) {
	    //console.log('status = '+status);
	    //console.log('data = '+JSON.stringify(data));
	    //if (status != 0) return status;
	    let n_pt       = data['n_pt'];
	    let avg_area   = data['avg_area'];
	    let std_area   = data['std_area'];
	    let avg_value  = data['avg_value'];
	    let std_value  = data['std_value'];
	    let avg_temp   = data['avg_temp'];
	    let std_temp   = data['std_temp'];
	    //let data_array   = data['data_array'];
	    let nmr_name      = data['nmr_name'     ];
	    let spin_name     = data['spin_name'    ];
	    let te_pol	      = data['te_pol'       ];
	    let cal_const     = data['cal_const'    ];
	    let cal_const_err = data['cal_const_err'];

	    let ele_cell = document.getElementById("cell");
	    let idx_cell = ele_cell.selectedIndex;
	    let cell     = ele_cell.options[idx_cell].value;

	    let rel_area      = Math.abs(100 * std_area      / avg_area);
	    let rel_temp      = Math.abs(100 * std_temp      / avg_temp);
	    let rel_cal_const = Math.abs(100 * cal_const_err / cal_const);

	    document.getElementById("nmr_name"    ).innerHTML = nmr_name
	    document.getElementById("species"     ).innerHTML = species;
	    document.getElementById("num_values"  ).innerHTML = n_pt;
	    document.getElementById("tgt_cell"    ).innerHTML = cell;
	    document.getElementById("mag_field"   ).innerHTML = field;

	    console.log('avg_temp =.'+avg_temp+'.');
	    document.getElementById("avg_area"        ).innerHTML = avg_area.toFixed(6);
	    document.getElementById("avg_area_err"    ).innerHTML = std_area.toFixed(6);
	    document.getElementById("avg_area_err_rel").innerHTML = rel_area.toFixed(3);
	    document.getElementById("avg_temp"        ).innerHTML = avg_temp.toFixed(6);
	    document.getElementById("avg_temp_err"    ).innerHTML = std_temp.toFixed(6);
	    document.getElementById("avg_temp_err_rel").innerHTML = rel_temp.toFixed(3);

	    document.getElementById("te_pol"           ).innerHTML = te_pol       .toFixed(4);
	    document.getElementById("cal_const"        ).innerHTML = cal_const    .toFixed(4);
	    document.getElementById("cal_const_err"    ).innerHTML = cal_const_err.toFixed(4);
	    document.getElementById("cal_const_err_rel").innerHTML = rel_cal_const.toFixed(3);

	    $("#msg").html('');
	},
	"json" );
};
