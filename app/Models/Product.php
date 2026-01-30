<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Enums\ProductEnum;
use App\Core\Traits\HasFilterTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

final class Product extends Model implements HasMedia
{
    use HasFilterTrait;
    use HasTranslations;
    use InteractsWithMedia;
    use SoftDeletes;

    public array $translatable = ['title', 'description'];

    protected $fillable = [
        'title',
        'description',
        'price',
        'old_price',
        'qty',
        'status',
        'category_id',
        'sub_category_id',
        'brand_id',
        'best_offers',
        'new_arrival',
        'recommended',
        'most_selling',
        'video_url',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function productAttributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function productColors(): HasMany
    {
        return $this->hasMany(ProductColor::class);
    }

    public function productSizes(): HasMany
    {
        return $this->hasMany(ProductSize::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection(ProductEnum::MainImage->value)->singleFile();
        $this->addMediaCollection(ProductEnum::AdditionalImage->value);
    }

    public function mainImage(): Attribute
    {
        return Attribute::get(fn () => $this->getFirstMediaUrl(ProductEnum::MainImage->value));
    }

    public function additionalImages(): Attribute
    {
        return Attribute::get(fn () => $this->getMedia(ProductEnum::AdditionalImage->value));
    }

    public function rates(): HasMany
    {
        return $this->hasMany(ProductRate::class);
    }
}
