<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    protected $fillable = ['title', 'description', 'image', 'views'];

    // Scope: newest records first
    public function scopeOrderByLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Increase the view counter
    public function incrementView()
    {
        $this->increment('views');
    }

    protected static function boot()
    {
        parent::boot();

        // Delete the cover image and inline images when an article is deleted
        static::deleting(function ($news) {
            $news->deleteImagesFromDescription();

            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }
        });

        // Delete the old cover image when it is replaced
        static::updating(function ($news) {
            if ($news->isDirty('image')) {
                $oldImage = $news->getOriginal('image');
                if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
        });
    }

    // Delete images embedded in the description
    public function deleteImagesFromDescription()
    {
        $images = $this->extractImages($this->description);

        foreach ($images as $file) {
            $file = str_replace('/storage/', '', parse_url($file, PHP_URL_PATH));
            if (Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }
    }

    // Extract image URLs from the description HTML
    private function extractImages($content): array
    {
        preg_match_all('/<img[^>]+src="([^">]+)"/', $content, $matches);
        return $matches[1] ?? [];
    }
}
