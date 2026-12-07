<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['department_id', 'college', 'description'])]
class Department extends Model
{
    protected $table = 'department';

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'department_id', 'department_id');
    }
}
