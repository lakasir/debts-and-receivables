<?php

namespace Modules\DebtsAndReceivables\Models;

use App\Models\Tenants\Member;
use App\Models\Tenants\Selling;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Lakasir\LakasirModule\Models\ModuleModel;

/**
 * @mixin IdeHelperReceivable
 */
class Receivable extends ModuleModel
{
    use HasFactory;

    protected $guarded = ['id'];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function selling(): BelongsTo
    {
        return $this->belongsTo(Selling::class);
    }

    public function receivableItems(): HasMany
    {
        return $this->hasMany(ReceivableItem::class);
    }

    public function receivablePayments(): HasMany
    {
        return $this->hasMany(ReceivablePayment::class);
    }
}
