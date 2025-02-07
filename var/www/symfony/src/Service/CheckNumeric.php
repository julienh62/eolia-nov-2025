<?php


namespace App\Service;



class CheckNumeric 
    {
        public function isNumeric($value)
        {
            return is_numeric($value);
        }
    }