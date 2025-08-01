<?php

namespace Database\Seeders;

use App\Models\PageContent;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // Site Settings
        $this->createSiteSettings();
        
        // Page Content
        $this->createWelcomePageContent();
        $this->createAboutPageContent();
    }

    private function createSiteSettings(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'site_name',
                'value' => 'Laravel Vue Starter',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Site Name',
                'description' => 'The name of your website',
                'sort_order' => 1,
            ],
            [
                'key' => 'site_description',
                'value' => 'A modern Laravel + Vue.js starter kit with CMS capabilities',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Site Description',
                'description' => 'Brief description of your website',
                'sort_order' => 2,
            ],
            [
                'key' => 'contact_email',
                'value' => 'hello@example.com',
                'type' => 'text',
                'group' => 'contact',
                'label' => 'Contact Email',
                'description' => 'Main contact email address',
                'sort_order' => 1,
            ],
            
            // Styling Settings
            [
                'key' => 'primary_color',
                'value' => '#f59e0b',
                'type' => 'color',
                'group' => 'styling',
                'label' => 'Primary Color',
                'description' => 'Main brand color used throughout the site',
                'sort_order' => 1,
            ],
            [
                'key' => 'secondary_color',
                'value' => '#3b82f6',
                'type' => 'color',
                'group' => 'styling',
                'label' => 'Secondary Color',
                'description' => 'Secondary brand color',
                'sort_order' => 2,
            ],
            [
                'key' => 'text_color',
                'value' => '#1f2937',
                'type' => 'color',
                'group' => 'styling',
                'label' => 'Text Color',
                'description' => 'Main text color',
                'sort_order' => 3,
            ],
            [
                'key' => 'font_family',
                'value' => 'Inter, sans-serif',
                'type' => 'text',
                'group' => 'styling',
                'label' => 'Font Family',
                'description' => 'Main font family for the website',
                'sort_order' => 4,
            ],
            [
                'key' => 'font_size_base',
                'value' => '16',
                'type' => 'number',
                'group' => 'styling',
                'label' => 'Base Font Size',
                'description' => 'Base font size in pixels',
                'sort_order' => 5,
            ],
            
            // Social Media
            [
                'key' => 'twitter_url',
                'value' => 'https://twitter.com/example',
                'type' => 'text',
                'group' => 'social',
                'label' => 'Twitter URL',
                'description' => 'Twitter profile URL',
                'sort_order' => 1,
            ],
            [
                'key' => 'facebook_url',
                'value' => 'https://facebook.com/example',
                'type' => 'text',
                'group' => 'social',
                'label' => 'Facebook URL',
                'description' => 'Facebook page URL',
                'sort_order' => 2,
            ],
            [
                'key' => 'linkedin_url',
                'value' => 'https://linkedin.com/company/example',
                'type' => 'text',
                'group' => 'social',
                'label' => 'LinkedIn URL',
                'description' => 'LinkedIn profile URL',
                'sort_order' => 3,
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }

    private function createWelcomePageContent(): void
    {
        $content = [
            // Hero Section
            [
                'page_key' => 'welcome',
                'section_key' => 'hero',
                'content_key' => 'title',
                'content_value' => 'Welcome to Laravel Vue Starter',
                'content_type' => 'text',
                'label' => 'Hero Title',
                'description' => 'Main heading on the welcome page',
                'sort_order' => 1,
            ],
            [
                'page_key' => 'welcome',
                'section_key' => 'hero',
                'content_key' => 'subtitle',
                'content_value' => 'Build amazing web applications with Laravel, Vue.js, and Inertia',
                'content_type' => 'text',
                'label' => 'Hero Subtitle',
                'description' => 'Subtitle text for the hero section',
                'sort_order' => 2,
            ],
            [
                'page_key' => 'welcome',
                'section_key' => 'hero',
                'content_key' => 'description',
                'content_value' => 'This starter kit comes with authentication, CMS capabilities, and a beautiful UI powered by Tailwind CSS.',
                'content_type' => 'textarea',
                'label' => 'Hero Description',
                'description' => 'Description text for the hero section',
                'sort_order' => 3,
            ],
            [
                'page_key' => 'welcome',
                'section_key' => 'hero',
                'content_key' => 'button_text',
                'content_value' => 'Get Started',
                'content_type' => 'text',
                'label' => 'Hero Button Text',
                'description' => 'Text for the main CTA button',
                'sort_order' => 4,
            ],
            [
                'page_key' => 'welcome',
                'section_key' => 'hero',
                'content_key' => 'button_url',
                'content_value' => '/register',
                'content_type' => 'url',
                'label' => 'Hero Button URL',
                'description' => 'URL for the main CTA button',
                'sort_order' => 5,
            ],
            
            // Features Section
            [
                'page_key' => 'welcome',
                'section_key' => 'features',
                'content_key' => 'title',
                'content_value' => 'Amazing Features',
                'content_type' => 'text',
                'label' => 'Features Section Title',
                'description' => 'Title for the features section',
                'sort_order' => 1,
            ],
            [
                'page_key' => 'welcome',
                'section_key' => 'features',
                'content_key' => 'description',
                'content_value' => 'Everything you need to build modern web applications',
                'content_type' => 'text',
                'label' => 'Features Section Description',
                'description' => 'Description for the features section',
                'sort_order' => 2,
            ],
            
            // Call to Action Section
            [
                'page_key' => 'welcome',
                'section_key' => 'cta',
                'content_key' => 'title',
                'content_value' => 'Ready to get started?',
                'content_type' => 'text',
                'label' => 'CTA Section Title',
                'description' => 'Title for the call-to-action section',
                'sort_order' => 1,
            ],
            [
                'page_key' => 'welcome',
                'section_key' => 'cta',
                'content_key' => 'description',
                'content_value' => 'Join thousands of developers who are already building with our starter kit.',
                'content_type' => 'text',
                'label' => 'CTA Section Description',
                'description' => 'Description for the call-to-action section',
                'sort_order' => 2,
            ],
            [
                'page_key' => 'welcome',
                'section_key' => 'cta',
                'content_key' => 'button_text',
                'content_value' => 'Start Building Now',
                'content_type' => 'text',
                'label' => 'CTA Button Text',
                'description' => 'Text for the CTA button',
                'sort_order' => 3,
            ],
            [
                'page_key' => 'welcome',
                'section_key' => 'cta',
                'content_key' => 'button_url',
                'content_value' => '/register',
                'content_type' => 'url',
                'label' => 'CTA Button URL',
                'description' => 'URL for the CTA button',
                'sort_order' => 4,
            ],
        ];

        foreach ($content as $item) {
            PageContent::updateOrCreate(
                [
                    'page_key' => $item['page_key'],
                    'section_key' => $item['section_key'],
                    'content_key' => $item['content_key'],
                ],
                $item
            );
        }
    }

    private function createAboutPageContent(): void
    {
        $content = [
            [
                'page_key' => 'about',
                'section_key' => 'hero',
                'content_key' => 'title',
                'content_value' => 'About Us',
                'content_type' => 'text',
                'label' => 'About Page Title',
                'description' => 'Main title for the about page',
                'sort_order' => 1,
            ],
            [
                'page_key' => 'about',
                'section_key' => 'hero',
                'content_key' => 'description',
                'content_value' => 'We are passionate about creating amazing web experiences with modern technologies.',
                'content_type' => 'textarea',
                'label' => 'About Page Description',
                'description' => 'Main description for the about page',
                'sort_order' => 2,
            ],
        ];

        foreach ($content as $item) {
            PageContent::updateOrCreate(
                [
                    'page_key' => $item['page_key'],
                    'section_key' => $item['section_key'],
                    'content_key' => $item['content_key'],
                ],
                $item
            );
        }
    }
}
