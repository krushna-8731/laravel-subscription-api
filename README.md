# Laravel API Assignment

A RESTful API built with Laravel 11 implementing the Repository Pattern for a Subscription & Payment Management system.

---

## Tech Stack

- **Laravel 11**
- **PHP 8.2+**
- **MySQL / MariaDB**
- **Repository Pattern**
- **API Resources**
- **Form Request Validation**

---

## Setup Instructions

### 1. Clone the Repository

```bash
git clone <your-repo-url>
cd ApiLaravel
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed the Database

```bash
php artisan db:seed
```

This seeds:
- 4 Subscription Plans (Basic, Standard, Premium, Annual)
- 3 Users
- 4 Payment records

### 6. Start the Server

```bash
php artisan serve
```

API will be available at: `http://127.0.0.1:8000`

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── UserController.php
│   │   ├── SubscriptionController.php
│   │   ├── PaymentController.php
│   │   └── DashboardController.php
│   ├── Requests/
│   │   └── PurchaseSubscriptionRequest.php
│   └── Resources/
│       ├── UserResource.php
│       ├── UserDetailResource.php
│       ├── UserSubscriptionHistoryResource.php
│       ├── SubscriptionResource.php
│       └── PaymentResource.php
├── Models/
│   ├── User.php
│   ├── Subscription.php
│   └── Payment.php
├── Providers/
│   └── AppServiceProvider.php      ← Repository bindings
└── Repositories/
    ├── Interfaces/
    │   ├── UserRepositoryInterface.php
    │   ├── SubscriptionRepositoryInterface.php
    │   └── PaymentRepositoryInterface.php
    ├── UserRepository.php
    ├── SubscriptionRepository.php
    └── PaymentRepository.php
```

---

## API Documentation

Base URL: `http://127.0.0.1:8000/api`

---

### 1. Get All Users

**GET** `/api/users`

Returns a paginated list of all users.

**Response:**
```json
{
  "status": true,
  "message": "Users retrieved successfully.",
  "data": [...],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "per_page": 10,
    "total": 3
  }
}
```

---

### 2. Get User Details

**GET** `/api/users/{id}`

Returns user details with latest subscription and payment.

**Response:**
```json
{
  "status": true,
  "message": "User details retrieved successfully.",
  "data": {
    "id": 1,
    "name": "Rahul Sharma",
    "email": "rahul@example.com",
    "phone_number": "9876543210",
    "dob": "1995-05-15",
    "gender": "Male",
    "emp_type": null,
    "latest_subscription": { ... },
    "latest_payment": { ... }
  }
}
```

---

### 3. Get All Subscription Plans

**GET** `/api/subscriptions`

Returns all available subscription plans.

**Response:**
```json
{
  "status": true,
  "message": "Subscription plans retrieved successfully.",
  "data": [
    {
      "id": 1,
      "plan_name": "Basic",
      "plan_price": "199",
      "duration_days": "30",
      "description": "..."
    }
  ]
}
```

---

### 4. Get User Subscription History

**GET** `/api/users/{id}/subscriptions`

Returns all subscriptions purchased by the user.

**Response:**
```json
{
  "status": true,
  "message": "Subscription history retrieved successfully.",
  "data": [
    {
      "plan_name": "Basic",
      "plan_price": "199",
      "payment_amount": "199",
      "payment_date": "2026-01-10",
      "payment_status": "success"
    }
  ]
}
```

---

### 5. Purchase Subscription

**POST** `/api/subscriptions/purchase`

**Request Body:**
```json
{
  "user_id": 1,
  "subscription_id": 2,
  "amount": 499
}
```

**Validation Rules:**
- `user_id` — required, must exist in users table
- `subscription_id` — required, must exist in subscriptions table
- `amount` — required, numeric, >= 0

**Response (201):**
```json
{
  "status": true,
  "message": "Subscription purchased successfully.",
  "data": {
    "id": 5,
    "user_id": 1,
    "subscription_id": 2,
    "amount": "499",
    "payment_date": "2026-06-05",
    "payment_status": "success",
    "subscription": { ... }
  }
}
```

**Validation Error (422):**
```json
{
  "status": false,
  "message": "Validation failed.",
  "errors": {
    "user_id": ["User not found."]
  }
}
```

---

### 6. User Dashboard

**GET** `/api/dashboard/{user_id}`

Returns a summary dashboard for the user.

**Response:**
```json
{
  "status": true,
  "message": "Dashboard data retrieved successfully.",
  "data": {
    "user_details": { ... },
    "active_plan": {
      "id": 2,
      "plan_name": "Standard",
      "plan_price": "499",
      "duration_days": "90",
      "description": "..."
    },
    "total_subscriptions": 2,
    "total_payments": 698.0,
    "last_payment_date": "2026-04-10"
  }
}
```

---

## Error Responses

| Code | Meaning |
|------|---------|
| 404 | Resource not found |
| 422 | Validation failed |
| 500 | Server error |

---

## Repository Pattern

Repositories are bound to their interfaces in `AppServiceProvider`:

```php
$this->app->bind(UserRepositoryInterface::class, UserRepository::class);
$this->app->bind(SubscriptionRepositoryInterface::class, SubscriptionRepository::class);
$this->app->bind(PaymentRepositoryInterface::class, PaymentRepository::class);
```

Controllers depend on interfaces, not concrete classes — enabling easy swapping or testing.

---

## Database Relationships

| Relationship | Description |
|---|---|
| User hasMany Payments | One user can have many payments |
| Subscription hasMany Payments | One plan can be purchased many times |
| Payment belongsTo User | Each payment belongs to a user |
| Payment belongsTo Subscription | Each payment references a plan |
