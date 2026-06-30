<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawContent extends Model
{
    protected $fillable = [
      'content',
      'status'
    ];

  public function user(){
    return $this->belongsTo(User::class);
  }

  public function Blueprint(){
    return $this->belongsTo(Blueprint::class);
  }

  
}
