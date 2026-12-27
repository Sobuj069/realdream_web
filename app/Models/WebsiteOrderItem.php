<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsiteOrderItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = ['image_url', 'variation_label'];

    public function order()
    {
        return $this->belongsTo(WebsiteOrder::class, 'website_order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function variation()
    {
        return $this->belongsTo(ProductVariation::class, 'product_variation_id');
    }

    public function getImageUrlAttribute()
    {
        if (!empty($this->product_image)) {
            return $this->product_image;
        }
        if ($this->product_variation_id && $this->variation && $this->variation->has_custom_image) {
            return $this->variation->image_url;
        }
        if ($this->product && !empty($this->product->thumbnail_url)) {
            return $this->product->thumbnail_url;
        }
        return asset('backend/images/no_images.png');
    }

    public function getVariationLabelAttribute(): string
    {
        if ($this->product_variation_id) {
            $var = $this->relationLoaded('variation') ? $this->variation : $this->variation()->with(['size', 'color'])->first();
            if ($var) {
                $parts = [];
                if ($var->size?->size) {
                    $parts[] = 'Size: ' . $var->size->size;
                }
                if ($var->color?->color) {
                    $parts[] = 'Color: ' . $var->color->color;
                }
                if (!empty($parts)) {
                    return implode(' | ', $parts);
                }
            }
        }
        return trim((string) ($this->attributes['variant_label'] ?? ''));
    }

    public function getSubtotalAttribute($value)
    {
        if ($value !== null && (float)$value > 0) {
            return (float)$value;
        }
        return (float)($this->total_price ?: (($this->unit_price ?: 0) * ($this->quantity ?: 1)));
    }

    public function getProductCodeAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }
        return $this->product_barcode ?: ($this->product?->barcode ?: 'N/A');
    }

    protected static function booted()
    {
        static::saving(function ($item) {
            if (isset($item->unit_price) && isset($item->quantity)) {
                $item->total_price = $item->total_price ?: ($item->unit_price * $item->quantity);
                $item->subtotal = $item->subtotal ?: $item->total_price;
            }
            if (!empty($item->product_barcode) && empty($item->product_code)) {
                $item->product_code = $item->product_barcode;
            }
        });
    }
}
