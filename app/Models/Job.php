<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job 
{
    public static function all(){
        return[
            ["title"=>"IT" , "salary"=>"1000$"],
            ["title"=>"software Enginering" , "salary"=>"2000$"]
        ];
    }
}
