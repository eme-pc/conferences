<?php

namespace Tests\Feature;

use App\Models\Conference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

class ConferenceTest extends TestCase
{
    use RefreshDatabase;

    private const CONFERENCE_DATA = [
        'title' => 'Bandymų konferencija',
        'description' => 'Konferencijos aprašas.',
        'conference_date' => '2027-04-15',
        'address' => 'Saulėtekio al. 11, Vilnius',
        'participant_count' => 80,
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_can_read_conferences_but_cannot_manage_them(): void
    {
        $conference = Conference::create(self::CONFERENCE_DATA);

        $this->get('/')->assertRedirect(route('conferences.index'));
        $this->get(route('conferences.index'))
            ->assertOk()
            ->assertSee($conference->title)
            ->assertDontSee(route('conferences.create'))
            ->assertDontSee(route('conferences.edit', $conference))
            ->assertDontSee('data-delete-url');
        $this->get(route('conferences.show', $conference))
            ->assertOk()
            ->assertSee($conference->description)
            ->assertDontSee('data-delete-url');

        $this->get(route('conferences.create'))->assertRedirect(route('login'));
        $this->get(route('conferences.edit', $conference))->assertRedirect(route('login'));
        $this->post(route('conferences.store'), self::CONFERENCE_DATA)->assertRedirect(route('login'));
        $this->put(route('conferences.update', $conference), self::CONFERENCE_DATA)->assertRedirect(route('login'));
        $this->delete(route('conferences.destroy', $conference))->assertRedirect(route('login'));

        $this->assertDatabaseCount('conferences', 1);
    }

    public function test_an_administrator_can_log_in_and_out(): void
    {
        $user = User::factory()->create();
        $createPage = route('conferences.create');

        $this->get($createPage)->assertRedirect(route('login'));

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect($createPage);
        $this->assertAuthenticatedAs($user);
        $this->get($createPage)->assertOk();

        $this->post(route('logout'))->assertRedirect(route('conferences.index'));
        $this->assertGuest();
        $this->get($createPage)->assertRedirect(route('login'));
    }

    public function test_an_administrator_can_create_edit_and_delete_a_conference(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('conferences.store'), self::CONFERENCE_DATA)->assertRedirect();
        $conference = Conference::sole();

        $this->get(route('conferences.edit', $conference))
            ->assertOk()
            ->assertSee($conference->title)
            ->assertSee('value="2027-04-15"', false);

        $updated = array_replace(self::CONFERENCE_DATA, [
            'title' => 'Atnaujinta konferencija',
            'conference_date' => '2027-05-01',
            'participant_count' => 100,
        ]);

        $this->put(route('conferences.update', $conference), $updated)
            ->assertRedirect(route('conferences.show', $conference));
        $this->assertDatabaseHas('conferences', Arr::except($updated, ['conference_date']));
        $this->assertSame($updated['conference_date'], $conference->fresh()->conference_date->toDateString());

        $this->delete(route('conferences.destroy', $conference))
            ->assertRedirect(route('conferences.index'));
        $this->get(route('conferences.show', $conference))->assertNotFound();
    }

    public function test_invalid_conference_data_is_rejected_on_create_and_update(): void
    {
        $this->actingAs(User::factory()->create());
        $conference = Conference::create(self::CONFERENCE_DATA);

        $this->from(route('conferences.create'))
            ->post(route('conferences.store'), [])
            ->assertRedirect(route('conferences.create'))
            ->assertSessionHasErrors(array_keys(self::CONFERENCE_DATA));

        $this->from(route('conferences.edit', $conference))
            ->put(route('conferences.update', $conference), array_replace(self::CONFERENCE_DATA, [
                'conference_date' => '2027-02-29',
                'participant_count' => 0,
            ]))
            ->assertRedirect(route('conferences.edit', $conference))
            ->assertSessionHasErrors(['conference_date', 'participant_count']);

        $this->assertDatabaseCount('conferences', 1);
        $this->assertDatabaseHas('conferences', Arr::except(self::CONFERENCE_DATA, ['conference_date']));
        $this->assertSame(self::CONFERENCE_DATA['conference_date'], $conference->fresh()->conference_date->toDateString());
    }
}
