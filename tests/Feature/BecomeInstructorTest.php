<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\InstructorApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BecomeInstructorTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_become_instructor_page(): void
    {
        $response = $this->get(route('become-instructor'));

        $response->assertStatus(200);
        $response->assertSee('Teach on LearnBuddy');
        $response->assertSee('Share Your Knowledge.');
        $response->assertSee('Apply to Teach on LearnBuddy');
        $response->assertSee('Submit Instructor Application');
    }

    public function test_guest_can_view_become_instructor_page_with_query_params(): void
    {
        $response = $this->get('/become-instructor?utm_source=chatgpt.com');

        $response->assertStatus(200);
        $response->assertSee('Teach on LearnBuddy');
    }

    public function test_active_instructor_sees_active_instructor_notice_and_valid_links(): void
    {
        $instructor = User::factory()->instructor()->create([
            'is_approved' => true,
        ]);

        $response = $this->actingAs($instructor)->get(route('become-instructor'));

        $response->assertStatus(200);
        $response->assertSee('You Are an Active Instructor!');
        $response->assertSee(route('management.courses.create'));
        $response->assertSee(route('management.courses.index'));
        $response->assertDontSee('Submit Instructor Application');
    }

    public function test_admin_sees_administrator_notice_and_valid_links(): void
    {
        $admin = User::factory()->admin()->create([
            'is_approved' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('become-instructor'));

        $response->assertStatus(200);
        $response->assertSee('You Are a System Administrator!');
        $response->assertSee(route('admin.courses.create'));
        $response->assertSee(route('admin.dashboard'));
    }

    public function test_user_with_pending_application_sees_under_review_notice(): void
    {
        $user = User::factory()->student()->create();

        $application = InstructorApplication::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '+94771234567',
            'headline' => 'Senior Full Stack Specialist',
            'bio' => 'Teaching experience across 5 years in universities and bootcamps.',
            'subject_areas' => ['Web Development'],
            'languages' => ['sinhala', 'english'],
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('become-instructor'));

        $response->assertStatus(200);
        $response->assertSee('Your Application is Under Review');
        $response->assertSee('Senior Full Stack Specialist');
    }

    public function test_student_can_view_and_submit_upgrade_application(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student)->get(route('become-instructor'));

        $response->assertStatus(200);
        $response->assertSee('Applying as: ' . $student->name);

        $submitResponse = $this->actingAs($student)->post(route('become-instructor.store'), [
            'headline' => 'Certified Cloud Architect & Trainer',
            'bio' => '10 years experience architecting high-scale cloud platforms in Sri Lanka and Singapore.',
            'subject_areas' => ['Web Development', 'Cybersecurity & Cloud'],
            'languages' => ['english'],
            'phone' => '+94771234567',
        ]);

        $submitResponse->assertRedirect(route('become-instructor'));
        $submitResponse->assertSessionHas('success');

        $this->assertDatabaseHas('instructor_applications', [
            'user_id' => $student->id,
            'headline' => 'Certified Cloud Architect & Trainer',
            'status' => 'pending',
        ]);
    }
}
