<?php

namespace App\Models;

use Silber\Bouncer\Database\Role as bouncerRole;
use Silber\Bouncer\Database\Concerns\HasAbilities;

class Role extends bouncerRole
{
    use HasAbilities;
  
    
    protected $table = 'roles';

    
    protected $guarded = [];
}
