<?php defined('BASEPATH') OR exit('No direct script access allowed');

if(! function_exists('create_nexcel')) {
    function create_nexcel($filename,$objWriter) {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');
      
        return $objWriter->save('php://output');
    }
}
