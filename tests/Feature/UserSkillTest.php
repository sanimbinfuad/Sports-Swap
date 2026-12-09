<?php

namespace Tests\Feature;

use App\Models\Sport;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\UserSkill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserSkillTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::factory()->create(['status' => 'active']);
    }

    private function createSport(string $name = 'Badminton', bool $active = true): Sport
    {
        $category = SportCategory::firstOrCreate(['name' => 'Racket Sports']);

        return Sport::create([
            'sport_category_id' => $category->id,
            'name' => $name,
            'is_active' => $active,
        ]);
    }

    public function test_guests_cannot_access_skills_pages(): void
    {
        $this->get('/skills')->assertRedirect('/login');
        $this->get('/skills/create')->assertRedirect('/login');
        $this->post('/skills', [])->assertRedirect('/login');
    }

    public function test_user_can_view_only_their_own_skills(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $badminton = $this->createSport('Badminton');
        $football = $this->createSport('Football');

        UserSkill::create([
            'user_id' => $user->id,
            'sport_id' => $badminton->id,
            'proficiency_level' => 'advanced',
            'years_experience' => 5,
            'qualifications' => 'University team captain',
        ]);

        UserSkill::create([
            'user_id' => $otherUser->id,
            'sport_id' => $football->id,
            'proficiency_level' => 'expert',
            'years_experience' => 8,
        ]);

        $response = $this->actingAs($user)->get('/skills');

        $response->assertOk();
        $response->assertSee('Badminton');
        $response->assertSee('Advanced');
        $response->assertSee('University team captain');
        $response->assertDontSee('Football');
    }

    public function test_user_can_add_a_teachable_sport(): void
    {
        $user = $this->createUser();
        $sport = $this->createSport('Tennis');

        $response = $this->actingAs($user)->post('/skills', [
            'sport_id' => $sport->id,
            'proficiency_level' => 'intermediate',
            'years_experience' => 3,
            'qualifications' => 'Club level coach',
        ]);

        $response->assertRedirect(route('skills.index'));
        $this->assertDatabaseHas('user_skills', [
            'user_id' => $user->id,
            'sport_id' => $sport->id,
            'proficiency_level' => 'intermediate',
            'years_experience' => 3,
            'qualifications' => 'Club level coach',
        ]);
    }

    public function test_user_cannot_add_duplicate_or_inactive_sport(): void
    {
        $user = $this->createUser();
        $activeSport = $this->createSport('Badminton', true);
        $inactiveSport = $this->createSport('Archery', false);

        UserSkill::create([
            'user_id' => $user->id,
            'sport_id' => $activeSport->id,
            'proficiency_level' => 'advanced',
            'years_experience' => 4,
        ]);

        $this->actingAs($user)
            ->post('/skills', [
                'sport_id' => $activeSport->id,
                'proficiency_level' => 'expert',
                'years_experience' => 6,
            ])
            ->assertSessionHasErrors('sport_id');

        $this->actingAs($user)
            ->post('/skills', [
                'sport_id' => $inactiveSport->id,
                'proficiency_level' => 'intermediate',
                'years_experience' => 2,
            ])
            ->assertSessionHasErrors('sport_id');
    }

    public function test_user_can_edit_and_update_their_own_skill(): void
    {
        $user = $this->createUser();
        $sport = $this->createSport('Swimming');

        $skill = UserSkill::create([
            'user_id' => $user->id,
            'sport_id' => $sport->id,
            'proficiency_level' => 'intermediate',
            'years_experience' => 2,
            'qualifications' => null,
        ]);

        // Even if the sport is later deactivated, the user can still update their existing skill
        $sport->update(['is_active' => false]);

        $this->actingAs($user)
            ->get(route('skills.edit', $skill))
            ->assertOk()
            ->assertSee('Swimming');

        $this->actingAs($user)
            ->patch(route('skills.update', $skill), [
                'sport_id' => $sport->id,
                'proficiency_level' => 'advanced',
                'years_experience' => 5,
                'qualifications' => 'Lifeguard certified',
            ])
            ->assertRedirect(route('skills.index'));

        $this->assertDatabaseHas('user_skills', [
            'id' => $skill->id,
            'proficiency_level' => 'advanced',
            'years_experience' => 5,
            'qualifications' => 'Lifeguard certified',
        ]);
    }

    public function test_user_can_delete_their_own_skill(): void
    {
        $user = $this->createUser();
        $sport = $this->createSport('Basketball');

        $skill = UserSkill::create([
            'user_id' => $user->id,
            'sport_id' => $sport->id,
            'proficiency_level' => 'advanced',
            'years_experience' => 4,
        ]);

        $this->actingAs($user)
            ->delete(route('skills.destroy', $skill))
            ->assertRedirect(route('skills.index'));

        $this->assertDatabaseMissing('user_skills', ['id' => $skill->id]);
    }

    public function test_user_cannot_modify_or_delete_another_users_skill(): void
    {
        $owner = $this->createUser();
        $otherUser = $this->createUser();
        $sport = $this->createSport('Cricket');

        $skill = UserSkill::create([
            'user_id' => $owner->id,
            'sport_id' => $sport->id,
            'proficiency_level' => 'expert',
            'years_experience' => 7,
        ]);

        $this->actingAs($otherUser)->get(route('skills.edit', $skill))->assertForbidden();
        $this->actingAs($otherUser)->patch(route('skills.update', $skill), [
            'sport_id' => $sport->id,
            'proficiency_level' => 'beginner',
            'years_experience' => 1,
        ])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('skills.destroy', $skill))->assertForbidden();

        $this->assertDatabaseHas('user_skills', [
            'id' => $skill->id,
            'proficiency_level' => 'expert',
        ]);
    }
}
