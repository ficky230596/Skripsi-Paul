<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetTransaction extends Model
{
    protected $fillable = ['asset_id', 'user_id', 'type', 'quantity', 'transaction_date', 'note'];
    protected function casts(): array { return ['transaction_date' => 'date']; }
    public function asset() { return $this->belongsTo(Asset::class); }
    public function user() { return $this->belongsTo(User::class); }
}
