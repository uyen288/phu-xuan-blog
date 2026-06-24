<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Post extends Model
{

    use SoftDeletes;
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'content',
        'thumbnail',
        'status',
        'views_count',
        'published_at',
        'is_featured',
        'category_id',
        'user_id',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where("is_approved", true);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    // LOCAL SCOPES

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
    public function scopePopular(Builder $query): Builder
    {
        return $query->orderByDesc('views_count');
    }
    public function scopeRecent(Builder $query, int $days = 7): Builder
    {
        return $query->where('published_at', '>=', now()->subDays($days));
    }
    public function scopeOfCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    // ACCESSOR

    protected function readingTime(): Attribute
    {
        return Attribute::make(
            get: fn() => max(1, (int) ceil(str_word_count(strip_tags($this->content)) / 200)) . " phút đọc",
        );
    }
}
