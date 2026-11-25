<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Messages extends Model
{
 protected $table = 'messages';

 protected $fillable = [
    'sender_id',
    'receiver_id',
    'content',
    'attachment',
    'read_at',
    'created_at',
    'updated_at',
 ];
}
