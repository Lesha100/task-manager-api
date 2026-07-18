<?php

declare(strict_types=1);

namespace App\Models;

use OpenApi\Attributes as OA;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[OA\Schema(
    schema: 'Task',
    required: ['title', 'priority', 'status'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', readOnly: true),
        new OA\Property(property: 'title', type: 'string', example: 'Implement CRUD and Swagger', maxLength: 255),
        new OA\Property(property: 'description', type: 'string', example: 'Finish Laravel test task', nullable: true),
        new OA\Property(property: 'due_date', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'create_date', type: 'string', format: 'date-time', readOnly: true),
        new OA\Property(property: 'priority', type: 'string', enum: ['low', 'medium', 'high']),
        new OA\Property(property: 'status', type: 'string', enum: ['pending', 'completed']),
        new OA\Property(property: 'category', type: 'string', example: 'Work', nullable: true),
    ]
)]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'due_date',
        'priority',
        'status',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'datetime',
            'priority' => TaskPriority::class,
            'status' => TaskStatus::class,
        ];
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        return $query->when(
            filled($search),
            fn (Builder $query) => $query->where(
                'title',
                'ILIKE',
                "%{$search}%"
            )
        );
    }

    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'due_date' => $query->orderBy('due_date'),
            'created_at' => $query->orderBy('created_at'),
            default => $query->latest(),
        };
    }
}
