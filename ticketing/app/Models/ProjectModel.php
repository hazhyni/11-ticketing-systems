<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectModel extends Model
{
    protected $guarded = [];

    // protected $fillable = ['vendor_id', 'project_code', 'project_name', 'project_description', 'project_status', 'project_type', 'project_start_date', 'project_end_date', 'project_budget', 'project_budget_currency', 'project_manager'];

    public function vendors()
    {
        return $this->belongsToMany(VendorModel::class, 'project_vendor');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }
}
