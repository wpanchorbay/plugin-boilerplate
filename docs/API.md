# REST API Reference

## Base URL

```
/wp-json/plugin-boilerplate/v1
```

## Authentication

All requests require WordPress nonce authentication. Include the `X-WP-Nonce` header:

```bash
curl -H "X-WP-Nonce: $(wp eval 'echo wp_create_nonce("wp_rest");')" \
  https://example.com/wp-json/plugin-boilerplate/v1/examples
```

## Response Format

All responses follow this format:

```json
{
  "success": true,
  "data": {
    ...
  }
}
```

Or on error:

```json
{
  "success": false,
  "message": "Error description",
  "data": null
}
```

## Endpoints

### Examples (Items)

#### List Examples

```
GET /examples
```

**Query Parameters:**
- `post_type` (default: `boilerplate_example`)
- `posts_per_page` (default: `-1`)
- `orderby` (default: `date`)
- `order` (default: `DESC`)

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Example 1",
      "description": "Description text",
      "color": "#3858e9",
      "status": "active",
      "created": "2024-01-01T12:00:00Z",
      "modified": "2024-01-02T12:00:00Z"
    }
  ]
}
```

#### Get Single Example

```
GET /examples/:id
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Example 1",
    "description": "Description text",
    "color": "#3858e9",
    "status": "active",
    "created": "2024-01-01T12:00:00Z",
    "modified": "2024-01-02T12:00:00Z"
  }
}
```

#### Create Example

```
POST /examples
```

**Request Body:**
```json
{
  "title": "New Example",
  "description": "Optional description",
  "color": "#3858e9",
  "status": "active"
}
```

**Response:**
```
Status: 201 Created
```

#### Update Example

```
PUT /examples/:id
```

**Request Body:**
```json
{
  "title": "Updated Title",
  "description": "Updated description",
  "color": "#3858e9",
  "status": "active"
}
```

#### Delete Example

```
DELETE /examples/:id
```

**Response:**
```json
{
  "success": true,
  "data": {
    "deleted": true
  }
}
```

### Settings

#### Get Settings

```
GET /settings
```

**Response:**
```json
{
  "success": true,
  "data": {
    "enabled": true,
    "primary_color": "#3858e9",
    "show_table": true,
    "items_per_page": 10,
    "auto_sync": false
  }
}
```

#### Update Settings

```
PUT /settings
```

**Request Body:**
```json
{
  "enabled": true,
  "primary_color": "#3858e9"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "enabled": true,
    "primary_color": "#3858e9",
    "show_table": true,
    "items_per_page": 10,
    "auto_sync": false
  }
}
```

### System

#### Get System Info

```
GET /system
```

**Response:**
```json
{
  "success": true,
  "data": {
    "plugin": {
      "name": "Plugin Boilerplate",
      "version": "1.0.0",
      "slug": "plugin-boilerplate",
      "dev_mode": false
    },
    "wordpress": {
      "version": "6.8",
      "site_url": "https://example.com",
      "admin_url": "https://example.com/wp-admin"
    },
    "php": {
      "version": "8.1.0",
      "memory_limit": "256M"
    },
    "database": {
      "examples_count": 5
    }
  }
}
```

## Error Responses

### 400 Bad Request

```json
{
  "success": false,
  "message": "Title is required"
}
```

### 403 Forbidden

```json
{
  "success": false,
  "message": "Insufficient permissions"
}
```

### 404 Not Found

```json
{
  "success": false,
  "message": "Example not found"
}
```

### 500 Internal Server Error

```json
{
  "success": false,
  "message": "Failed to create example"
}
```

## cURL Examples

### List Examples

```bash
curl "https://example.com/wp-json/plugin-boilerplate/v1/examples"
```

### Create Example

```bash
curl -X POST "https://example.com/wp-json/plugin-boilerplate/v1/examples" \
  -H "Content-Type: application/json" \
  -H "X-WP-Nonce: your_nonce" \
  -d '{
    "title": "New Example",
    "description": "Example description",
    "color": "#3858e9",
    "status": "active"
  }'
```

### Update Example

```bash
curl -X PUT "https://example.com/wp-json/plugin-boilerplate/v1/examples/1" \
  -H "Content-Type: application/json" \
  -H "X-WP-Nonce: your_nonce" \
  -d '{
    "title": "Updated Title"
  }'
```

### Delete Example

```bash
curl -X DELETE "https://example.com/wp-json/plugin-boilerplate/v1/examples/1" \
  -H "X-WP-Nonce: your_nonce"
```

## JavaScript Examples

### Using Fetch

```javascript
// Get examples
const examples = await fetch(
  '/wp-json/plugin-boilerplate/v1/examples'
).then(r => r.json());

// Create example
await fetch(
  '/wp-json/plugin-boilerplate/v1/examples',
  {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-WP-Nonce': window.pluginBoilerplate.nonce
    },
    body: JSON.stringify({
      title: 'New Example',
      description: 'Test',
      color: '#3858e9',
      status: 'active'
    })
  }
);
```

### Using React Hook

```tsx
const { apiClient } = await import( '@/utils/api' );

const examples = await apiClient.get( '/examples' );
const newExample = await apiClient.post( '/examples', formData );
const updated = await apiClient.put( '/examples/1', formData );
await apiClient.delete( '/examples/1' );
```

## Rate Limiting

No rate limiting is implemented by default. Consider adding it for production:

```php
// In ApiController
if ( ! wp_verify_nonce( $request->get_header( 'X-WP-Nonce' ), 'wp_rest' ) ) {
  return $this->error( 'Invalid nonce', 403 );
}
```

## Permissions

- **Read** (`edit_posts`): View examples and settings
- **Write** (`manage_options`): Create, update, delete (customizable via filter)

---

For integration help, check DEVELOPMENT.md or contact your team.
