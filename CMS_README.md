# Laravel Vue Starter Kit with Filament CMS

This Laravel + Inertia + Vue.js starter kit now includes a powerful CMS system built with Filament PHP that allows you to dynamically manage content, images, and styling options.

## 🚀 Features

### CMS Capabilities
- **Dynamic Content Management**: Edit page content (titles, descriptions, buttons) without touching code
- **Site Settings**: Manage global site configuration (colors, fonts, social links)
- **Media Management**: Upload and organize images, documents, and other assets
- **Styling Options**: Customize colors, fonts, and layout options
- **Real-time Updates**: Changes reflect immediately on the frontend

### Admin Panel Features
- **Filament Admin**: Modern, beautiful admin interface
- **Content Organization**: Organized by pages and sections
- **Media Library**: Full media management with categories
- **User-friendly Forms**: Dynamic form fields based on content types

## 🛠️ Installation & Setup

### 1. Basic Setup
```bash
# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
touch database/database.sqlite
php artisan migrate

# Seed CMS data
php artisan db:seed --class=CmsSeeder

# Create storage link
php artisan storage:link
```

### 2. Create Admin User
```bash
php artisan tinker
```
```php
App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('password')
]);
```

### 3. Start Development
```bash
npm run dev
php artisan serve
```

## 📊 Admin Panel Access

1. Visit `/admin` in your browser
2. Login with your admin credentials
3. Access the CMS sections from the navigation

### Admin Panel Sections

#### 🏠 Site Settings
- **General**: Site name, description, contact info
- **Styling**: Colors, fonts, layout options
- **Social**: Social media links
- **SEO**: Meta tags and SEO settings

#### 📄 Page Content
- **Welcome Page**: Hero section, features, CTA
- **About Page**: Company information
- **Contact Page**: Contact details and forms
- **Custom Pages**: Add your own pages

#### 🖼️ Media Assets
- **Images**: Upload and manage images
- **Documents**: PDF, Word documents
- **Categories**: Organize by type
- **Metadata**: Alt text, descriptions

## 🎨 Content Management

### Page Structure
Content is organized in a hierarchical structure:
```
Page (welcome, about, contact)
├── Section (hero, features, cta)
    └── Content (title, subtitle, description, image, button_text, button_url)
```

### Content Types
- **Text**: Short text fields
- **Textarea**: Longer text content
- **Rich Text**: HTML formatted content
- **Image**: File uploads
- **Color**: Color picker
- **URL**: Link fields

### Example: Editing Welcome Page Hero Section
1. Go to **Page Content** in admin
2. Filter by **Page: welcome**
3. Edit content items:
   - `welcome > hero > title`
   - `welcome > hero > subtitle`
   - `welcome > hero > description`
   - `welcome > hero > button_text`
   - `welcome > hero > button_url`

## 🎨 Styling System

### Dynamic CSS Variables
The CMS automatically generates CSS variables:
```css
:root {
  --color-primary: #1E3A8A;
  --color-secondary: #f59e0b;
  --color-text: #1f2937;
  --font-family: Inter, sans-serif;
  --font-size-base: 16px;
}
```

### Using Dynamic Styles in Components
```vue
<template>
  <div :style="{ backgroundColor: primaryColor }">
    <h1 :style="{ color: primaryColor }">{{ title }}</h1>
  </div>
</template>

<script setup>
const props = defineProps(['cms', 'global'])
const primaryColor = computed(() => props.global.primary_color || '#1E3A8A')
</script>
```

## 🔧 Development Guide

### Adding New Content Areas

#### 1. Database (Optional - for new page types)
```php
// Add new content via seeder or admin
PageContent::create([
    'page_key' => 'services',
    'section_key' => 'hero',
    'content_key' => 'title',
    'content_value' => 'Our Services',
    'content_type' => 'text',
    'label' => 'Services Page Title',
]);
```

#### 2. Controller
```php
public function services(): Response
{
    $cmsData = $this->cmsService->getPageContent('services');
    $globalData = $this->cmsService->getGlobalData();

    return Inertia::render('Services', [
        'cms' => $cmsData,
        'global' => $globalData,
        'dynamicStyles' => $this->cmsService->createDynamicStyles(),
    ]);
}
```

#### 3. Vue Component
```vue
<script setup>
const props = defineProps(['cms', 'global'])
const title = computed(() => props.cms.hero?.title || 'Default Title')
</script>

<template>
  <h1>{{ title }}</h1>
</template>
```

### Adding New Site Settings

#### 1. Through Admin Panel
1. Go to **Site Settings**
2. Click **Create**
3. Fill in:
   - **Key**: `footer_text`
   - **Label**: `Footer Text`
   - **Type**: `textarea`
   - **Group**: `general`
   - **Value**: Your footer content

#### 2. Through Seeder
```php
SiteSetting::create([
    'key' => 'footer_text',
    'value' => 'Copyright 2024 Company Name',
    'type' => 'textarea',
    'group' => 'general',
    'label' => 'Footer Text',
    'description' => 'Text displayed in the footer',
    'sort_order' => 10,
]);
```

### Adding New Media Categories
```php
// In MediaAssetResource.php
Forms\Components\Select::make('category')
    ->options([
        'images' => 'Images',
        'documents' => 'Documents',
        'videos' => 'Videos',
        'logos' => 'Logos',        // New category
        'testimonials' => 'Testimonials', // New category
        'other' => 'Other',
    ])
```

## 🚀 Production Considerations

### Caching
The CMS uses Laravel's cache system. In production:
```bash
# Configure Redis or Memcached
# Clear cache when needed
php artisan cache:clear
```

### File Storage
For production, consider using cloud storage:
```php
// config/filesystems.php
'default' => env('FILESYSTEM_DISK', 's3'),
```

### Performance
- Enable cache in production
- Use CDN for media files
- Optimize images before upload
- Enable Laravel Octane for better performance

## 🎯 Content Strategy Tips

### SEO-Friendly Content
- Use descriptive titles and meta descriptions
- Include alt text for all images
- Structure content with proper headings
- Keep URLs clean and descriptive

### User Experience
- Write clear, concise copy
- Use consistent styling
- Optimize images for web
- Test on mobile devices

### Content Organization
- Use consistent naming conventions
- Organize content by sections
- Keep content up to date
- Use categories for media assets

## 🆘 Troubleshooting

### Common Issues

**Admin panel not accessible**
- Check if admin user exists
- Verify `/admin` route is working
- Clear cache: `php artisan cache:clear`

**Content not updating**
- Clear cache: `php artisan cache:clear`
- Check if content is marked as active
- Verify middleware is registered

**Images not displaying**
- Run: `php artisan storage:link`
- Check file permissions
- Verify upload directory exists

**Styling not applying**
- Check dynamic CSS route: `/css/dynamic.css`
- Verify middleware is working
- Clear browser cache

### Debug Mode
Enable debug mode to see detailed errors:
```env
APP_DEBUG=true
```

## 📚 Advanced Features

### Custom Field Types
Extend the CMS with custom field types by modifying the Filament resources.

### Multi-language Support
Add language support by extending the models with translation fields.

### API Access
The CMS data is accessible via Laravel's standard Eloquent methods for API endpoints.

### Webhook Integration
Set up webhooks to trigger actions when content is updated.

## 🤝 Contributing

When adding new features:
1. Follow Laravel conventions
2. Add appropriate tests
3. Update this documentation
4. Consider backward compatibility

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Happy Content Managing! 🎉**