<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'code', 'name', 'category_id', 'location_id', 'quantity',
        'unit', 'condition', 'acquisition_date', 'source', 'description'
    ];

    protected function casts(): array
    {
        return ['acquisition_date' => 'date'];
    }

    public function category() { return $this->belongsTo(Category::class); }
    public function location() { return $this->belongsTo(Location::class); }
    public function transactions() { return $this->hasMany(AssetTransaction::class); }
    public function loans() { return $this->hasMany(Loan::class); }
}
