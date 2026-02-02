# Grocery E-commerce RESTful API

A production-ready Laravel API for a grocery e-commerce platform with authentication, product management, cart functionality, orders, and payments.

## Features

- ✅ **Authentication** - Laravel Sanctum token-based authentication
- ✅ **User Roles** - Admin and Customer roles
- ✅ **Products** - Products with categories, images, and variants
- ✅ **Nested Categories** - Hierarchical category structure
- ✅ **Cart System** - Guest cart (session/UUID) and authenticated user cart
- ✅ **Cart Merging** - Automatic guest cart merge after login
- ✅ **Orders** - Complete order management with status tracking
- ✅ **Payments** - Stripe-ready payment processing with webhook support
- ✅ **API Versioning** - Versioned API routes (v1)
- ✅ **Request Validation** - Form request validation classes
- ✅ **API Resources** - Consistent JSON response formatting
- ✅ **Security** - Mass assignment protection, rate limiting, middleware

## Database Schema

### Core Tables

- **users** - User accounts with roles (admin/customer)
- **categories** - Product categories with parent-child relationships
- **products** - Product catalog
- **product_images** - Product images with primary image support
- **product_variants** - Product variants (size, weight, etc.) with stock management
- **carts** - Shopping carts (user-based or guest UUID-based)
- **cart_items** - Cart items with quantity and price snapshots
- **orders** - Customer orders with shipping information
- **order_items** - Order line items with product snapshots
- **payments** - Payment records with Stripe integration support

### Relationships

```
User
├── Cart (1:1)
└── Orders (1:many)

Category
├── Parent Category (belongsTo)
├── Children Categories (hasMany)
└── Products (hasMany)

Product
├── Category (belongsTo)
├── Images (hasMany)
├── Variants (hasMany)
├── Cart Items (hasMany)
└── Order Items (hasMany)

Cart
├── User (belongsTo, nullable)
└── Items (hasMany)

Order
├── User (belongsTo)
├── Items (hasMany)
└── Payments (hasMany)

Payment
└── Order (belongsTo)
```

## Installation

1. **Clone the repository**
   ```bash
   cd grocery-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   Update `.env` with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=grocery_api
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Create storage link (for product/category image uploads)**
   ```bash
   php artisan storage:link
   ```
   This links `public/storage` to `storage/app/public` so uploaded images are served correctly.

7. **Start server**
   ```bash
   php artisan serve
   ```

## API Endpoints

### Authentication

#### Register
```http
POST /api/v1/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password",
  "phone": "+1234567890",
  "address": "123 Main St"
}
```

**Response:**
```json
{
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "customer"
  },
  "token": "1|xxxxxxxxxxxx"
}
```

#### Login
```http
POST /api/v1/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  },
  "token": "2|xxxxxxxxxxxx"
}
```

#### Logout
```http
POST /api/v1/logout
Authorization: Bearer {token}
```

#### Get Current User
```http
GET /api/v1/user
Authorization: Bearer {token}
```

### Categories

#### List Categories
```http
GET /api/v1/categories?parent_id=1&with_children=true
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Fruits",
      "slug": "fruits",
      "description": "Fresh fruits",
      "is_active": true,
      "children": []
    }
  ]
}
```

#### Get Category Tree
```http
GET /api/v1/categories/tree
```

#### Get Single Category
```http
GET /api/v1/categories/{id}
```

### Products

#### List Products
```http
GET /api/v1/products?category_id=1&search=apple&featured=true&per_page=15
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "Fresh Apples",
      "slug": "fresh-apples",
      "description": "Crisp and juicy apples",
      "base_price": "5.99",
      "min_price": "5.99",
      "max_price": "12.99",
      "is_active": true,
      "category": {...},
      "images": [...],
      "variants": [...]
    }
  ],
  "links": {...},
  "meta": {...}
}
```

#### Get Single Product
```http
GET /api/v1/products/{id}
```

#### Create Product (Admin)
```http
POST /api/v1/products
Authorization: Bearer {admin_token}
Content-Type: application/json

{
  "name": "Fresh Oranges",
  "slug": "fresh-oranges",
  "description": "Sweet oranges",
  "category_id": 1,
  "base_price": 4.99,
  "is_active": true
}
```

#### Update Product (Admin)
```http
PUT /api/v1/products/{id}
Authorization: Bearer {admin_token}
```

#### Delete Product (Admin)
```http
DELETE /api/v1/products/{id}
Authorization: Bearer {admin_token}
```

### Cart

#### Get Cart
```http
GET /api/v1/cart
Cookie: guest_uuid=xxxxx (for guests)
Authorization: Bearer {token} (for authenticated users)
```

**Response:**
```json
{
  "data": {
    "id": 1,
    "user_id": null,
    "guest_uuid": "xxxxx",
    "subtotal": "15.98",
    "total_items": 3,
    "items": [
      {
        "id": 1,
        "product_id": 1,
        "product_variant_id": 1,
        "quantity": 2,
        "price": "5.99",
        "subtotal": "11.98",
        "product": {...},
        "variant": {...}
      }
    ]
  }
}
```

#### Add to Cart
```http
POST /api/v1/cart/add
Content-Type: application/json

{
  "product_id": 1,
  "product_variant_id": 1,
  "quantity": 2
}
```

#### Update Cart Item
```http
PUT /api/v1/cart/items/{cartItemId}
Content-Type: application/json

{
  "quantity": 3
}
```

#### Remove Cart Item
```http
DELETE /api/v1/cart/items/{cartItemId}
```

#### Clear Cart
```http
DELETE /api/v1/cart/clear
```

### Orders

#### List Orders
```http
GET /api/v1/orders?status=pending&per_page=15
Authorization: Bearer {token}
```

#### Get Single Order
```http
GET /api/v1/orders/{id}
Authorization: Bearer {token}
```

#### Checkout
```http
POST /api/v1/orders/checkout
Authorization: Bearer {token}
Content-Type: application/json

{
  "shipping_name": "John Doe",
  "shipping_email": "john@example.com",
  "shipping_phone": "+1234567890",
  "shipping_address": "123 Main St",
  "shipping_city": "New York",
  "shipping_state": "NY",
  "shipping_postal_code": "10001",
  "shipping_country": "USA",
  "notes": "Please leave at door",
  "payment_method": "stripe"
}
```

**Response:**
```json
{
  "message": "Order created successfully",
  "data": {
    "id": 1,
    "order_number": "ORD-XXXXX",
    "status": "pending",
    "subtotal": "15.98",
    "tax": "0.00",
    "shipping": "0.00",
    "total": "15.98",
    "items": [...],
    "created_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

#### Cancel Order
```http
POST /api/v1/orders/{id}/cancel
Authorization: Bearer {token}
```

### Payments

#### Process Payment
```http
POST /api/v1/payments/process
Authorization: Bearer {token}
Content-Type: application/json

{
  "order_id": 1,
  "payment_method": "stripe",
  "payment_intent_id": "pi_xxxxx",
  "metadata": {}
}
```

**Response:**
```json
{
  "message": "Payment processed",
  "data": {
    "id": 1,
    "order_id": 1,
    "payment_method": "stripe",
    "payment_intent_id": "pi_xxxxx",
    "status": "succeeded",
    "amount": "15.98",
    "paid_at": "2024-01-01T00:00:00.000000Z"
  }
}
```

#### Confirm Payment
```http
POST /api/v1/payments/{id}/confirm
Authorization: Bearer {token}
```

#### Payment Webhook (Stripe)
```http
POST /api/v1/payments/webhook
X-Stripe-Signature: xxxxx
```

## Authentication

All protected endpoints require a Bearer token in the Authorization header:

```http
Authorization: Bearer {your_token_here}
```

Tokens are obtained through the `/api/v1/login` or `/api/v1/register` endpoints.

## Guest Cart Support

Guest carts are supported using:
- **Session ID** - Automatically managed by Laravel
- **Guest UUID** - Stored in cookie (`guest_uuid`)

When a guest logs in, their cart is automatically merged with their user cart.

## Rate Limiting

API endpoints are rate-limited. Configure in `app/Http/Kernel.php`:

```php
'api' => [
    \Illuminate\Routing\Middleware\ThrottleRequests::class.':60,1',
],
```

## Security Best Practices

1. **Mass Assignment Protection** - All models use `$fillable` arrays
2. **Request Validation** - Form request classes validate all inputs
3. **SQL Injection Protection** - Eloquent ORM with parameter binding
4. **XSS Protection** - Input sanitization and output escaping
5. **CSRF Protection** - Enabled for stateful requests
6. **Rate Limiting** - Prevents abuse
7. **Token Expiration** - Sanctum tokens can be configured to expire

## Stripe Integration

To enable Stripe payments:

1. Add Stripe keys to `.env`:
   ```env
   STRIPE_KEY=pk_test_xxxxx
   STRIPE_SECRET=sk_test_xxxxx
   STRIPE_WEBHOOK_SECRET=whsec_xxxxx
   ```

2. Install Stripe PHP SDK:
   ```bash
   composer require stripe/stripe-php
   ```

3. Update `PaymentController::processStripePayment()` with actual Stripe API calls

## Error Responses

All errors follow a consistent format:

```json
{
  "message": "Error message",
  "errors": {
    "field": ["Validation error message"]
  }
}
```

HTTP Status Codes:
- `200` - Success
- `201` - Created
- `422` - Validation Error
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `500` - Server Error

## Folder Structure

```
grocery-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/V1/
│   │   │       ├── AuthController.php
│   │   │       ├── CartController.php
│   │   │       ├── CategoryController.php
│   │   │       ├── OrderController.php
│   │   │       ├── PaymentController.php
│   │   │       └── ProductController.php
│   │   ├── Middleware/
│   │   │   ├── EnsureUserIsAdmin.php
│   │   │   └── MergeGuestCart.php
│   │   ├── Requests/
│   │   │   ├── Auth/
│   │   │   ├── Cart/
│   │   │   ├── Order/
│   │   │   ├── Payment/
│   │   │   └── Product/
│   │   └── Resources/
│   │       ├── CartResource.php
│   │       ├── CategoryResource.php
│   │       ├── OrderResource.php
│   │       ├── PaymentResource.php
│   │       └── ProductResource.php
│   └── Models/
│       ├── Cart.php
│       ├── Category.php
│       ├── Order.php
│       ├── Payment.php
│       ├── Product.php
│       └── User.php
├── database/
│   └── migrations/
├── routes/
│   └── api.php
└── config/
```

## Testing

Create tests using PHPUnit:

```bash
php artisan make:test Api/V1/ProductControllerTest
```

## License

MIT License
