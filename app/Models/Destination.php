<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'category_id','name','description','image','location','map_url'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public static function convertToEmbedUrl($googleMapsUrl)
{
    // For now just return the URL directly if it's already embed
    if (strpos($googleMapsUrl, '/maps/embed?') !== false) {
        return $googleMapsUrl;
    }

    // Convert normal Google Maps URL to embed format
    // Example: https://www.google.com/maps/place/Mt+Everest/... 
    // becomes: https://www.google.com/maps/embed?pb=!1m18!1m12!...
    // NOTE: This is tricky, safest way: use Google Maps "Share -> Embed a map" URL
    return $googleMapsUrl; // placeholder
}
public function getEmbedMapUrlAttribute()
{
    if (!$this->map_url) return null;

    // If it already contains /embed?pb=, return as is
    if (strpos($this->map_url, '/embed?pb=') !== false) {
        return $this->map_url;
    }

    // If it contains /maps/place/, attempt simple conversion
    if (strpos($this->map_url, '/maps/place/') !== false) {
        // Use urlencode to safely embed the place path
        $parts = explode('/maps/place/', $this->map_url);
        $embedUrl = 'https://www.google.com/maps/embed?pb=' . urlencode(end($parts));
        return $embedUrl;
    }

    // For other URLs, fallback to null
    return null;
}


}
