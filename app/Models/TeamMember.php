<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class TeamMember extends Pivot
{
    protected $table = 'team_members';
    
    protected $casts = [
        'joined_at' => 'datetime',
    ];
}
