# Customization Guide

Use this guide to adapt Plugin Boilerplate for your specific use case.

## Step 1: Rename the Plugin

### Update Main Plugin File

Edit `plugin-boilerplate.php`:

```php
<?php
/**
 * Plugin Name: My New Plugin
 * Description: My custom plugin based on boilerplate
 * ...
 * Text Domain: my-plugin
 */

// Update constants
define( 'MY_PLUGIN_VERSION', '1.0.0' );
define( 'MY_PLUGIN_TEXT_DOMAIN', 'my-plugin' );
// ...
```

### Update composer.json

```json
{
  "name": "your-org/my-plugin",
  "description": "My custom plugin",
  "autoload": {
    "psr-4": {
      "MyPlugin\\": "app/"
    }
  }
}
```

### Update package.json

```json
{
  "name": "my-plugin",
  "main": "src/index.tsx"
}
```

### Update Tailwind Config

```js
module.exports = {
  important: '#my-plugin-root',
  // ...
};
```

### Find & Replace

Search entire codebase and replace:
- `plugin-boilerplate` → `my-plugin`
- `WpBoilerplate` → `MyPlugin`
- `boilerplate_example` → `my_item`
- `pluginBoilerplate` → `myPlugin`

## Step 2: Customize the CPT

### Define Your Custom Post Type

Edit `app/Core/Plugin.php`:

```php
public static function register_post_type() {
  register_post_type(
    'my_item',
    [
      'label' => __( 'My Items', 'my-plugin' ),
      'description' => __( 'Custom items for my plugin', 'my-plugin' ),
      'supports' => [ 'title', 'editor', 'custom-fields' ],
      'rewrite' => [ 'slug' => 'my-plugin/item' ],
      // ... other args
    ]
  );
}
```

### Update Repository

Edit `app/Data/ExampleRepository.php` → rename to `app/Data/ItemRepository.php`:

```php
namespace MyPlugin\Data;

class ItemRepository {
  public function get_items() {
    return new WP_Query( [
      'post_type' => 'my_item',
      // ...
    ] );
  }

  // Customize format_item() for your data structure
  private function format_item( $post ) {
    return [
      'id' => $post->ID,
      'title' => $post->post_title,
      'custom_field' => get_post_meta( $post->ID, 'my_field', true ),
      // ...
    ];
  }
}
```

### Update React Models

Edit `src/store/exampleStore.ts`:

```ts
export interface Item {
  id: number;
  title: string;
  custom_field: string;
  // ... your fields
}
```

## Step 3: Add New API Endpoints

### Create New Controller

Create `app/Api/ItemsController.php`:

```php
namespace MyPlugin\Api;

use MyPlugin\Http\ApiController;
use MyPlugin\Data\ItemRepository;

class ItemsController extends ApiController {
  private $repository;

  public function __construct( $request ) {
    parent::__construct( $request );
    $this->repository = new ItemRepository();
  }

  public function get_items( $rest_request ) {
    $items = $this->repository->get_items();
    return $this->success( $items );
  }
  
  // ... other methods
}
```

### Register Routes

Edit `app/Http/Router.php`:

```php
public function register_routes() {
  $request = new Request();
  $items = new ItemsController( $request );

  register_rest_route(
    $this->namespace,
    '/items',
    [
      [
        'methods' => 'GET',
        'callback' => [ $items, 'get_items' ],
        'permission_callback' => [ $items, 'read_permission_check' ],
      ],
    ]
  );
}
```

## Step 4: Create Custom React Pages

### Add Page Component

Create `src/pages/ItemsPage.tsx`:

```tsx
import React, { useEffect } from 'react';
import { apiClient } from '@/utils/api';

const ItemsPage: React.FC = () => {
  const [ items, setItems ] = React.useState( [] );
  const [ loading, setLoading ] = React.useState( true );

  useEffect( () => {
    apiClient.get( '/items' )
      .then( setItems )
      .catch( console.error )
      .finally( () => setLoading( false ) );
  }, [] );

  if ( loading ) return <div>Loading...</div>;

  return (
    <div className="plugin-boilerplate-page">
      <h2>Items</h2>
      {/* Render items */}
    </div>
  );
};

export default ItemsPage;
```

### Add Route

Edit `src/App.tsx`:

```tsx
import ItemsPage from './pages/ItemsPage';

<Routes>
  <Route path="/items" element={<ItemsPage />} />
</Routes>
```

### Add Navigation

Edit `src/utils/routes.ts`:

```ts
export const routes = [
  { path: '/items', label: 'Items', icon: 'list' },
  // ...
];
```

## Step 5: Customize Admin Menu

Edit `app/Admin/Admin.php`:

```php
public function register_menu() {
  add_menu_page(
    __( 'My Plugin', 'my-plugin' ),
    __( 'My Plugin', 'my-plugin' ),
    $capability,
    Constants::get_menu_slug(),
    [ $this, 'render_admin_page' ],
    'dashicons-myicon',  // Change icon
    30  // Position
  );

  // Customize submenus
  add_submenu_page( /* ... */ );
}
```

## Step 6: Add Custom Settings

### Update SettingsController

Edit `app/Api/SettingsController.php`:

```php
private function get_default_settings() {
  return [
    'enabled' => true,
    'custom_option' => 'default_value',
    // ... your settings
  ];
}
```

### Create Settings UI

Edit `src/pages/SettingsPage.tsx`:

```tsx
// Add form fields for your custom settings
<div className="plugin-boilerplate-form-group">
  <label>Custom Option</label>
  <input
    type="text"
    value={settings.custom_option}
    onChange={(e) => handleChange('custom_option', e.target.value)}
  />
</div>
```

## Step 7: Configure Gutenberg Block

Edit `blocks/my-block/block.json`:

```json
{
  "name": "my-plugin/my-block",
  "title": "My Custom Block",
  "description": "Display custom content",
  "attributes": {
    "itemId": { "type": "number", "default": 0 },
    "title": { "type": "string", "default": "" }
  }
}
```

Update render callback in `app/Blocks/MyBlock.php`

## Best Practices

1. **Keep it DRY** — Don't repeat API calls; use stores and hooks
2. **Type Everything** — Use TypeScript interfaces for data models
3. **Error Handling** — Always catch API errors and show user feedback
4. **Permissions** — Check capabilities in both PHP and React
5. **Logging** — Use ActivityLog for audit trails
6. **Testing** — Add PHPUnit and Jest tests for critical features

## Common Patterns

### Fetching Data with Loading State

```tsx
const [ data, setData ] = React.useState( null );
const [ loading, setLoading ] = React.useState( true );
const [ error, setError ] = React.useState( null );

React.useEffect( () => {
  apiClient.get( '/endpoint' )
    .then( setData )
    .catch( setError )
    .finally( () => setLoading( false ) );
}, [] );
```

### Form Submission

```tsx
const handleSubmit = async ( formData ) => {
  try {
    await apiClient.post( '/endpoint', formData );
    showSuccess( 'Saved!' );
  } catch ( err ) {
    showError( err.message );
  }
};
```

### Permission Checks (PHP)

```php
if ( ! current_user_can( 'manage_options' ) ) {
  return $this->error( 'Insufficient permissions', 403 );
}
```

---

Need more customization? Check the Architecture Guide (STRUCTURE.md) for deeper insights.
