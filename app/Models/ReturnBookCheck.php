<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnBookCheck extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function returnBook(): BelongsTo
    {
        return $this->belongsTo(ReturnBook::class);
    }
}
