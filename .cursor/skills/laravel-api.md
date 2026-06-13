Build REST APIs.

Requirements:

- Form Requests for validation
- API Resources for responses
- Service Layer for business logic
- Repository Pattern for database access

API Response format:

{
  "success": true,
  "message": "",
  "data": {}
}

Rules:

- Controllers must remain thin
- No business logic in controllers
- Use dependency injection
- Use eager loading to avoid N+1 queries
- Use pagination for all list endpoints