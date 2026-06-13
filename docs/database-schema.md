# BeautyTouch Database Schema

---

## USERS (Admin)
- id
- name
- email
- password
- email_verified_at
- created_at
- updated_at

---

## ROLES
- id
- name
- guard_name
- created_at
- updated_at

---

## PERMISSIONS
- id
- name
- guard_name
- created_at
- updated_at

---

## MODEL HAS ROLES
- model_id
- role_id
- model_type

---

## CATEGORIES
- id
- name
- slug
- description
- image
- status
- sort_order
- created_at
- updated_at

INDEX:
- slug
- status

---

## BRANDS
- id
- name
- slug
- logo
- description
- status
- created_at
- updated_at

INDEX:
- slug
- status

---

## PRODUCTS
- id
- category_id
- brand_id
- name
- slug
- sku
- short_description
- description
- regular_price
- sale_price
- stock_quantity
- thumbnail
- is_featured
- show_on_homepage
- status
- created_at
- updated_at

INDEX:
- slug
- sku
- category_id
- brand_id
- status
- is_featured

---

## PRODUCT_IMAGES
- id
- product_id
- image
- sort_order
- created_at
- updated_at

---

## CUSTOMERS
- id
- name
- phone
- email
- status
- created_at
- updated_at

INDEX:
- phone

---

## OTP_VERIFICATIONS
- id
- phone
- otp
- expires_at
- verified_at
- created_at

INDEX:
- phone

---

## CARTS
- id
- customer_id
- created_at
- updated_at

---

## CART_ITEMS
- id
- cart_id
- product_id
- quantity
- price_snapshot
- created_at
- updated_at

---

## ORDERS
- id
- customer_id
- order_number
- subtotal
- delivery_charge
- discount
- total
- status
- phone
- address
- notes
- created_at
- updated_at

---

## ORDER_ITEMS
- id
- order_id
- product_id
- price_snapshot
- quantity
- subtotal
- created_at
- updated_at

---

## BANNERS
- id
- title
- image
- link
- sort_order
- status
- created_at
- updated_at

---

## SETTINGS
- id
- key
- value
- created_at
- updated_at