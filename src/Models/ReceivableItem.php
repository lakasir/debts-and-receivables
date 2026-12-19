<?php

namespace Modules\DebtsAndReceivables\Models;

use App\Models\Tenants\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Lakasir\LakasirModule\Models\ModuleModel;

/**
 * @mixin IdeHelperReceivableItem
 */
class ReceivableItem extends ModuleModel
{
    use HasFactory;

    protected $guarded = ['id'];

    public function receivable(): BelongsTo
    {
        return $this->belongsTo(Receivable::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
