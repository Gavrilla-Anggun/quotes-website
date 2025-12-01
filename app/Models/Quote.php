<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = ['content', 'author', 'category', 'description', 'image_url'];

    protected $appends = ['category_color', 'excerpt'];

    public function getCategoryColorAttribute()
    {
        $colors = [
            'motivasi' => 'bg-blue-100 text-blue-800',
            'kehidupan' => 'bg-green-100 text-green-800',
            'cinta' => 'bg-pink-100 text-pink-800',
            'sukses' => 'bg-yellow-100 text-yellow-800',
            'inspirasi' => 'bg-purple-100 text-purple-800',
            'bijak' => 'bg-indigo-100 text-indigo-800',
            'kerja' => 'bg-orange-100 text-orange-800',
        ];

        return $colors[$this->category] ?? 'bg-gray-100 text-gray-800';
    }

    public function getExcerptAttribute()
    {
        return str()->limit($this->content, 100);
    }

    public function getImageUrlAttribute($value)
    {
        if ($value) {
            return $value;
        }
        
        // Default images based on category
        $defaultImages = [
            'motivasi' => 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80',
            'kehidupan' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80',
            'cinta' => 'https://images.unsplash.com/photo-1518568814500-bf0f8d125f46?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80',
            'sukses' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80',
            'inspirasi' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80',
        ];

        return $defaultImages[$this->category] ?? 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1172&q=80';
    }
}