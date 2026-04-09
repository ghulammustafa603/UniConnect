<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\University;
use App\Models\Scholarship;
use App\Models\Post;

class SystemRequirementsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * TC-02: Student Registration
     */
    public function test_student_registration()
    {
        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'john@uniconnect.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'Student',
            'country' => 'Canada',
            'program_interest' => 'Computer Science',
            'bio' => 'Aspiring developer.'
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'john@uniconnect.com',
            'role' => 'Student'
        ]);
        $this->assertAuthenticated();
    }

    /**
     * TC-03/TC-15: Admin Login and Role Middleware
     */
    public function test_admin_role_middleware_restricts_students()
    {
        // Create a student user
        $student = User::factory()->create(['role' => 'Student']);
        
        // Attempt to access admin-only route
        $response = $this->actingAs($student)->get('/admin/users');
        
        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_panel()
    {
        // Create an admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@uniconnect.com',
            'password_hash' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'Admin'
        ]);

        $response = $this->actingAs($admin)->get('/admin/users');
        
        $response->assertStatus(200);
    }

    /**
     * TC-12: Admin Scholarship Creation
     */
    public function test_admin_can_create_scholarship()
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $university = University::factory()->create();

        $response = $this->actingAs($admin)->post('/admin/scholarships', [
            'university_id' => $university->university_id,
            'title' => 'Global Excellence Grant',
            'amount' => 5000,
            'eligibility_criteria' => 'Any student with 3.5+ GPA.',
            'deadline' => '2026-12-31'
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('scholarships', [
            'title' => 'Global Excellence Grant',
            'amount' => 5000
        ]);
    }

    /**
     * TC-09: Forum Post Creation
     */
    public function test_logged_in_student_can_create_forum_post()
    {
        $student = User::factory()->create(['role' => 'Student']);

        $response = $this->actingAs($student)->post('/forum', [
            'content' => 'What are the best universities for AI in Europe?',
            'category' => 'Engineering'
        ]);

        $response->assertRedirect('/forum');
        $this->assertDatabaseHas('posts', [
            'content' => 'What are the best universities for AI in Europe?',
            'user_id' => $student->user_id
        ]);
    }
}
