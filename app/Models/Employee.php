<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
   protected $fillable = ['name', 'email','position' ,'password', 'api_token' ];
   protected $hidden = [
      'password',
      'api_token',
   ];
  public function tasks()
{
    return $this->hasMany(Task::class);
}

}
