<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Category extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        if (Auth::check()) {
            static::addGlobalScope('by_user', function (Builder $builder) {
                $builder->where('user_id', Auth::id());
            });
        }
    }

    protected $fillable = [
        'user_id',
        'name',
    ];
 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

     
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }


}
