<?php defined('BASEPATH') OR exit('No direct script access allowed');

if(! function_exists('truncate_number')) {
        function format_number_WR($number, $decimals=2,$truncate_to=2)
{
  $factor = pow(10,$decimals); 
  $val = intval($number*$factor)/$factor;
  $val=preg_replace('/\.(\d{'.$truncate_to.'}).*/', '.$1', $val);
  return $val;
}
}
