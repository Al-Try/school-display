<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'youtube_url',
        'is_active'
    ];

    // optional accessor to return embeddable url
    public function getUrlAttribute()
    {
        // Jika youtube_url disimpan sebagai "https://www.youtube.com/watch?v=xxxx"
        // ubah menjadi embed url jika perlu
        $url = $this->attributes['youtube_url'] ?? null;
        if (!$url) return null;

        // simple transform for youtube watch -> embed
        if (strpos($url, 'youtube.com/watch') !== false) {
            parse_str(parse_url($url, PHP_URL_QUERY), $qs);
            if (!empty($qs['v'])) {
                return 'https://www.youtube.com/embed/' . $qs['v'] . '?autoplay=1&mute=1&rel=0';
            }
        }

        // if already an embed or other url, return as-is
        return $url;
    }
}
