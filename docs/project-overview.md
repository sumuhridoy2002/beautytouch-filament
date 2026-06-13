Project Name: BeautyTouch

Type:
Beauty & Cosmetics Ecommerce Platform

Backend:
Laravel 12 (API-first)

Frontend:
Next.js (separate application)

Authentication:
- Admin: Email + Password
- Customer: Mobile OTP (Sanctum)

Core Modules:

- Categories
- Brands
- Products
- Product Images
- Banners
- Customers
- Cart
- Orders
- Inventory
- Settings

Key Rules:

- Products belong to Category and Brand
- Orders store snapshot of product data
- Stock is controlled strictly at order confirmation
- No negative stock allowed