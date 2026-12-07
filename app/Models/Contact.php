<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
     protected $guarded = [];

     public function service(): BelongsTo
     {
          return $this->belongsTo(Services::class, 'service_id', 'id');
          
     }


}
