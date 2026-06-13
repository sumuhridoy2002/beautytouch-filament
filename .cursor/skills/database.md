Database Rules

- Foreign keys are required for relational integrity
- Index all searchable and filterable columns
- Use soft deletes where appropriate
- Always include created_at and updated_at timestamps
- Use unsignedBigInteger for all primary/foreign keys
- Enforce unique constraints where needed (e.g., SKU, slug, phone)
- Avoid nullable foreign keys unless business-critical