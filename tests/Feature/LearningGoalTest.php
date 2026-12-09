<?php

namespace Tests\Feature;

use App\Models\LearningGoal;
use App\Models\Sport;
use App\Models\SportCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningGoalTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(): User
    {
        return User::factory()->create(['status' => 'active']);
    }

    private function createSport(string $name = 'Football', bool $active = true): Sport
    {
        $category = SportCategory::firstOrCreate(['name' => 'Team Sports']);

        return Sport::create([
            'sport_category_id' => $category->id,
            'name' => $name,
            'is_active' => $active,
        ]);
    }

    public function test_guests_cannot_access_goals_pages(): void
    {
        $this->get('/goals')->assertRedirect('/login');
        $this->get('/goals/create')->assertRedirect('/login');
        $this->post('/goals', [])->assertRedirect('/login');
    }

    public function test_user_can_view_only_their_own_learning_goals(): void
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        $football = $this->createSport('Football');
        $boxing = $this->createSport('Boxing');

        LearningGoal::create([
            'user_id' => $user->id,
            'sport_id' => $football->id,
            'current_ability' => 'beginner',
            'preferred_level' => 'intermediate',
            'objectives' => 'Improve passing and stamina',
        ]);

        LearningGoal::create([
            'user_id' => $otherUser->id,
            'sport_id' => $boxing->id,
            'current_ability' => 'none',
            'preferred_level' => 'beginner',
        ]);

        $response = $this->actingAs($user)->get('/goals');

        $response->assertOk();
        $response->assertSee('Football');
        $response->assertSee('Improve passing and stamina');
        $response->assertDontSee('Boxing');
    }

    public function test_user_can_add_a_learning_goal(): void
    {
        $user = $this->createUser();
        $sport = $this->createSport('Table Tennis');

        $response = $this->actingAs($user)->post('/goals', [
            'sport_id' => $sport->id,
            'current_ability' => 'none',
            'preferred_level' => 'intermediate',
            'objectives' => 'Learn spin serves and backhand rallies',
        ]);

        $response->assertRedirect(route('goals.index'));
        $this->assertDatabaseHas('learning_goals', [
            'user_id' => $user->id,
            'sport_id' => $sport->id,
            'current_ability' => 'none',
            'preferred_level' => 'intermediate',
            'objectives' => 'Learn spin serves and backhand rallies',
        ]);
    }

    public function test_user_cannot_add_duplicate_or_inactive_sport_goal(): void
    {
        $user = $this->createUser();
        $activeSport = $this->createSport('Volleyball', true);
        $inactiveSport = $this->createSport('Fencing', false);

        LearningGoal::create([
            'user_id' => $user->id,
            'sport_id' => $activeSport->id,
            'current_ability' => 'beginner',
            'preferred_level' => 'advanced',
        ]);

        $this->actingAs($user)
            ->post('/goals', [
                'sport_id' => $activeSport->id,
                'current_ability' => 'intermediate',
                'preferred_level' => 'expert',
            ])
            ->assertSessionHasErrors('sport_id');

        $this->actingAs($user)
            ->post('/goals', [
                'sport_id' => $inactiveSport->id,
                'current_ability' => 'none',
                'preferred_level' => 'beginner',
            ])
            ->assertSessionHasErrors('sport_id');
    }

    public function test_user_can_edit_and_update_their_own_learning_goal(): void
    {
        $user = $this->createUser();
        $sport = $this->createSport('Yoga');

        $goal = LearningGoal::create([
            'user_id' => $user->id,
            'sport_id' => $sport->id,
            'current_ability' => 'none',
            'preferred_level' => 'beginner',
            'objectives' => null,
        ]);

        $sport->update(['is_active' => false]);

        $this->actingAs($user)
            ->get(route('goals.edit', $goal))
            ->assertOk()
            ->assertSee('Yoga');

        $this->actingAs($user)
            ->patch(route('goals.update', $goal), [
                'sport_id' => $sport->id,
                'current_ability' => 'beginner',
                'preferred_level' => 'intermediate',
                'objectives' => 'Build flexibility and balance',
            ])
            ->assertRedirect(route('goals.index'));

        $this->assertDatabaseHas('learning_goals', [
            'id' => $goal->id,
            'current_ability' => 'beginner',
            'preferred_level' => 'intermediate',
            'objectives' => 'Build flexibility and balance',
        ]);
    }

    public function test_user_can_delete_their_own_learning_goal(): void
    {
        $user = $this->createUser();
        $sport = $this->createSport('Karate');

        $goal = LearningGoal::create([
            'user_id' => $user->id,
            'sport_id' => $sport->id,
            'current_ability' => 'beginner',
            'preferred_level' => 'advanced',
        ]);

        $this->actingAs($user)
            ->delete(route('goals.destroy', $goal))
            ->assertRedirect(route('goals.index'));

        $this->assertDatabaseMissing('learning_goals', ['id' => $goal->id]);
    }

    public function test_user_cannot_modify_or_delete_another_users_learning_goal(): void
    {
        $owner = $this->createUser();
        $otherUser = $this->createUser();
        $sport = $this->createSport('Running');

        $goal = LearningGoal::create([
            'user_id' => $owner->id,
            'sport_id' => $sport->id,
            'current_ability' => 'beginner',
            'preferred_level' => 'advanced',
        ]);

        $this->actingAs($otherUser)->get(route('goals.edit', $goal))->assertForbidden();
        $this->actingAs($otherUser)->patch(route('goals.update', $goal), [
            'sport_id' => $sport->id,
            'current_ability' => 'intermediate',
            'preferred_level' => 'expert',
        ])->assertForbidden();
        $this->actingAs($otherUser)->delete(route('goals.destroy', $goal))->assertForbidden();

        $this->assertDatabaseHas('learning_goals', [
            'id' => $goal->id,
            'current_ability' => 'beginner',
        ]);
    }
}
