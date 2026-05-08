# Plugin Boilerplate

A professional WordPress plugin boilerplate with a modern architecture, including React admin UI, Gutenberg blocks, REST API, and a complete build pipeline.

## Features

- **React Admin Interface** - Modern UI with React Router and Zustand state management
- **REST API** - Full-featured REST endpoints for CRUD operations
- **Gutenberg Blocks** - Example block with ServerSideRender pattern
- **Custom Post Types** - Example post type with repository pattern
- **Build Pipeline** - Webpack, Tailwind CSS, and PHPCS configuration
- **TypeScript Support** - Type-safe React components
- **Activity Logging** - Built-in activity logs with automatic pruning
- **Internationalization** - Full i18n support (text domain: `plugin-boilerplate`)

## Requirements

- WordPress 6.8+
- PHP 7.4+
- Node.js 16+ (for development) and `pnpm`
- Composer (for PHP dependencies)

## Installation

1. Clone or download the plugin to `wp-content/plugins/plugin-boilerplate/`
2. Install dependencies:
   ```bash
   pnpm install
   composer install
   ```
3. Activate the plugin in WordPress admin
4. Visit **Plugin Boilerplate** in the admin menu

## Development

### Start Development Server

```bash
pnpm run start
```

This runs the webpack dev server and Tailwind CSS watch mode in parallel (via the `start` script).

### Build for Production

```bash
pnpm run build
```

Compiles the React bundle and Tailwind CSS to the `assets/` folder.

### PHP Code Standards

```bash
pnpm run lint:php
```

Runs PHPCodeSniffer with WordPress coding standards (calls `vendor/bin/phpcs`).

## Usage

### Examples API

List all examples:
```bash
GET /wp-json/plugin-boilerplate/v1/examples
```

Create example:
```bash
POST /wp-json/plugin-boilerplate/v1/examples
{
  "title": "My Example",
  "description": "Example description",
  "color": "#3858e9",
  "status": "active"
}
```

Update example:
```bash
PUT /wp-json/plugin-boilerplate/v1/examples/123
{
  "title": "Updated Title"
}
```

Delete example:
```bash
DELETE /wp-json/plugin-boilerplate/v1/examples/123
```

### Settings API

Get settings:
```bash
GET /wp-json/plugin-boilerplate/v1/settings
```

Update settings:
```bash
PUT /wp-json/plugin-boilerplate/v1/settings
{
  "enabled": true,
  "primary_color": "#3858e9"
}
```

### Shortcode

Display an example using shortcode:
```
[plugin-boilerplate-example id="123"]
```

With custom title:
```
[plugin-boilerplate-example id="123" title="Custom Title"]
```

### Gutenberg Block

The included "Example Block" is a minimal server-rendered scaffold. It demonstrates block registration and PHP rendering, but it does not yet include an editor-side example picker in the inspector.

## Project Structure

```
plugin-boilerplate/
├── app/                    # PHP backend (PSR-4 autoloaded)
│   ├── Admin/             # Admin interface & React bootstrap
│   ├── Api/               # REST API controllers
│   ├── Blocks/            # Gutenberg blocks
│   ├── Core/              # Plugin bootstrap & constants
│   ├── Data/              # Data access & logging
│   ├── Frontend/          # Frontend rendering (shortcodes, etc)
│   └── Http/              # REST routing & request handling
│
├── src/                    # React TypeScript frontend
│   ├── components/        # React components
│   ├── context/           # React context providers
│   ├── hooks/             # Custom React hooks
│   ├── layouts/           # Layout components
│   ├── pages/             # Page components
│   ├── store/             # Zustand state stores
│   ├── styles/            # CSS & Tailwind
│   └── utils/             # Utility functions
│
├── blocks/                 # Gutenberg block definitions
│   └── example/           # Example block
│
├── assets/                 # Compiled output
│   ├── css/               # Compiled CSS
│   └── js/                # Compiled React bundles
│
├── scripts/               # Build & deployment scripts
├── docs/                  # Documentation
├── languages/             # Translation files
│
├── plugin-boilerplate.php # Main plugin file
├── uninstall.php          # Uninstall cleanup
├── composer.json          # PHP dependencies
├── package.json           # Node dependencies
├── tsconfig.json          # TypeScript config
├── tailwind.config.js     # Tailwind CSS config
├── webpack.config.js      # Webpack config
└── phpcs.xml.dist         # PHP code standards
```

## Customization

### Renaming the Plugin

To rename this boilerplate for a new plugin:

1. Update `plugin-boilerplate.php`:
   - Plugin name, description, author
   - Namespace and constants

2. Update config files:
   - `package.json` - name, main entry
   - `composer.json` - name, namespace
   - `tailwind.config.js` - scope selector

3. Search & replace across the codebase:
   - `plugin-boilerplate` → your-plugin
   - `WpBoilerplate` → YourPlugin
   - `boilerplate_example` → your_example

4. Rename directories as needed:
   - `app/` PSR-4 namespace folder
   - `blocks/example/` block names

### Adding New API Endpoints

1. Create a new controller in `app/Api/`:
   ```php
   namespace WpBoilerplate\Api;
   use WpBoilerplate\Http\ApiController;

   class MyController extends ApiController {
     public function get_items() { ... }
   }
   ```

2. Register routes in `app/Http/Router.php`:
   ```php
   $my = new MyController( $request );
   register_rest_route( $this->namespace, '/items', [
     [ 'methods' => 'GET', 'callback' => [ $my, 'get_items' ] ]
   ] );
   ```

### Adding New React Pages

1. Create page component in `src/pages/`:
   ```tsx
   import React from 'react';
   const MyPage: React.FC = () => {
     return <div>My Page</div>;
   };
   export default MyPage;
   ```

2. Add route in `src/App.tsx`:
   ```tsx
   <Route path="/my-page" element={<MyPage />} />
   ```

3. Add navigation link in `src/utils/routes.ts`:
   ```ts
   { path: '/my-page', label: 'My Page', icon: 'icon-name' }
   ```

## Debugging

### Enable Development Mode

Create `.env` file:
```
PLUGIN_BOILERPLATE_DEV_MODE=true
```

This disables asset caching and enables debug logging.

### Check Activity Logs

Logs are stored in WordPress options. View via:
```php
$logs = get_option( 'plugin_boilerplate_activity_logs', [] );
```

Or use the REST API:
```bash
GET /wp-json/plugin-boilerplate/v1/system
```

## Deployment

1. Build for production:
   ```bash
   pnpm run build
   ```

2. Run code standards check:
   ```bash
   pnpm run lint:php
   ```

3. Package the plugin:
   ```bash
   bash scripts/deploy-dist.sh
   ```

4. Upload to WordPress plugin repository or self-hosted server

## License

GPL-2.0+

## Support

For issues, feature requests, or contributions, please refer to the documentation or contact your team.

---

**Ready to customize?** Start by renaming the plugin, updating the CPT/API endpoints, and building your feature!
