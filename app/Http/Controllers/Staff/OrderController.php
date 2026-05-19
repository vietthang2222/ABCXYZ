<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class OrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HELPER TÍNH NGUYÊN LIỆU
    |--------------------------------------------------------------------------
    */

    private function calculateIngredientQuantity(
        $ingredient,
        $item,
        $productQty
    ) {

        /*
    |--------------------------------------------------------------------------
    | CÔNG THỨC GỐC
    |--------------------------------------------------------------------------
    */

        $baseQty = $ingredient->pivot->quantity;

        $finalQty = $baseQty;

        /*
    |--------------------------------------------------------------------------
    | SIZE MULTIPLIER
    |--------------------------------------------------------------------------
    */

        $sizeMultipliers = [

            'S' => 1,

            'M' => 1.3,

            'L' => 1.6,
        ];

        $sizeName = $item['size'] ?? 'S';

        $sizeMultiplier =
            $sizeMultipliers[$sizeName] ?? 1;

        /*
    |--------------------------------------------------------------------------
    | TĂNG THEO SIZE
    |--------------------------------------------------------------------------
    */

        $finalQty *= $sizeMultiplier;

        /*
    |--------------------------------------------------------------------------
    | ĐƯỜNG
    |--------------------------------------------------------------------------
    */

        if ($ingredient->type === 'sugar') {

            $sugarLevel =
                (int) ($item['sugar'] ?? 100);

            $finalQty *= ($sugarLevel / 100);
        }

        /*
    |--------------------------------------------------------------------------
    | ĐÁ
    |--------------------------------------------------------------------------
    */ elseif ($ingredient->type === 'ice') {

            $iceLevel =
                (int) ($item['ice'] ?? 100);

            $finalQty *= ($iceLevel / 100);
        }

        /*
    |--------------------------------------------------------------------------
    | NHÂN SỐ LƯỢNG SẢN PHẨM
    |--------------------------------------------------------------------------
    */

        return $finalQty * $productQty;
    }

    /*
    |--------------------------------------------------------------------------
    | DANH SÁCH ĐƠN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $orders = Order::with('items.product')
            ->latest()
            ->get();

        return view(
            'staff.orders.index',
            compact('orders')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM TẠO ĐƠN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $products = Product::with([
            'sizes',
            'ingredients'
        ])->get();

        $tables = Table::whereDoesntHave('orders', function ($q) {

            $q->where('status', 'pending');
        })->get();

        $categories = Category::all();

        return view(
            'staff.orders.create',
            compact(
                'products',
                'tables',
                'categories'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TẠO ĐƠN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'table_id' => 'required|exists:tables,id',

            'items' => 'required|array|min:1',

            'items.*.product_id' => 'required|exists:products,id',

            'items.*.qty' => 'required|integer|min:1',

        ]);

        $exists = Order::where(
            'table_id',
            $request->table_id
        )
            ->where('status', 'pending')
            ->exists();

        if ($exists) {

            return back()->with(
                'error',
                'Bàn này đã có đơn!'
            );
        }

        DB::beginTransaction();

        try {

            $order = Order::create([

                'user_id' => auth()->id(),

                'table_id' => $request->table_id,

                'total_price' => 0,

                'status' => 'pending'
            ]);

            $total = 0;

            foreach ($request->items as $item) {

                $product = Product::with([
                    'ingredients',
                    'sizes'
                ])->findOrFail(
                    $item['product_id']
                );

                $qty = $item['qty'];

                $sizeName = null;

                $price = $product->price;

                /*
                |--------------------------------------------------------------------------
                | SIZE
                |--------------------------------------------------------------------------
                */

                if (!empty($item['size_id'])) {

                    $size = ProductSize::where(
                        'id',
                        $item['size_id']
                    )
                        ->where(
                            'product_id',
                            $product->id
                        )
                        ->first();

                    if ($size) {

                        $price += $size->price;

                        $sizeName = $size->size;
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | CHECK TỒN KHO
                |--------------------------------------------------------------------------
                */

                foreach ($product->ingredients as $ingredient) {

                    $item['size'] = $sizeName;

                    $needQty = $this->calculateIngredientQuantity(
                        $ingredient,
                        $item,
                        $qty
                    );

                    if ($ingredient->stock < $needQty) {

                        DB::rollBack();

                        return back()->with(
                            'error',
                            'Nguyên liệu "' .
                                $ingredient->name .
                                '" không đủ tồn kho'
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | TRỪ KHO
                |--------------------------------------------------------------------------
                */

                foreach ($product->ingredients as $ingredient) {

                    $item['size'] = $sizeName;

                    $needQty = $this->calculateIngredientQuantity(
                        $ingredient,
                        $item,
                        $qty
                    );

                    $ingredient->decrement(
                        'stock',
                        $needQty
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | LƯU ORDER ITEM
                |--------------------------------------------------------------------------
                */

                OrderItem::create([

                    'order_id' => $order->id,

                    'product_id' => $product->id,

                    'quantity' => $qty,

                    'price' => $price,

                    'size' => $sizeName,

                    'sugar' => isset($item['sugar'])
                        ? (int) $item['sugar']
                        : null,

                    'ice' => isset($item['ice'])
                        ? (int) $item['ice']
                        : null,
                ]);

                $total += $price * $qty;
            }

            if ($total <= 0) {

                DB::rollBack();

                return back()->with(
                    'error',
                    'Vui lòng chọn ít nhất 1 món'
                );
            }

            $order->update([
                'total_price' => $total
            ]);

            Table::where(
                'id',
                $request->table_id
            )
                ->update([
                    'status' => 'using'
                ]);

            DB::commit();

            return redirect()
                ->route('staff.orders.index')
                ->with(
                    'success',
                    'Tạo đơn thành công'
                );
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Lỗi khi tạo đơn: ' .
                    $e->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $order = Order::with('items')
            ->findOrFail($id);

        $products = Product::with([
            'sizes',
            'ingredients'
        ])->get();

        $categories = Category::all();

        return view(
            'staff.orders.edit',
            compact(
                'order',
                'products',
                'categories'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ĐƠN
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([

            'items' => 'required|array|min:1',

            'items.*.product_id' => 'required|exists:products,id',

            'items.*.qty' => 'required|integer|min:1',

        ]);

        $order = Order::findOrFail($id);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | HOÀN KHO ITEM CŨ
            |--------------------------------------------------------------------------
            */

            $oldItems = OrderItem::where(
                'order_id',
                $order->id
            )->get();

            foreach ($oldItems as $oldItem) {

                $product = Product::with('ingredients')
                    ->find($oldItem->product_id);

                if ($product) {

                    foreach ($product->ingredients as $ingredient) {

                        $returnQty = $this->calculateIngredientQuantity(
                            $ingredient,
                            [
                                'sugar' => $oldItem->sugar,
                                'ice' => $oldItem->ice,
                                'size' => $oldItem->size,
                            ],
                            $oldItem->quantity
                        );

                        $ingredient->increment(
                            'stock',
                            $returnQty
                        );
                    }
                }
            }

            $order->items()->delete();

            $total = 0;

            /*
            |--------------------------------------------------------------------------
            | ITEM MỚI
            |--------------------------------------------------------------------------
            */

            foreach ($request->items as $item) {

                $product = Product::with([
                    'ingredients',
                    'sizes'
                ])->findOrFail(
                    $item['product_id']
                );

                $qty = $item['qty'];

                $sizeName = null;

                $price = $product->price;

                /*
                |--------------------------------------------------------------------------
                | SIZE
                |--------------------------------------------------------------------------
                */

                if (!empty($item['size_id'])) {

                    $size = ProductSize::where(
                        'id',
                        $item['size_id']
                    )
                        ->where(
                            'product_id',
                            $product->id
                        )
                        ->first();

                    if ($size) {

                        $price += $size->price;

                        $sizeName = $size->size;
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | CHECK TỒN KHO
                |--------------------------------------------------------------------------
                */

                foreach ($product->ingredients as $ingredient) {

                    $item['size'] = $sizeName;

                    $needQty = $this->calculateIngredientQuantity(
                        $ingredient,
                        $item,
                        $qty
                    );

                    if ($ingredient->stock < $needQty) {

                        DB::rollBack();

                        return back()->with(
                            'error',
                            'Nguyên liệu "' .
                                $ingredient->name .
                                '" không đủ tồn kho'
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | TRỪ KHO
                |--------------------------------------------------------------------------
                */

                foreach ($product->ingredients as $ingredient) {

                    $item['size'] = $sizeName;

                    $needQty = $this->calculateIngredientQuantity(
                        $ingredient,
                        $item,
                        $qty
                    );

                    $ingredient->decrement(
                        'stock',
                        $needQty
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | LƯU ITEM
                |--------------------------------------------------------------------------
                */

                OrderItem::create([

                    'order_id' => $order->id,

                    'product_id' => $product->id,

                    'quantity' => $qty,

                    'price' => $price,

                    'size' => $sizeName,

                    'sugar' => isset($item['sugar'])
                        ? (int) $item['sugar']
                        : null,

                    'ice' => isset($item['ice'])
                        ? (int) $item['ice']
                        : null,
                ]);

                $total += $price * $qty;
            }

            if ($total <= 0) {

                DB::rollBack();

                return back()->with(
                    'error',
                    'Đơn hàng không hợp lệ'
                );
            }

            $order->update([
                'total_price' => $total
            ]);

            DB::commit();

            return redirect()
                ->route('staff.orders.index')
                ->with(
                    'success',
                    'Cập nhật đơn thành công'
                );
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Lỗi cập nhật: ' .
                    $e->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CHI TIẾT
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $order = Order::with([
            'items.product.ingredients',
            'user'
        ])->findOrFail($id);

        return view(
            'staff.orders.show',
            compact('order')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KHÔNG CHO XÓA
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        return back()->with(
            'error',
            'Không được phép xóa đơn!'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HỦY ĐƠN
    |--------------------------------------------------------------------------
    */

    public function cancel(Request $request, $id)
    {
        $request->validate([

            'reason' => 'required|string|max:255'

        ]);

        DB::beginTransaction();

        try {

            $order = Order::with(
                'items.product.ingredients'
            )->findOrFail($id);

            if ($order->status === 'paid') {

                return back()->with(
                    'error',
                    'Đơn đã thanh toán'
                );
            }

            if ($order->status === 'cancelled') {

                return back()->with(
                    'info',
                    'Đơn đã hủy trước đó'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | HOÀN KHO
            |--------------------------------------------------------------------------
            */

            foreach ($order->items as $item) {

                $product = $item->product;

                if ($product) {

                    foreach ($product->ingredients as $ingredient) {

                        $returnQty = $this->calculateIngredientQuantity(
                            $ingredient,
                            [
                                'sugar' => $item->sugar,
                                'ice' => $item->ice,
                                'size' => $item->size,
                            ],
                            $item->quantity
                        );

                        $ingredient->increment(
                            'stock',
                            $returnQty
                        );
                    }
                }
            }

            $order->update([
                'status' => 'cancelled'
            ]);

            DB::table('cancelled_orders')->insert([

                'order_id' => $order->id,

                'cancelled_by' => auth()->id(),

                'reason' => $request->reason,

                'cancelled_at' => now(),

                'created_at' => now(),

                'updated_at' => now(),
            ]);

            Table::where(
                'id',
                $order->table_id
            )
                ->update([
                    'status' => 'empty'
                ]);

            DB::commit();

            return back()->with(
                'success',
                'Hủy đơn thành công'
            );
        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Lỗi hủy đơn: ' .
                    $e->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | THANH TOÁN
    |--------------------------------------------------------------------------
    */

    public function pay($id)
    {
        $order = Order::findOrFail($id);

        if ($order->status === 'paid') {

            return back()->with(
                'info',
                'Đơn đã thanh toán'
            );
        }

        if ($order->status === 'cancelled') {

            return back()->with(
                'error',
                'Đơn đã bị hủy'
            );
        }

        $order->update([
            'status' => 'paid'
        ]);

        Table::where(
            'id',
            $order->table_id
        )
            ->update([
                'status' => 'empty'
            ]);

        return back()->with(
            'success',
            'Đã thanh toán'
        );
    }
}
