<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $services = [
            [
                'name' => 'Netflix Screen',
                'slug' => 'netflix-screen',
                'category' => 'Streaming',
                'icon' => 'netflix.svg',
                'short_description' => 'Premium UHD Netflix screen sharing.',
                'description' => 'Get access to a premium Netflix account with your own screen, perfect for movies, series, and family sharing.',
                'price_per_month' => 350,
                'currency' => 'PKR',
                'is_popular' => true,
                'position' => 1,
            ],
            [
                'name' => 'Amazon Prime Video',
                'slug' => 'prime-video',
                'category' => 'Streaming',
                'icon' => 'prime-video.svg',
                'short_description' => 'Watch movies and shows on Prime Video.',
                'description' => 'Shared access to Amazon Prime Video with a stable, fast profile for your entertainment.',
                'price_per_month' => 300,
                'currency' => 'PKR',
                'is_popular' => false,
                'position' => 2,
            ],
            [
                'name' => 'Canva Pro',
                'slug' => 'canva-pro',
                'category' => 'Productivity',
                'icon' => 'canva.svg',
                'short_description' => 'Design anything with Canva Pro features.',
                'description' => 'Unlock all premium templates, brand kits, and design tools inside Canva Pro at a shared price.',
                'price_per_month' => 450,
                'currency' => 'PKR',
                'is_popular' => true,
                'position' => 3,
            ],
            [
                'name' => 'ChatGPT Plus',
                'slug' => 'chatgpt-plus',
                'category' => 'AI Tools',
                'icon' => 'chatgpt.svg',
                'short_description' => 'Premium ChatGPT access for faster responses.',
                'description' => 'Access ChatGPT Plus features like faster replies and priority access even during peak hours.',
                'price_per_month' => 900,
                'currency' => 'PKR',
                'is_popular' => true,
                'position' => 4,
            ],
            [
                'name' => 'YouTube Premium',
                'slug' => 'youtube-premium',
                'category' => 'Streaming',
                'icon' => 'youtube.svg',
                'short_description' => 'Ad-free YouTube with background play.',
                'description' => 'Enjoy YouTube Premium features like ad-free videos, background play, and downloads at a shared cost.',
                'price_per_month' => 280,
                'currency' => 'PKR',
                'is_popular' => false,
                'position' => 5,
            ],
            [
                'name' => 'Spotify Premium',
                'slug' => 'spotify-premium',
                'category' => 'Music',
                'icon' => 'spotify.svg',
                'short_description' => 'Ad-free music with offline downloads.',
                'description' => 'Get Spotify Premium with unlimited skips, offline listening, and no ads.',
                'price_per_month' => 250,
                'currency' => 'PKR',
                'is_popular' => false,
                'position' => 6,
            ],
            [
                'name' => 'CapCut Pro',
                'slug' => 'capcut-pro',
                'category' => 'Editing',
                'icon' => 'capcut.svg',
                'short_description' => 'Advanced video editing tools for creators.',
                'description' => 'Unlock CapCut Pro transitions, effects, and export options for professional-level content.',
                'price_per_month' => 320,
                'currency' => 'PKR',
                'is_popular' => false,
                'position' => 7,
            ],
            [
                'name' => 'Disney+ Hotstar',
                'slug' => 'disney-plus',
                'category' => 'Streaming',
                'icon' => 'disney.svg',
                'short_description' => 'Disney, Marvel, Star Wars & Hotstar content.',
                'description' => 'Shared access to Disney+ and Hotstar — movies, series and live sports in one place.',
                'price_per_month' => 400,
                'currency' => 'PKR',
                'is_popular' => true,
                'position' => 8,
            ],
            [
                'name' => 'Apple TV+',
                'slug' => 'apple-tv',
                'category' => 'Streaming',
                'icon' => 'apple-tv.svg',
                'short_description' => 'Apple Originals and exclusive shows.',
                'description' => 'Watch Apple TV+ originals and exclusives on a shared profile at a fraction of the cost.',
                'price_per_month' => 280,
                'currency' => 'PKR',
                'is_popular' => false,
                'position' => 9,
            ],
            [
                'name' => 'HBO Max',
                'slug' => 'hbo-max',
                'category' => 'Streaming',
                'icon' => 'hbo.svg',
                'short_description' => 'HBO series, movies and Max originals.',
                'description' => 'Access HBO Max for hit series, blockbuster movies and Max exclusives on a shared slot.',
                'price_per_month' => 380,
                'currency' => 'PKR',
                'is_popular' => false,
                'position' => 10,
            ],
            [
                'name' => 'Notion Premium',
                'slug' => 'notion',
                'category' => 'Productivity',
                'icon' => 'notion.svg',
                'short_description' => 'Unlimited blocks and advanced collaboration.',
                'description' => 'Notion Premium for unlimited blocks, file uploads and team collaboration at shared pricing.',
                'price_per_month' => 350,
                'currency' => 'PKR',
                'is_popular' => false,
                'position' => 11,
            ],
            [
                'name' => 'Microsoft 365',
                'slug' => 'microsoft-365',
                'category' => 'Productivity',
                'icon' => 'microsoft.svg',
                'short_description' => 'Word, Excel, PowerPoint & OneDrive.',
                'description' => 'Shared Microsoft 365 slot for Office apps, 1TB OneDrive and full desktop experience.',
                'price_per_month' => 500,
                'currency' => 'PKR',
                'is_popular' => true,
                'position' => 12,
            ],
            [
                'name' => 'Adobe Creative Cloud',
                'slug' => 'adobe-creative-cloud',
                'category' => 'Design',
                'icon' => 'adobe.svg',
                'short_description' => 'Photoshop, Illustrator, Premiere & more.',
                'description' => 'Access Adobe CC apps like Photoshop, Illustrator and Premiere on a shared licence.',
                'price_per_month' => 850,
                'currency' => 'PKR',
                'is_popular' => false,
                'position' => 13,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}

