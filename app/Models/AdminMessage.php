<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminMessage extends Model
{
    use HasFactory;

    protected $table = 'admin_messages';

    protected $fillable = [
        'mode',
        'target_type',
        'target_users',
        'template_id',
        'subject',
        'body',
        'attachment_path',
    ];
}