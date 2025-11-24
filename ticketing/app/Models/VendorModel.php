<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendorModel extends Model
{
    protected $guarded = [];

    public function projects()
    {
        return $this->belongsToMany(ProjectModel::class, 'project_vendor');
    }
}
