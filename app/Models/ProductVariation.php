<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    use HasFactory;

    protected $fillable = ['size_id', 'color_id', 'product_id', 'variation_id', 'image'];

    protected $appends = ['image_url'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function size()
    {
        return $this->belongsTo('App\Models\ProductSize', 'size_id', 'id');
    }

    public function color()
    {
        return $this->belongsTo('App\Models\ProductColor', 'color_id', 'id');
    }

    public function getHasCustomImageAttribute(): bool
    {
        if (empty($this->image)) {
            return false;
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return true;
        }
        return file_exists(public_path('uploads/variations/' . $this->image))
            || file_exists(public_path('uploads/products/' . $this->image));
    }

    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            $base = pathinfo($this->image, PATHINFO_FILENAME);
            if (file_exists(public_path('uploads/variations/' . $base . '.webp'))) {
                return asset('uploads/variations/' . $base . '.webp');
            }
            if (file_exists(public_path('uploads/variations/' . $this->image))) {
                return asset('uploads/variations/' . $this->image);
            }
            if (file_exists(public_path('uploads/products/' . $this->image))) {
                return asset('uploads/products/' . $this->image);
            }
        }

        if ($this->relationLoaded('product') && $this->product) {
            return $this->product->thumbnail_url;
        }
        if ($this->product_id) {
            $prod = $this->product()->first();
            if ($prod) {
                return $prod->thumbnail_url;
            }
        }

        return asset('backend/images/no_images.png');
    }

    public function hasTransactions()
    {
        return \App\Models\PurchaseItem::where('product_variation_id', $this->id)->exists() ||
               \App\Models\InvoiceItem::where('product_variation_id', $this->id)->exists() ||
               \App\Models\TransferItem::where('product_variation_id', $this->id)->exists() ||
               \App\Models\AdjustStockItem::where('product_variation_id', $this->id)->exists() ||
               \App\Models\ReturnPurchaseItem::where('product_variation_id', $this->id)->exists();
    }
}
