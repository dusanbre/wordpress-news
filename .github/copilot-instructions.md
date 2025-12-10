# WordPress News - AI Agent Instructions

## Project Overview
Laravel 12 + Livewire 4 application powered by **SheafUI** component platform. This is a starter kit with zero external UI dependencies - all components are owned and customizable.

## Architecture: Single-File Livewire Components

**Critical Pattern**: Pages use Livewire's single-file component architecture with `.php` + `.blade.php` pairs:
- `resources/views/pages/⚡home/home.php` - Component logic (class extends Component)
- `resources/views/pages/⚡home/home.blade.php` - Template markup
- Routes declared as `Route::livewire('/', 'pages::home')->name('home')`
- Layouts specified via attributes: `#[Layout('layouts::guest')]` or `#[Layout('layouts::auth')]`

**Important**: The `⚡` emoji prefix in directory names (e.g., `⚡home`, `⚡dashboard`) is a SheafUI convention for Livewire pages.

## Component System: SheafUI

All UI components are in `resources/views/components/ui/` and prefixed with `x-ui.`:
```blade
<x-ui.button variant="primary" size="md">Submit</x-ui.button>
<x-ui.field>
    <x-ui.label>Email</x-ui.label>
    <x-ui.input wire:model="form.email" />
    <x-ui.error name="form.email" />
</x-ui.field>
```

**Key Components**: button, input, field, label, error, fieldset, dropdown, avatar, card, icon, link, separator, toast, theme-switcher, text, heading

**Component Installation**: Use `sheaf` CLI (in `vendor/bin/sheaf`) or track in `sheaf.json`

## Forms & Validation

Forms use dedicated Form classes in `app/Livewire/Forms/`:
```php
// app/Livewire/Forms/Auth/LoginForm.php
class LoginForm extends Form {
    #[Validate('required|string|email')]
    public string $email = '';
    
    public function authenticate(): void { ... }
}

// In page component
public LoginForm $form;
```

**Validation Errors**: Reference with dot notation: `form.email`, `form.password`

## Toast Notifications

Use `App\Support\Toast` facade for consistent notifications:
```php
Toast::success('Operation completed!');
Toast::error('Something went wrong');
Toast::warning('Be careful');
Toast::info('Did you know?');
```

## Authentication System

Complete auth flow implemented:
- Login/Register: `resources/views/pages/auth/⚡login`, `⚡register`
- Password flows: `⚡forgot-password`, `⚡reset-password`, `⚡confirm-password`
- Email verification: `⚡verify-email` with signed route verification
- Logout: `app/Actions/Auth/Logout.php` (invokable action class)

Use `HasToast` concern in `app/Livewire/Concerns/` for Livewire components needing toast notifications.

## Development Workflow

**Start Development** (recommended):
```bash
composer dev
```
This runs concurrently: Laravel server, queue worker, log viewer (Pail), and Vite

**Individual Commands**:
```bash
php artisan serve          # Start server
php artisan queue:listen   # Process queue
php artisan pail          # Real-time logs
npm run dev               # Vite asset bundling
```

**Testing**: Uses Pest 4
```bash
composer test  # or: php artisan test
```

**Database**: Uses MySQL via Docker Compose (see `compose.yaml`)
```bash
./vendor/bin/sail up -d    # Start containers
./vendor/bin/sail artisan migrate
```

## Styling & Theming

- **Tailwind 4** via `@tailwindcss/vite` plugin
- Dark mode: Custom variant `@custom-variant dark (&:where(.dark, .dark *))` in `resources/css/app.css`
- Theme switching: `resources/js/globals/theme.js` imported by Sheaf
- CSS theme vars: `resources/css/theme.css` (Sheaf-managed)

## Directory Structure Patterns

- `app/Actions/` - Invokable action classes (e.g., `Logout`)
- `app/Livewire/Forms/` - Livewire Form objects
- `app/Livewire/Concerns/` - Reusable traits (e.g., `HasToast`)
- `resources/views/pages/` - Livewire page components (⚡-prefixed)
- `resources/views/components/ui/` - SheafUI components
- `resources/views/layouts/` - Layout files (guest, auth, base)

## Key Conventions

1. **Namespace Prefixes in Views**: 
   - `pages::home` → `resources/views/pages/⚡home/home.blade.php`
   - `layouts::guest` → `resources/views/layouts/guest.blade.php`

2. **Component Icons**: Use Heroicons via `wireui/heroicons` package
   - Pass icons to buttons: `<x-ui.button icon="user" />`

3. **Navigation**: Use `$this->redirectIntended()` or `redirect()->route()` with toast notifications

4. **Assets**: Vite compiles `resources/css/app.css` and `resources/js/app.js`

## Configuration

- Laravel config files in `config/`
- Environment: `.env` (auto-created via Composer scripts)
- Database: MySQL 8.4 (see `compose.yaml`)
- Mail testing: Mailpit at `localhost:8025`

## When Creating New Features

1. **New Page**: Create `⚡name/` directory with `.php` + `.blade.php` files
2. **Forms**: Create Form class in `app/Livewire/Forms/`, add validation attributes
3. **UI Components**: Use existing SheafUI components; install new ones via `vendor/bin/sheaf add [component]`
4. **Actions**: Create invokable classes in `app/Actions/` for complex operations
5. **Routes**: Use `Route::livewire()` for pages, standard routing for actions

## References

- SheafUI Docs: https://sheafui.dev/docs
- Component list: See `sheaf.json` for installed components
- Laravel 12 docs: https://laravel.com/docs/12.x
- Livewire 4 docs: https://livewire.laravel.com/docs
