# BeautyTouch Backend Requirements

## Architecture

- Laravel 12 API-first backend
- MySQL 8 database
- Sanctum authentication
- Service Layer architecture
- Repository Pattern

---

## USERS

### Admin Roles
- Super Admin
- Admin
- Manager
- Inventory Manager
- Support Agent

### Customer
- Mobile OTP login user

---

## AUTH SYSTEM

### Admin
- Email + Password login

### Customer
- Mobile number login
- OTP verification
- Sanctum token authentication

---

## CORE MODULES

### Categories
- CRUD operations
- Status active/inactive
- Slug support

### Brands
- CRUD operations
- Logo support
- Status management

### Products
- Belongs to Category
- Belongs to Brand
- SKU unique
- Price + Offer price
- Stock management
- Featured product support
- Homepage visibility
- Image gallery

### Cart
- Add/update/remove items
- Quantity control

### Orders
- Checkout system
- Order items snapshot
- Status tracking:
  pending → confirmed → processing → shipped → delivered → cancelled

### Inventory
- Stock decreases after confirmation
- Prevent negative stock
- Auto out-of-stock flag

### Customers
- OTP authentication
- Order history

### Settings
- Site configuration
- WhatsApp number
- Social links

---

## SEARCH

- Product name
- SKU
- Category filter
- Brand filter

Future:
- Laravel Scout + Meilisearch

---

## API STANDARD

All responses:

{
  "success": true,
  "message": "",
  "data": {}
}