<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'user_id',
        'symbol',
        'condition',
        'price',
        'notify',
        'triggered'
    ];

    protected $casts = [
        'price' => 'float',
        'triggered' => 'boolean'
    ];

    public function check($currentPrice)
    {
        if ($this->triggered) {
            return false;
        }

        $shouldTrigger = false;

        switch ($this->condition) {
            case 'above':
                $shouldTrigger = $currentPrice >= $this->price;
                break;
            case 'below':
                $shouldTrigger = $currentPrice <= $this->price;
                break;
        }

        if ($shouldTrigger) {
            $this->update(['triggered' => true]);
            $this->sendNotification($currentPrice);
        }

        return $shouldTrigger;
    }

    protected function sendNotification($currentPrice)
    {
        // Send notification via email, SMS, or webhook
        // Implementation depends on notify type
    }
}
