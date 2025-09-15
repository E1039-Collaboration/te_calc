<?php
namespace NMRSpecies;

function NMRCount()
{ 
  $nmr_count=10;  /* number of species we're programmed to handle */
  return $nmr_count;
}

/* names of each nmr species */
function NMRName($idx) // idx = 1...$nmr_count
{
  $list_nmr_name = array(0,
    "Proton", "Deuteron", "6Li", "7Li", "13C", 
    "14N", "15N", "129Xe", "131Xe", "Electron",
  );
  return $list_nmr_name[$idx];
}

/* nmr isotopes */
function NMRSpec($idx) // idx = 1...$nmr_count
{
  $list_nmr_spec = array(0,
     1,  2,   6,   7, 13, 
    14, 15, 129, 131,  1
      );
  return $list_nmr_spec[$idx];
}

/* nmr frequencies of different species, in MHz per Tesla */
function NMRFreq($idx) // idx = 1...10
{
  $list_nmr_freq = array(0,
    42.5764, 6.53573, 6.2660, 16.5478, 10.706, 
    3.0776, 4.3172, 11.776, 3.5158, 28024.4
  );
  return $list_nmr_freq[$idx];
}

function NMRSpin($idx)
{
  $list_nmr_spin = array(0, 
    1, 2, 2, 3, 1, 
    2, 1, 1, 3, 1, 
  );
  return $list_nmr_spin[$idx];
}

function NMRMomt($idx)
{
  $list_nmr_momt = array(0, 
    2.79268, 0.857387, 0.82192, 3.2560, 0.70218892, 
    0.40347, 0.28298,  0.00000, 0.0000, 1838.18, 
  );
  return $list_nmr_momt[$idx];
}

/* nmr isotopes */
$nmr_spec[1]=1;
$nmr_spec[2]=2;
$nmr_spec[3]=6;
$nmr_spec[4]=7;
$nrm_spec[5]=13;
$nmr_spec[6]=14;
$nmr_spec[7]=15;
$nmr_spec[8]=129;
$nmr_spec[9]=131;
$nmr_spec[10]=1;

/* nmr frequencies of different species, in MHz per Tesla */
$nmr_freq[1]=42.5764;
$nmr_freq[2]=6.53573;
$nmr_freq[3]=6.2660;
$nmr_freq[4]=16.5478;
$nmr_freq[5]=10.706;
$nmr_freq[6]=3.0776;
$nmr_freq[7]=4.3172;
$nmr_freq[8]=11.776;
$nmr_freq[9]=3.5158;
$nmr_freq[10]=28024.4;

/* names of each nmr species */
$nmr_name[1]="Proton";
$nmr_name[2]="Deuteron";
$nmr_name[3]="6Li";
$nmr_name[4]="7Li";
$nmr_name[5]="13C";
$nmr_name[6]="14N";
$nmr_name[7]="15N";
$nmr_name[8]="129Xe";
$nmr_name[9]="131Xe";
$nmr_name[10]="Electron";

$nmr_spin[1]=1;
$nmr_spin[2]=2;
$nmr_spin[3]=2;
$nmr_spin[4]=3;
$nmr_spin[5]=1;
$nmr_spin[6]=2;
$nmr_spin[7]=1;
$nmr_spin[8]=1;
$nmr_spin[9]=3;
$nmr_spin[10]=1;

$nmr_momt[1]=2.79268;
$nmr_momt[2]=0.857387;
$nmr_momt[3]=0.82192;
$nmr_momt[4]=3.2560;
$nmr_momt[5]=0.70218892;
$nmr_momt[6]=0.40347;
$nmr_momt[7]=0.28298;
$nmr_momt[8]=0;
/* $nmr_momt[7]=0.77189; */
$nmr_momt[9]=0;
$nmr_momt[10]=1838.18;

?>
