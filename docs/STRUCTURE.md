# Architecture Guide

## Overview

Plugin Boilerplate follows a modular, layered architecture separating concerns between backend (PHP), frontend (React), and build tools.

## Backend Architecture (PHP)

### PSR-4 Autoloading

All PHP code is namespaced under `WpBoilerplate\` and organized in the `app/` folder. Composer autoloads classes automatically.

```
WpBoilerplate\
├── Core\ — Plugin bootstrap & constants
├── Http\ — REST routing & request handling
├── Api\ — REST controllers
├── Data\ — Repositories & logging
├── Admin\ — Admin interface setup
├── Frontend\ — Server-side rendering
└── Blocks\ — Gutenberg blocks
```

### Dependency Injection

Services are instantiated with dependencies passed to constructors:

```php
class ExamplesController extends ApiController {
  public function __construct( Request $request ) {
    parent::__construct( $request );
    $this->repository = new ExampleRepository();
  }
}
```

### Repository Pattern

Data access is abstracted in repositories:

```php
$repo = new ExampleRepository();
$examples = $repo->get_examples();
$example = $repo->save_example( $data );
```

### REST API

Routes are registered via `Router` class:

```php
register_rest_route( 'plugin-boilerplate/v1', '/examples', [
  'methods' => 'GET',
  'callback' => [ $controller, 'get_examples' ],
  'permission_callback' => [ $controller, 'read_permission_check' ]
] );
```

## Frontend Architecture (React)

### Directory Structure

```
src/
├── index.tsx — Entry point, React root
├── App.tsx — Router & main layout
├── pages/ — Full page components
├── components/ — Reusable UI components
├── hooks/ — Custom React hooks
├── store/ — Zustand state stores
├── context/ — React context providers
├── utils/ — Helper functions
├── layouts/ — Layout wrappers
└── styles/ — CSS files
```

### State Management (Zustand)

Global state is managed with Zustand stores:

```ts
const useExampleStore = create( ( set ) => ( {
  examples: [],
  setExamples: ( examples ) => set( { examples } ),
} ) );

// Usage in component
const { examples } = useExampleStore();
```

### Routing (React Router)

Client-side routing via HashRouter:

```tsx
<HashRouter>
  <Routes>
    <Route path="/" element={<DashboardPage />} />
    <Route path="/examples" element={<ExamplesPage />} />
  </Routes>
</HashRouter>
```

### API Communication

`apiClient` wrapper handles REST calls with error handling:

```ts
const data = await apiClient.get( '/examples' );
const newItem = await apiClient.post( '/examples', { title: 'Test' } );
```

## Data Flow

### 1. React Component → API Call

```tsx
// Component
const ExamplesPage = () => {
  const [ examples, setExamples ] = useState( [] );

  useEffect( () => {
    apiClient.get( '/examples' )
      .then( setExamples )
      .catch( handleError );
  }, [] );
};
```

### 2. API Request → PHP Controller

```
GET /wp-json/plugin-boilerplate/v1/examples
  ↓
Router::register_routes()
  ↓
ExamplesController::get_examples()
  ↓
ExampleRepository::get_examples()
  ↓
WP_Query( 'boilerplate_example' )
```

### 3. Repository → Database → JSON Response

```php
// ExampleRepository
public function get_examples() {
  $query = new WP_Query( [ 'post_type' => 'boilerplate_example' ] );
  return array_map( [ $this, 'format_example' ], $query->posts );
}

// Response
{
  "success": true,
  "data": [ ... ]
}
```

## Build Pipeline

### Webpack + wp-scripts

React TypeScript compilation:
```bash
npm run wpbuild
```

Outputs to `assets/js/index.js`

### Tailwind CSS

CSS compilation with scoping:
```bash
npm run tailwindbuild
```

Outputs to `assets/css/admin.css` with `#plugin-boilerplate-root` scope

### Combined Build

```bash
npm run build
```

Runs both in parallel via `npm-run-all`

## Extensibility

### Custom Capability Filter

```php
add_filter( 'plugin_boilerplate_admin_capability', function() {
  return 'custom_capability';
} );
```

### Activity Logging

```php
\WpBoilerplate\Data\ActivityLog::log( 'Custom action performed' );
```

### Adding New Blocks

1. Create `blocks/my-block/block.json`
2. Implement render callback
3. Register in `BlockManager`

## Key Design Decisions

- **PSR-4 Namespacing**: Clean, autoloadable PHP code
- **Separation of Concerns**: Data (Repository) ≠ API (Controller) ≠ Admin (UI)
- **HashRouter**: Client-side routing avoids full page reloads
- **Zustand**: Lightweight state management vs Redux complexity
- **Tailwind CSS**: Scoped to `#plugin-boilerplate-root` to prevent conflicts
- **Activity Logging**: Built-in auditing for compliance & debugging

---

See README.md for usage and customization guides.
