<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'asset_id', 'user_id', 'approved_by', 'quantity', 'purpose',
        'loan_date', 'due_date', 'returned_at', 'status', 'note'
    ];
    protected function casts(): array {
        return ['loan_date' => 'date', 'due_date' => 'date', 'returned_at' => 'datetime'];
    }
    public function asset() { return $this->belongsTo(Asset::class); }
    public function borrower() { return $this->belongsTo(User::class, 'user_id'); }
    public function approver() { return $this->belongsTo(User::class, 'approved_by'); }
}
