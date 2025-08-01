<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\Setting;

class CmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create initial pages
        Page::create([
            'title' => 'Home',
            'slug' => 'home',
            'content' => '<h2>Welcome to Live Forever</h2><p>This is the home page content that can be managed through the CMS. You can edit this content, change styling options, and manage all aspects of your website through the Filament admin panel.</p><p>Visit <strong>/admin</strong> to access the CMS admin panel.</p>',
            'meta_title' => 'Live Forever - Preserve Memories, Connect Generations',
            'meta_description' => 'Preserve stories, memories, and legacies. Live Forever helps you create a digital heirloom for your family, so your story lives on.',
            'is_published' => true,
            'sort_order' => 1,
            'styling' => [
                'heading_color' => '#1E3A8A',
                'heading_font_size' => 'text-4xl md:text-5xl',
                'text_color' => '#1F2937',
                'text_font_size' => 'text-lg',
            ],
        ]);

        Page::create([
            'title' => 'About Us',
            'slug' => 'about',
            'content' => '<h2>About Live Forever</h2><p>Live Forever is a digital legacy platform designed to help families preserve their stories, memories, and connections across generations.</p><p>Our mission is to ensure that no story is lost, no memory forgotten, and no connection broken. We believe that every life has a story worth preserving.</p>',
            'meta_title' => 'About Live Forever - Our Story',
            'meta_description' => 'Learn about Live Forever and our mission to preserve family stories and memories for future generations.',
            'is_published' => true,
            'sort_order' => 2,
            'styling' => [
                'heading_color' => '#1E3A8A',
                'heading_font_size' => 'text-3xl',
                'text_color' => '#374151',
                'text_font_size' => 'text-base',
            ],
        ]);

        Page::create([
            'title' => 'Contact',
            'slug' => 'contact',
            'content' => '<h2>Contact Us</h2><p>We\'d love to hear from you. Get in touch with us for any questions about Live Forever or to learn more about preserving your family\'s legacy.</p><p><strong>Email:</strong> hello@liveforever.com<br><strong>Phone:</strong> +1 (555) 123-4567<br><strong>Address:</strong> 123 Memory Lane, Legacy City, LC 12345</p>',
            'meta_title' => 'Contact Live Forever - Get in Touch',
            'meta_description' => 'Contact Live Forever for questions about preserving your family stories and creating digital legacies.',
            'is_published' => true,
            'sort_order' => 3,
            'styling' => [
                'heading_color' => '#1E3A8A',
                'heading_font_size' => 'text-3xl',
                'text_color' => '#374151',
                'text_font_size' => 'text-base',
            ],
        ]);

        // Create initial settings
        $settings = [
            // General Settings
            ['key' => 'site_title', 'value' => 'liveforever', 'type' => 'text', 'group' => 'general', 'description' => 'The main site title displayed in the navigation'],
            ['key' => 'hero_title', 'value' => 'Preserve Memories.<br/>Connect Generations.<br/><span class="italic">Live Forever.</span>', 'type' => 'textarea', 'group' => 'general', 'description' => 'Main hero title on the homepage'],
            ['key' => 'hero_subtitle', 'value' => 'Preserve stories, memories, and legacies. Live Forever helps you create a digital heirloom for your family, so your story lives on.', 'type' => 'textarea', 'group' => 'general', 'description' => 'Hero subtitle text'],
            ['key' => 'hero_button_text', 'value' => 'CREATE YOUR MEMORIES', 'type' => 'text', 'group' => 'general', 'description' => 'Text for the main call-to-action button'],
            ['key' => 'testimonial_text', 'value' => '"I finally told my story the way I always wanted to"', 'type' => 'text', 'group' => 'general', 'description' => 'Customer testimonial text'],
            ['key' => 'testimonial_author', 'value' => '— Claire Matthews, 84 — Retired Schoolteacher', 'type' => 'text', 'group' => 'general', 'description' => 'Testimonial author name'],
            
            // Styling Settings
            ['key' => 'heading_color', 'value' => '#1E3A8A', 'type' => 'color', 'group' => 'styling', 'description' => 'Default color for headings'],
            ['key' => 'heading_font_size', 'value' => 'text-4xl md:text-5xl', 'type' => 'select', 'group' => 'styling', 'description' => 'Default font size for headings'],
            ['key' => 'text_color', 'value' => '#1F2937', 'type' => 'color', 'group' => 'styling', 'description' => 'Default color for body text'],
            ['key' => 'text_font_size', 'value' => 'text-lg', 'type' => 'select', 'group' => 'styling', 'description' => 'Default font size for body text'],
            
            // SEO Settings
            ['key' => 'default_meta_title', 'value' => 'Live Forever - Preserve Memories, Connect Generations', 'type' => 'text', 'group' => 'seo', 'description' => 'Default meta title for pages'],
            ['key' => 'default_meta_description', 'value' => 'Preserve stories, memories, and legacies. Live Forever helps you create a digital heirloom for your family.', 'type' => 'textarea', 'group' => 'seo', 'description' => 'Default meta description for pages'],
            
            // Contact Settings
            ['key' => 'contact_email', 'value' => 'hello@liveforever.com', 'type' => 'text', 'group' => 'contact', 'description' => 'Primary contact email address'],
            ['key' => 'contact_phone', 'value' => '+1 (555) 123-4567', 'type' => 'text', 'group' => 'contact', 'description' => 'Primary contact phone number'],
            ['key' => 'contact_address', 'value' => '123 Memory Lane, Legacy City, LC 12345', 'type' => 'textarea', 'group' => 'contact', 'description' => 'Business address'],
            
            // Social Media Settings
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/liveforever', 'type' => 'text', 'group' => 'social', 'description' => 'Facebook page URL'],
            ['key' => 'twitter_url', 'value' => 'https://twitter.com/liveforever', 'type' => 'text', 'group' => 'social', 'description' => 'Twitter profile URL'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/liveforever', 'type' => 'text', 'group' => 'social', 'description' => 'Instagram profile URL'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
