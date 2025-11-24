<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    protected $guarded = [];

    public function projects()
    {
        return $this->hasMany(ProjectModel::class, 'currency_id');
    }
}
