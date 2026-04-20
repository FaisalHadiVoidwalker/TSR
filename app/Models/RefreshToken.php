<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefreshToken extends Model
{
  protected $fillable = [
    'user_id',
    'token',
    'expires_at',
  ];

  protected $casts = [
    'expires_at' => 'datetime',
  ];

  /**
   * Relationship ke User
   */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
  }

  /**
   * Scope untuk refresh token yang masih valid
   */
  public function scopeValid($query)
  {
    return $query->where('expires_at', '>', now());
  }
}
