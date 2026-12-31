<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    protected $table = 'family_member';
    protected $fillable = [
        'family_id',
        'full_name',
        'gender',
        'date_of_birth',
    ];
}
