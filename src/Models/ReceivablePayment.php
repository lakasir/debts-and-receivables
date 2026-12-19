<?php

namespace Modules\DebtsAndReceivables\Models;

use App\Models\Tenants\PaymentMethod;
use App\Models\Tenants\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Lakasir\LakasirModule\Models\ModuleModel;

/**
 * @mixin IdeHelperReceivablePayment
 */
class ReceivablePayment extends ModuleModel
{
    use HasFactory;

    protected $guarded = ['id'];

    public function receivable(): BelongsTo
    {
        return $this->belongsTo(Receivable::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }
}
