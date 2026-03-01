<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
       $user = User::updateOrCreate(
    ['email' => 'admin@example.com'],
    ['name' => 'Admin', 'password' => Hash::make('password')]
);

        // Create profile for admin
        Profile::create([
            'user_id' => $user->id,
            'full_name' => 'Your Full Name',
            'title' => 'Web Developer',
            'bio' => 'This is your bio. Update it in the admin panel.',
            'github_url' => 'https://github.com/yourusername',
            'linkedin_url' => 'https://linkedin.com/in/yourusername',
        ]);

        // Create 10 sample projects for admin
        for ($i = 1; $i <= 10; $i++) {
            $title = "Sample Project {$i}";
            Project::create([
                'user_id' => $user->id,
                'title' => $title,
                'slug' => Str::slug($title) . "-{$i}",
                'description' => "This is a description for {$title}. Replace with real content.",
                'featured_image' => null,
                'github_link' => "https://github.com/yourusername/sample-project-{$i}",
                'live_link' => "https://example.com/sample-project-{$i}",
                'technologies' => ['PHP', 'Laravel', 'MySQL'],
                'is_featured' => $i <= 2,
            ]);
        }
    }
}
