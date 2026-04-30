<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apprentice extends Model
    {
        use HasFactory;

        public function Computer(){
        return $this->belongsToMany('App/Models/Computer');
    }
        public function Course (){
            return $this->belongsTo('App/Models/Course');
        }

}
