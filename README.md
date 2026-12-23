# jathosystems/ui

Shared Blade and Livewire UI kit: an admin shell with a sidebar, form controls, tables, modals, toasts and media components.

## Installation

You need a Laravel 12 or 13 app with **Livewire 4** and **Tailwind CSS 4** (a fresh `laravel new` app with Livewire has both).

### 1. Install the package

The package lives on GitHub, so tell Composer where to find it, then require it:

```bash
composer config repositories.jathosystems-ui vcs https://github.com/JathoSystems/ui
```

```bash
composer require jathosystems/ui
```

Laravel discovers the service provider by itself. Livewire and the Lucide icon set come along as dependencies.

### 2. Load the styles

Open `resources/css/app.css` and add two lines below the Tailwind import:

```css
@import 'tailwindcss';

@import '../../vendor/jathosystems/ui/resources/css/ui.css';
@source '../../vendor/jathosystems/ui/resources/views';
```

The first line brings in the kit's own styles. The second tells Tailwind to read the kit's views, so the classes they use end up in your stylesheet. Without it the components render unstyled.

### 3. Build

```bash
npm run build
```

Use `npm run dev` while developing.

### 4. Make sure Livewire's scripts are on the page

The interactive components (modals, dropdowns, tabs, toasts) run on Alpine.js, which ships inside Livewire. Any page with a Livewire component has it already. On a page without one, add the directives to your layout:

```blade
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    {{ $slot }}
    @livewireScripts
</body>
```

Do not load Alpine a second time yourself.

### 5. Use a component

Every component is a Blade tag that starts with `x-ui::`.

```blade
<x-ui::card title="Hello">
    <x-ui::input label="Name" name="name" />
    <x-ui::button color="primary">Save</x-ui::button>
</x-ui::card>
```

For a full admin page, wrap your content in the app shell:

```blade
<x-ui::app>
    <x-slot:sidebar>
        <x-ui::sidebar :home="route('dashboard')">
            <x-ui::nav-group heading="General">
                <x-ui::nav-item icon="house" route="dashboard">Dashboard</x-ui::nav-item>
            </x-ui::nav-group>
        </x-ui::sidebar>
    </x-slot:sidebar>

    <x-ui::heading title="Dashboard" />
    <x-ui::content>
        Your page.
    </x-ui::content>
</x-ui::app>
```

Icons are [Lucide](https://lucide.dev/icons) names, such as `house` or `settings`.

## Good to know

- **Dark mode** follows Tailwind's `dark:` variant. By default that is the visitor's system setting.
- **Translations** ship in English and Dutch and follow your app's locale.
- **Forms skip the browser's own validation:** `<x-ui::form>` shows your server-side errors under the fields instead of the browser's pop-ups, so validate everything in your component. Add `native` to a form to get the browser checks back.
- **Changing a component:** publish the views with `php artisan vendor:publish --tag=ui-views`, or the texts with `--tag=ui-lang`, and edit the copies in your app.
- **Usage examples** sit in a comment at the top of most component files in `resources/views/components`.
