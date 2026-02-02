<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    protected function getOrCreateCart(Request $request): Cart
    {
        $user = $request->user();

        if ($user) {
            return Cart::firstOrCreate(
                ['user_id' => $user->id],
                ['expires_at' => now()->addDays(30)]
            );
        }

        // Guest cart (no session - API uses cookie or header only)
        $guestUuid = $request->cookie('guest_uuid')
            ?? $request->header('X-Guest-Cart-ID')
            ?? Str::uuid()->toString();

        $cart = Cart::firstOrCreate(
            [
                'user_id' => null,
                'guest_uuid' => $guestUuid,
            ],
            [
                'session_id' => null,
                'expires_at' => now()->addDays(7),
            ]
        );

        return $cart;
    }

    public function show(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cart->load(['items.product.images', 'items.variant']);

        return response()->json([
            'data' => new CartResource($cart),
        ]);
    }

    public function add(AddToCartRequest $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $product = Product::findOrFail($request->product_id);

        // Validate product is active
        if (! $product->is_active) {
            return response()->json([
                'message' => 'Product is not available',
            ], 422);
        }

        // Check if variant is required
        if ($product->variants()->exists() && ! $request->product_variant_id) {
            return response()->json([
                'message' => 'Product variant is required',
            ], 422);
        }

        // Get variant if provided
        $variant = null;
        if ($request->product_variant_id) {
            $variant = ProductVariant::findOrFail($request->product_variant_id);

            if (! $variant->is_active) {
                return response()->json([
                    'message' => 'Product variant is not available',
                ], 422);
            }

            // Check stock
            if (! $variant->isInStock($request->quantity)) {
                return response()->json([
                    'message' => 'Insufficient stock. Available: ' . $variant->stock_quantity,
                ], 422);
            }

            $price = $variant->price;
        } else {
            $price = $product->base_price;
        }

        // Check if item already exists in cart
        $existingItem = $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $request->product_variant_id)
            ->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $request->quantity;

            // Validate stock for variant
            if ($variant && ! $variant->isInStock($newQuantity)) {
                return response()->json([
                    'message' => 'Insufficient stock. Available: ' . $variant->stock_quantity,
                ], 422);
            }

            $existingItem->update(['quantity' => $newQuantity]);
            $cartItem = $existingItem;
        } else {
            $cartItem = $cart->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $request->product_variant_id,
                'quantity' => $request->quantity,
                'price' => $price,
            ]);
        }

        $cart->load(['items.product.images', 'items.variant']);

        return response()->json([
            'message' => 'Item added to cart',
            'data' => new CartResource($cart),
        ], 201);
    }

    public function update(UpdateCartItemRequest $request, CartItem $cartItem): JsonResponse
    {
        // Verify cart ownership
        $cart = $this->getOrCreateCart($request);
        if ($cartItem->cart_id !== $cart->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        // Check stock if variant exists
        if ($cartItem->variant) {
            if (! $cartItem->variant->isInStock($request->quantity)) {
                return response()->json([
                    'message' => 'Insufficient stock. Available: ' . $cartItem->variant->stock_quantity,
                ], 422);
            }
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $cart->load(['items.product.images', 'items.variant']);

        return response()->json([
            'message' => 'Cart item updated',
            'data' => new CartResource($cart),
        ]);
    }

    public function remove(Request $request, CartItem $cartItem): JsonResponse
    {
        // Verify cart ownership
        $cart = $this->getOrCreateCart($request);
        if ($cartItem->cart_id !== $cart->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $cartItem->delete();

        $cart->load(['items.product.images', 'items.variant']);

        return response()->json([
            'message' => 'Item removed from cart',
            'data' => new CartResource($cart),
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cart->clear();

        return response()->json([
            'message' => 'Cart cleared',
            'data' => new CartResource($cart),
        ]);
    }

    public function validateCoupon(Request $request): JsonResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:64']]);
        $code = trim($request->input('code'));
        $cart = $this->getOrCreateCart($request);
        $cart->load('items');

        if ($cart->isEmpty()) {
            return response()->json([
                'valid' => false,
                'message' => 'Cart is empty',
            ], 422);
        }

        $coupon = Coupon::where('code', $code)->first();
        if (! $coupon) {
            return response()->json([
                'valid' => false,
                'message' => 'Invalid coupon code',
            ], 422);
        }

        if (! $coupon->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => 'Coupon has expired or is no longer active',
            ], 422);
        }

        $subtotal = $cart->subtotal;
        if ($subtotal < $coupon->minimum_order_amount) {
            return response()->json([
                'valid' => false,
                'message' => 'Minimum order amount for this coupon is ₹' . number_format($coupon->minimum_order_amount, 0),
            ], 422);
        }

        $discountAmount = $coupon->calculateDiscount($subtotal);

        return response()->json([
            'valid' => true,
            'discount_amount' => round($discountAmount, 2),
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'name' => $coupon->name,
                'type' => $coupon->type,
                'discount_value' => $coupon->discount_value,
            ],
        ]);
    }
}
