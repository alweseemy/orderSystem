 Order System API

Laravel REST API for authentication, orders management, and payments with support for **multiple payment gateways** using the **Strategy Pattern**.

#Tech

- Laravel
- PHP 8+
- MySQL
- JWT Authentication 
- Laravel Media Library (user profile image)
- RESTful API (API only – no frontend)


## Project Scope

- API only (no dashboard / views)
- No Products module (order items store product data directly)
- Clean architecture (DTOs, Services, Enums)
- Multiple payment gateways (Demo implementation)
- Webhook handling (Demo)


##  How to Run the Project

### 1 Clone the repository
```bash
git clone <https://github.com/alweseemy/orderSystem.git>
cd order-system
```

### 2 Install dependencies
```bash
composer install
```

### 3 Environment setup

 .env.example to .env


Update database credentials in `.env`:
```env
DB_DATABASE=order_system
DB_USERNAME=root
DB_PASSWORD=
```


### 4 generate application key
```bash
php artisan key:generate
```

### 5️⃣ Generate JWT secret
```bash
php artisan jwt:secret
```

### 6 Run migrations
```bash
php artisan migrate
```

### (option) Storage link
Required if user profile images are enabled:
```bash
php artisan storage:link
```

### start the server
```bash
php artisan serve
```

The API will be available at:
```
http://localhost:8000/api/v1
```

---


# Authentication

### Register
POST /api/register

Payload:
{
  "name": "Ahmed",
  "email": "ahmed@test.com",
  "password": "password",
  "password_confirmation": "password"
}

Returns:
- JWT token
- User data


### Login
POST /api/login

Payload:
{
  "email": "ahmed@test.com",
  "password": "password"
}

- JWT-based authentication
- Rate limit: 5 attempts / 60 seconds


## Protected Routes

All routes below require:
Authorization: Bearer {token}


##  Orders

### Create Order
POST /api/orders

Payload:
{
  "items": [
    {
      "product_name": "iPhone 15",
      "quantity": 1,
      "price": 1000,
      "options": {
        "color": "black"
      }
    }
  ]
}

- Order status starts as `pending`
- Total amount calculated automatically


### Update Order
PUT /api/orders/{order}

- Allowed only if order status = `pending`
- Replaces order items completely


### Confirm Order
PATCH /api/orders/{order}/confirm

- Allowed only if order status = `pending`


### Cancel Order
PATCH /api/orders/{order}/cancel

- Allowed if status = `pending` or `confirmed`
- Not allowed if order has a paid payment


### Delete Order
DELETE /api/orders/{order}

- Allowed only if order has no payments


### View Orders
GET /api/orders
GET /api/orders?status=pending|confirmed|cancelled

- Supports filtering by status


## Order Identifiers

Each order has:
- id (internal system identifier)
- uuid (unique external identifier)
- order_reference (human-readable reference)


## Payments

### Pay Order
POST /api/orders/{order}/pay

Payload:
{
  "gateway": "stripe",
  "idempotency_key": "unique-key-123"
}

- Supported gateways: stripe, paypal (Demo)
- Order must be confirmed
- Multiple payment attempts allowed
- Payment blocked if order already paid

---

##  Webhooks (Demo)

POST /api/webhooks/{gateway}

Payload example:
{
  "provider_payment_id": "stripe_65f2a9c8e3d21",
  "status": "paid"
}

---

##  Architecture

- DTOs: OrderDto, OrderItemDto ,userDto ,LoginDto
- Services: OrderService, PaymentService, WebhookService ,Userservice ,AuthenticationServices
- Enums: OrderEnum, PaymentEnum  ,UserEnum
- Strategy Pattern for payment gateways

## API Testing

A Postman collection is included in the repository for testing all endpoints.

Path:

\postman\Ordersystem.postman_collection

A sample Postman environment is included:

\postman\Base_url.postman_environment


