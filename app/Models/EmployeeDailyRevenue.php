<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EmployeeDailyRevenue extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'revenue_date',
        'revenue',
        'orders_count'
    ];

    protected $casts = [
        'revenue_date' => 'date',
        'revenue' => 'decimal:2',
        'orders_count' => 'integer'
    ];

    /**
     * Relation avec l'employé
     */
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * Incrémenter le chiffre d'affaires pour un employé à une date donnée
     */
    public static function incrementRevenue($employeeId, $amount, $date = null)
    {
        $date = $date ? \Carbon\Carbon::parse($date)->format('Y-m-d') : now()->format('Y-m-d');

        $record = self::where('employee_id', $employeeId)
            ->whereDate('revenue_date', $date)
            ->first();

        if ($record) {
            // Mise à jour : incrémenter les valeurs existantes
            $record->revenue += $amount;
            $record->orders_count += 1;
            $record->save();
            return $record;
        } else {
            // Création : nouvelle entrée pour ce jour
            return self::create([
                'employee_id' => $employeeId,
                'revenue_date' => $date,
                'revenue' => $amount,
                'orders_count' => 1
            ]);
        }
    }
}
