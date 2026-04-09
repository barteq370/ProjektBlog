<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use App\Models\User;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'lead',
        'content',
        'author',
        'photo',
        'category',
        'tags',
        'is_published',
        'user_id',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public static function categories(): array
    {
        return [
            'all' => 'Wszystkie kategorie',
            'uncategorized' => 'Inne',
            'laravel' => 'Laravel',
            'react' => 'React',
            'ai' => 'AI & Copilot',
            'php' => 'PHP',
            'tutorial' => 'Tutorial',
        ];
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(function (Builder $query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('lead', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['category']) && $filters['category'] !== 'all') {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['tag'])) {
            $tag = $filters['tag'];
            $query->where('tags', 'like', "%{$tag}%");
        }

        return $query;
    }

    public function getExcerptAttribute(): string
    {
        if ($this->lead) {
            return Str::limit($this->lead, 180);
        }

        return Str::limit(Str::of(strip_tags($this->content))->trim(), 180);
    }

    public function getReadTimeAttribute(): string
    {
        $words = str_word_count(strip_tags($this->content));
        $minutes = max(1, (int) ceil($words / 200));

        return "{$minutes} min czytania";
    }

    public function setTagsAttribute($value): void
    {
        if (is_array($value)) {
            $value = collect($value)
                ->map(fn ($tag) => trim($tag))
                ->filter()
                ->implode(',');
        }

        $this->attributes['tags'] = trim($value);
    }

    public function getTagsAttribute($value): array
    {
        if (empty($value)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }
}
