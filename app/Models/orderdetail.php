<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    use HasFactory;

    // Cấp quyền lưu dữ liệu
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    // Chi tiết này thuộc về 1 Đơn hàng
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Chi tiết này là của 1 Sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}