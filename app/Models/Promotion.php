<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_promotion',
        'description',
        'type',
        'discount_value',
        'discount_type',
        'date_debut',
        'date_fin',
        'max_uses',
        'current_uses',
        'is_featured',
        'is_active',
        'code',
        'conditions'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'conditions' => 'array',
        'discount_value' => 'decimal:2'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'promotion_user');
    }

    /**
     * Vérifie si la promotion est active
     */
    public function isActive()
    {
        $now = now();
        return $now->between($this->date_debut, $this->date_fin) &&
               ($this->max_uses === null || $this->current_uses < $this->max_uses);
    }

    /**
     * Incrémente le nombre d'utilisations
     */
    public function incrementUses()
    {
        $this->increment('current_uses');
    }

    /**
     * Scope pour les promotions actives
     */
    public function scopeActive($query)
    {
        $now = now();
        return $query->where('date_debut', '<=', $now)
                    ->where('date_fin', '>=', $now)
                    ->where(function($q) {
                        $q->whereNull('max_uses')
                       ->orWhereRaw('current_uses < max_uses');
                    });
    }

    /**
     * Scope pour les promotions mises en avant
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope par type de promotion
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }
}
