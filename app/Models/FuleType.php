<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FuleType extends Model
{
    //
    use HasFactory;

    // protected $table = "users";
    // protected $primaryKey =  'remember_token';
    // public $incrementing = false;

    //change the primary key number to string
        // protected $keyType = 'string';
        //first branch qoute
        //aadded the
        //second branch changes

        public $timestamps = false;

        // const CREATED_AT = NULL;
        // const UPDATED_AT = NULL,

        public function user(): HasOne
        {
            
            return $this->hasOne(User::class, foreignKey:'id');
        }

        // public function 

}
