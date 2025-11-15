<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run role seeder first
        $this->call(RoleSeeder::class);

        // Create demo admin user (only in non-production)
        if (app()->environment('local', 'development')) {
            $admin = User::create([
                'name' => 'Admin Demo',
                'email' => 'admin@promptforge.test',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);

            $admin->assignRole('admin');

            // Create demo regular user
            $user = User::create([
                'name' => 'User Demo',
                'email' => 'user@promptforge.test',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);

            $user->assignRole('user');

            // Create demo prompts
            $folder = $user->folders()->create([
                'name' => 'Marketing',
                'description' => 'Marketing prompts',
                'color' => '#3b82f6',
            ]);

            $prompt1 = $user->prompts()->create([
                'title' => 'Blog Post Generator',
                'slug' => 'blog-post-generator-' . \Illuminate\Support\Str::random(8),
                'content' => 'Generate a comprehensive blog post about [TOPIC]. Include an engaging introduction, 3-5 main points with examples, and a compelling conclusion. Target audience: [AUDIENCE]. Tone: [TONE].',
                'description' => 'Generate high-quality blog posts with proper structure',
                'folder_id' => $folder->id,
                'is_public' => true,
            ]);

            $prompt2 = $user->prompts()->create([
                'title' => 'Social Media Caption Creator',
                'slug' => 'social-media-caption-creator-' . \Illuminate\Support\Str::random(8),
                'content' => 'Create an engaging social media caption for [PLATFORM] about [TOPIC]. Include relevant hashtags and call-to-action. Keep it under [CHARACTER_LIMIT] characters.',
                'description' => 'Generate viral social media captions',
                'folder_id' => $folder->id,
                'is_public' => true,
            ]);

            // Add tags
            $tag1 = \App\Models\Tag::create(['name' => 'Marketing', 'slug' => 'marketing', 'color' => '#10b981']);
            $tag2 = \App\Models\Tag::create(['name' => 'Content Creation', 'slug' => 'content-creation', 'color' => '#6366f1']);
            $tag3 = \App\Models\Tag::create(['name' => 'Social Media', 'slug' => 'social-media', 'color' => '#f59e0b']);

            $prompt1->tags()->attach([$tag1->id, $tag2->id]);
            $prompt2->tags()->attach([$tag1->id, $tag3->id]);

            $this->command->info('Demo data created successfully!');
            $this->command->info('Admin: admin@promptforge.test / password');
            $this->command->info('User: user@promptforge.test / password');
        }
    }
}
