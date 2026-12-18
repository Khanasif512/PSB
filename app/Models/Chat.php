<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = [
        'sender_id',
        'message',
        'parent_id',
    ];

     public function member()
    {
        return $this->belongsTo(Member::class,'sender_id');
    }
      public function parent()
    {
        return $this->belongsTo(Chat::class, 'parent_id');
    }
}
