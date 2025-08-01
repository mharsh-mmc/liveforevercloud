# Filament CMS Integration for Laravel + Inertia + Vue.js

This document explains how Filament CMS has been integrated into your Laravel + Inertia + Vue.js starter kit to provide dynamic content management capabilities.

## 🚀 What's Been Added

### 1. **Filament Admin Panel**
- Complete admin interface at `/admin`
- User-friendly content management system
- Rich text editor with Tiptap
- Image upload and management
- Dynamic styling controls

### 2. **Database Models**
- **Pages**: Manage website pages with content, SEO, and styling
- **Settings**: Site-wide configuration (text, colors, images, etc.)
- **Media**: File upload and management system

### 3. **Vue.js Integration**
- `useCms` composable for frontend data fetching
- Dynamic content rendering
- Real-time styling updates
- Loading and error states

### 4. **API Endpoints**
- RESTful API for CMS data
- JSON responses for Vue.js consumption
- Organized by content type (pages, settings, media)

## 📁 File Structure

```
app/
├── Filament/
│   ├── Resources/
│   │   ├── PageResource.php          # Page management
│   │   └── SettingResource.php       # Settings management
│   └── Providers/
│       └── AdminPanelProvider.php    # Filament configuration
├── Http/Controllers/
│   └── CmsController.php             # API endpoints
├── Models/
│   ├── Page.php                      # Page model
│   ├── Setting.php                   # Setting model
│   └── Media.php                     # Media model
└── Providers/
    └── AppServiceProvider.php        # Panel registration

resources/js/
├── composables/
│   └── useCms.ts                     # Vue.js CMS composable
└── pages/
    └── Welcome.vue                   # Updated with CMS integration

database/
├── migrations/                       # Database structure
└── seeders/
    └── CmsSeeder.php                # Initial data
```

## 🔧 Setup Instructions

### 1. **Access the Admin Panel**
- URL: `http://your-domain.com/admin`
- Email: `admin@liveforever.com`
- Password: `password`

### 2. **Create Content**
1. **Pages**: Create and manage website pages
   - Title, slug, content
   - SEO meta fields
   - Featured images
   - Styling options (colors, font sizes)

2. **Settings**: Configure site-wide options
   - General settings (site title, hero text)
   - Styling settings (colors, fonts)
   - SEO settings
   - Contact information
   - Social media links

### 3. **Frontend Integration**
The Vue.js frontend automatically fetches and displays CMS content:

```vue
<script setup>
import { useCms } from '@/composables/useCms';

const { 
  currentPage, 
  settings, 
  styling, 
  loading, 
  error, 
  fetchPage, 
  getSetting, 
  getStyling 
} = useCms();

// Fetch data on component mount
onMounted(async () => {
  await fetchPage('home');
  await fetchSettings('general');
});
</script>

<template>
  <!-- Dynamic content -->
  <h1 :style="{ color: getStyling('heading_color') }">
    {{ getSetting('site_title') }}
  </h1>
  
  <!-- CMS page content -->
  <div v-html="currentPage?.content"></div>
</template>
```

## 🎨 Styling Options

### Available Styling Controls
- **Heading Color**: Customize heading colors
- **Heading Font Size**: Choose from Tailwind font sizes
- **Text Color**: Customize body text color
- **Text Font Size**: Choose from Tailwind font sizes

### How to Use
1. Go to `/admin/settings`
2. Find styling settings
3. Update colors and font sizes
4. Changes appear immediately on the frontend

## 📝 Content Management

### Pages
- **Rich Text Editor**: Full-featured content editor
- **SEO Fields**: Meta title, description, featured image
- **Styling**: Per-page styling options
- **Publishing**: Draft/published status
- **Ordering**: Sort pages by priority

### Settings
- **Multiple Types**: Text, textarea, number, boolean, image, color, select
- **Grouped**: Organize settings by category
- **Descriptions**: Help text for each setting
- **Real-time Updates**: Changes reflect immediately

## 🔌 API Endpoints

### Pages
- `GET /api/cms/pages` - List all published pages
- `GET /api/cms/pages/{slug}` - Get specific page
- `GET /api/cms/pages/{slug}/data` - Get page with settings

### Settings
- `GET /api/cms/settings` - All settings
- `GET /api/cms/settings/{group}` - Settings by group
- `GET /api/cms/setting/{key}` - Single setting

### Styling
- `GET /api/cms/styling` - Styling options

## 🛠️ Customization

### Adding New Settings
1. Go to `/admin/settings`
2. Click "Create Setting"
3. Choose type (text, color, image, etc.)
4. Set group and description
5. Use in Vue.js with `getSetting('key')`

### Adding New Pages
1. Go to `/admin/pages`
2. Click "Create Page"
3. Add content with rich text editor
4. Configure SEO and styling
5. Publish when ready

### Custom Styling
The system supports dynamic CSS properties:
```javascript
// In Vue.js
const customStyle = {
  color: getStyling('heading_color'),
  fontSize: getStyling('heading_font_size')
}
```

## 🚀 Benefits

1. **No Code Changes**: Update content without touching code
2. **Real-time Updates**: Changes appear immediately
3. **User-Friendly**: Non-technical users can manage content
4. **Flexible**: Add new settings and pages easily
5. **SEO Optimized**: Built-in meta field management
6. **Responsive**: Works on all devices
7. **Secure**: Admin panel with authentication

## 🔒 Security

- Admin panel requires authentication
- File uploads are secured
- API endpoints are protected
- User permissions can be configured

## 📈 Next Steps

1. **Customize Settings**: Add your specific site settings
2. **Create Pages**: Build out your content pages
3. **Style Branding**: Update colors and fonts to match your brand
4. **Add Features**: Extend with custom Filament resources
5. **Optimize**: Add caching for better performance

## 🆘 Troubleshooting

### Common Issues
1. **Admin panel not loading**: Check if migrations ran
2. **Images not showing**: Verify storage links are created
3. **Content not updating**: Clear browser cache
4. **Styling not applying**: Check if CSS classes are valid

### Commands
```bash
# Run migrations
php artisan migrate

# Seed initial data
php artisan db:seed --class=CmsSeeder

# Create storage link
php artisan storage:link

# Clear cache
php artisan cache:clear
```

## 📞 Support

The CMS is now fully integrated and ready to use! You can:
- Manage content through `/admin`
- Update styling dynamically
- Add new pages and settings
- Customize the system to your needs

The integration provides a complete content management solution that works seamlessly with your existing Laravel + Inertia + Vue.js setup.