<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Throwable;

class Exception extends Model
{
    use HasFactory;

    protected $table = 'exceptions';

    protected $fillable = [
        'exception_class',
        'message',
        'code',
        'file',
        'line',
        'trace',
        'url',
        'method',
        'user_id',
        'ip_address',
        'context',
        'resolved',
    ];

    protected function casts(): array
    {
        return [
            'line' => 'integer',
            'context' => 'array',
            'resolved' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Persist an exception safely into the database.
     */
    public static function record(Throwable $e, array $context = []): ?self
    {
        try {
            $request = app()->bound('request') ? request() : null;
            $sanitizedInput = [];

            if ($request) {
                $sanitizedInput = $request->except([
                    'password',
                    'password_confirmation',
                    'current_password',
                    '_token',
                ]);
            }

            return static::create([
                'exception_class' => get_class($e),
                'message' => mb_substr($e->getMessage() ?: get_class($e), 0, 5000),
                'code' => (string) $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => mb_substr($e->getTraceAsString(), 0, 20000),
                'url' => $request?->fullUrl(),
                'method' => $request?->method(),
                'user_id' => auth()->id(),
                'ip_address' => $request?->ip(),
                'context' => array_merge([
                    'input' => $sanitizedInput,
                ], $context),
                'resolved' => false,
            ]);
        } catch (Throwable) {
            return null;
        }
    }
}
