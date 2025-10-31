<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
    ];

    /**
     * Récupérer la valeur d'un paramètre
     */
    public static function getValue($key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        if (!$setting) {
            return $default;
        }

        // Convertir selon le type
        switch ($setting->type) {
            case 'integer':
                return (int) $setting->value;
            case 'boolean':
                return filter_var($setting->value, FILTER_VALIDATE_BOOLEAN);
            default:
                return $setting->value;
        }
    }

    /**
     * Mettre à jour ou créer un paramètre
     */
    public static function setValue($key, $value, $type = 'string', $description = null)
    {
        try {
            // Convertir la valeur en string pour le stockage
            $valueToStore = is_string($value) ? $value : (string) $value;

            return self::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $valueToStore,
                    'type' => $type,
                    'description' => $description ?? self::getDescriptionFor($key),
                ]
            );
        } catch (\Exception $e) {
            Log::error('Erreur setValue:', [
                'key' => $key,
                'value' => $value,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Récupérer la description par défaut pour une clé
     */
    protected static function getDescriptionFor($key)
    {
        $descriptions = [
            'opening_time' => 'Heure d\'ouverture du restaurant',
            'closing_time' => 'Heure de fermeture du restaurant',
            'points_per_1000f' => 'Points gagnés pour 1000 F dépensés',
            'points_for_1000f_discount' => 'Points nécessaires pour une réduction de 1000 F',
            'referral_bonus_points' => 'Points bonus donnés au parrain lors d\'un parrainage',
        ];
        return $descriptions[$key] ?? null;
    }

    /**
     * Récupérer tous les paramètres comme un tableau associatif
     */
    public static function getAll()
    {
        $settings = self::all();
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting->key] = self::getValue($setting->key);
        }
        return $result;
    }
}
