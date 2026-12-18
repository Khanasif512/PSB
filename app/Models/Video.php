<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'presenter',
        'description',
        'video_url',
        'thumbnail',
        'secondary_thumbnail',
        'published_date',
        'event_date',
        'venue',
        'duration',
        'related_event_url',
        'related_event_label',
        'is_featured',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'event_date' => 'date',
            'is_featured' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    public function scopeHomepageVideos(Builder $query): Builder
    {
        return $query
            ->where('is_visible', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('published_date')
            ->orderByDesc('id');
    }

    public static function supportsVideoUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (!is_array($parts) || !in_array($parts['scheme'] ?? '', ['https', 'http'], true)) {
            return false;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com', 'youtu.be'], true)) {
            return self::youtubeId($parts) !== null;
        }

        if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)) {
            return self::vimeoId($path) !== null;
        }

        return strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'mp4';
    }

    public function getEmbedUrlAttribute(): string
    {
        $parts = parse_url($this->video_url);
        if (!is_array($parts)) {
            return '';
        }

        $host = strtolower($parts['host'] ?? '');
        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com', 'youtu.be'], true)) {
            $id = self::youtubeId($parts);
            return $id ? 'https://www.youtube-nocookie.com/embed/' . $id . '?autoplay=1&rel=0' : '';
        }

        if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)) {
            $id = self::vimeoId($parts['path'] ?? '');
            return $id ? 'https://player.vimeo.com/video/' . $id . '?autoplay=1' : '';
        }

        return $this->video_url;
    }

    public function isDirectVideo(): bool
    {
        $path = parse_url($this->video_url, PHP_URL_PATH);

        return is_string($path) && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'mp4';
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('Backend/videoimage/' . $this->thumbnail) : null;
    }

    public function getSecondaryThumbnailUrlAttribute(): ?string
    {
        return $this->secondary_thumbnail ? asset('Backend/videoimage/' . $this->secondary_thumbnail) : null;
    }

    private static function youtubeId(array $parts): ?string
    {
        $host = strtolower($parts['host'] ?? '');
        parse_str($parts['query'] ?? '', $query);
        $id = $host === 'youtu.be'
            ? trim($parts['path'] ?? '', '/')
            : ($query['v'] ?? null);

        if (!$id && preg_match('~/(?:embed|shorts|live)/([A-Za-z0-9_-]+)~', $parts['path'] ?? '', $matches) === 1) {
            $id = $matches[1];
        }

        return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $id) === 1 ? $id : null;
    }

    private static function vimeoId(string $path): ?string
    {
        return preg_match('~^/(?:video/)?(\d+)(?:$|/)~', $path, $matches) === 1
            ? $matches[1]
            : null;
    }
}
