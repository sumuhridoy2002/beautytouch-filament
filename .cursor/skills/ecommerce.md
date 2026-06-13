Ecommerce Rules

- Products belong to Category
- Products belong to Brand

- Orders contain OrderItems

- Stock decreases only after order confirmation

- If stock <= 0:
    mark product as out_of_stock

- Never allow negative stock under any condition

- Always store price snapshot in CartItems and OrderItems

- Product price changes must not affect existing orders