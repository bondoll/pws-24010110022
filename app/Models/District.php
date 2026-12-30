<?php

namespace App\Models;

use App\Observers\AuditObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([AuditObserver::class])]
class District extends Model
{
    use SoftDeletes;

    protected $fillable = ['city_id', 'code', 'name'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}