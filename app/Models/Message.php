<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    /**
     * Гаднаас (API-аас) утга авч болох баганууд.
     * Энд заагаагүй багана руу өгөгдөл хадгалахыг Laravel зөвшөөрдөггүй.
     */
    protected $fillable = [
        'user_id',
        'text',
        'is_user',
    ];

    /**
     * Энэ мессеж аль хэрэглэгчид хамааралтай болох холбоос (Relationship).
     * Нэг мессеж зөвхөн нэг хэрэглэгчийнх байна.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
