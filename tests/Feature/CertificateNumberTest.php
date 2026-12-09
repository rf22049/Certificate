<?php

namespace Tests\Feature;

use App\Models\CertificateNumberFormat;
use App\Models\CertificateNumberSequence;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CertificateNumberTest extends TestCase
{
    use RefreshDatabase;

    public function test_saved_number_formats_are_owned_by_the_current_session(): void
    {
        $sessionData = [
            'certificate_number_format_owner' => 'c4e6f80b-63e6-40c3-8f5e-736a489d0b1c',
        ];
        $this->withSession($sessionData);

        $response = $this->postJson(
            route('certificate-number.formats.store'),
            [
                'name' => 'Department Format',
                'separator' => '/',
                'fields' => [[
                    'id' => 'year',
                    'label' => 'Year',
                    'type' => 'year',
                    'config' => ['value' => '2025'],
                ]],
            ],
        );

        $response->assertOk();
        $format = CertificateNumberFormat::query()
            ->where('name', 'Department Format')
            ->firstOrFail();
        $this->assertDatabaseHas('certificate_number_formats', [
            'name' => 'Department Format',
        ]);

        $this->withSession($sessionData);
        $this->deleteJson(route('certificate-number.formats.destroy', $format))
            ->assertOk();

        $this->assertDatabaseMissing('certificate_number_formats', [
            'id' => $format->id,
        ]);
    }

    public function test_saved_number_formats_cannot_be_deleted_from_another_session(): void
    {
        $format = CertificateNumberFormat::query()->create([
            'name' => 'Private Format',
            'fields' => [],
            'separator' => '/',
            'session_owner_id' => 'c4e6f80b-63e6-40c3-8f5e-736a489d0b1c',
        ]);

        $this->deleteJson(route('certificate-number.formats.destroy', $format))
            ->assertNotFound();

        $this->assertModelExists($format);
    }

    public function test_a_session_cannot_save_more_than_fifty_number_formats(): void
    {
        $sessionData = [
            'certificate_number_format_owner' => 'c4e6f80b-63e6-40c3-8f5e-736a489d0b1c',
        ];
        $this->withSession($sessionData);
        $this->postJson(route('certificate-number.formats.store'), [
            'name' => 'Format 1',
            'fields' => [[
                'id' => 'year',
                'label' => 'Year',
                'type' => 'year',
                'config' => ['value' => '2025'],
            ]],
        ])->assertOk();

        $sessionOwnerId = CertificateNumberFormat::query()
            ->where('name', 'Format 1')
            ->value('session_owner_id');

        foreach (range(2, 50) as $index) {
            CertificateNumberFormat::query()->create([
                'name' => 'Format '.$index,
                'fields' => [],
                'separator' => '/',
                'session_owner_id' => $sessionOwnerId,
            ]);
        }

        $this->withSession($sessionData);
        $this->postJson(route('certificate-number.formats.store'), [])
            ->assertTooManyRequests();

        $this->assertDatabaseCount('certificate_number_formats', 50);
    }

    public function test_certificate_number_page_uses_saved_year_and_its_sequence(): void
    {
        CertificateNumberSequence::query()->create([
            'year' => 2025,
            'last_number' => 7,
        ]);
        CertificateNumberSequence::query()->create([
            'year' => 2026,
            'last_number' => 40,
        ]);

        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [['name' => 'Ayu Lestari', 'note' => '']],
            'certificate_number_settings' => ['year' => 2025, 'month' => 7],
        ]);

        $response = $this->get(route('certificate-number.index'));

        $response->assertOk();
        $response->assertSee('value="8"', false);
        $response->assertSee('name="start_number"', false);
        $response->assertDontSee('name="start_number" readonly', false);
        $response->assertSee('name="year"', false);
        $response->assertSee('value="2025"', false);
    }

    public function test_returning_from_the_editor_animates_the_stepper_backwards(): void
    {
        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [['name' => 'Ayu Lestari', 'note' => '']],
        ]);

        $response = $this->get(route('certificate-number.index', ['back' => 1]));

        $response->assertOk();
        $response->assertSee('animate-regression', false);
        $response->assertSee('just-regressed', false);
    }

    public function test_selected_year_and_month_are_saved_with_that_years_next_number(): void
    {
        CertificateNumberSequence::query()->create([
            'year' => 2025,
            'last_number' => 7,
        ]);

        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [['name' => 'Ayu Lestari', 'note' => '']],
        ]);

        $response = $this->post(route('certificate-number.store'), [
            'month' => 7,
            'year' => 2025,
            'start_number' => 8,
            'fields' => $this->validNumberFields(),
        ]);

        $response->assertRedirect(route('certificate-edit.index'));
        $response->assertSessionHas(
            'certificate_number_settings',
            fn (array $settings): bool => $settings['year'] === 2025
                && $settings['month'] === 7
                && $settings['start_number'] === 8,
        );
        $this->assertDatabaseHas('certificate_number_sequences', [
            'year' => 2025,
            'last_number' => 8,
        ]);
    }

    public function test_revisiting_the_same_number_settings_preserves_the_reserved_range(): void
    {
        CertificateNumberSequence::query()->create([
            'year' => 2025,
            'last_number' => 7,
        ]);

        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [
                ['name' => 'Ayu Lestari', 'note' => ''],
                ['name' => 'Bima Putra', 'note' => ''],
            ],
        ]);

        $this->post(route('certificate-number.store'), [
            'month' => 7,
            'year' => 2025,
            'start_number' => 8,
            'fields' => $this->validNumberFields(),
        ])
            ->assertRedirect(route('certificate-edit.index'));

        $this->post(route('certificate-number.store'), [
            'month' => 7,
            'year' => 2025,
            'start_number' => 8,
            'fields' => $this->validNumberFields(),
        ])
            ->assertRedirect(route('certificate-edit.index'))
            ->assertSessionHas(
                'certificate_number_settings',
                fn (array $settings): bool => $settings['year'] === 2025
                    && $settings['month'] === 7
                    && $settings['start_number'] === 8,
            );

        $this->assertDatabaseHas('certificate_number_sequences', [
            'year' => 2025,
            'last_number' => 9,
        ]);
    }

    public function test_a_new_number_suggestion_follows_the_highest_assigned_number(): void
    {
        CertificateNumberSequence::query()->create([
            'year' => 2025,
            'last_number' => 9,
        ]);

        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [
                ['name' => 'Ayu Lestari', 'note' => ''],
                ['name' => 'Bima Putra', 'note' => ''],
            ],
        ]);

        $response = $this->post(route('certificate-number.store'), [
            'month' => 7,
            'year' => 2025,
            'start_number' => 10,
            'fields' => $this->validNumberFields(),
        ]);

        $response->assertRedirect(route('certificate-edit.index'));
        $response->assertSessionHas(
            'certificate_number_settings',
            fn (array $settings): bool => $settings['year'] === 2025
                && $settings['month'] === 7
                && $settings['start_number'] === 10,
        );
        $this->assertDatabaseHas('certificate_number_sequences', [
            'year' => 2025,
            'last_number' => 11,
        ]);
    }

    public function test_certificate_number_year_must_be_within_the_supported_range(): void
    {
        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [['name' => 'Ayu Lestari', 'note' => '']],
        ]);

        $response = $this->from(route('certificate-number.index'))
            ->post(route('certificate-number.store'), [
                'month' => 7,
                'year' => 1900,
                'start_number' => 1,
                'fields' => $this->validNumberFields(),
            ]);

        $response->assertRedirect(route('certificate-number.index'));
        $response->assertSessionHasErrors('year');
        $response->assertSessionMissing('certificate_number_settings');
    }

    public function test_user_selected_start_number_reserves_the_recipient_range(): void
    {
        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [
                ['name' => 'Ayu Lestari', 'note' => ''],
                ['name' => 'Bima Putra', 'note' => ''],
            ],
        ]);

        $response = $this->post(route('certificate-number.store'), [
            'month' => 7,
            'year' => 2025,
            'start_number' => 25,
            'fields' => $this->validNumberFields(),
        ]);

        $response->assertRedirect(route('certificate-edit.index'));
        $response->assertSessionHas(
            'certificate_number_settings',
            fn (array $settings): bool => $settings['year'] === 2025
                && $settings['month'] === 7
                && $settings['start_number'] === 25,
        );
        $this->assertDatabaseHas('certificate_number_sequences', [
            'year' => 2025,
            'last_number' => 26,
        ]);
    }

    public function test_user_can_reuse_a_number_lower_than_the_highest_assigned_number(): void
    {
        CertificateNumberSequence::query()->create([
            'year' => 2025,
            'last_number' => 40,
        ]);
        DB::table('certificate_number_usages')->insert([
            'year' => 2025,
            'number' => 25,
            'used_at' => now(),
        ]);
        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [['name' => 'Ayu Lestari', 'note' => '']],
        ]);

        $response = $this->post(route('certificate-number.store'), [
            'month' => 7,
            'year' => 2025,
            'start_number' => 25,
            'fields' => $this->validNumberFields(),
        ]);

        $response->assertRedirect(route('certificate-edit.index'));
        $response->assertSessionHas(
            'certificate_number_settings',
            fn (array $settings): bool => $settings['year'] === 2025
                && $settings['month'] === 7
                && $settings['start_number'] === 25,
        );
        $this->assertDatabaseHas('certificate_number_sequences', [
            'year' => 2025,
            'last_number' => 40,
        ]);
    }

    private function validNumberFields(): string
    {
        return json_encode([[
            'id' => 'number',
            'label' => 'Number',
            'type' => 'number',
            'config' => ['mode' => 'auto'],
        ]], JSON_THROW_ON_ERROR);
    }

    public function test_certificate_number_page_warns_when_the_selected_number_was_used(): void
    {
        DB::table('certificate_number_usages')->insert([
            'year' => 2025,
            'number' => 25,
            'used_at' => now(),
        ]);
        $this->withSession([
            'template' => ['path' => 'certificate-templates/template.png'],
            'recipients' => [['name' => 'Ayu Lestari', 'note' => '']],
            'certificate_number_settings' => [
                'year' => 2025,
                'month' => 7,
                'start_number' => 25,
            ],
            'locale' => 'id',
        ]);

        $response = $this->get(route('certificate-number.index'));

        $response->assertOk();
        $response->assertSee(
            'Nomor 025 sudah pernah digunakan pada tahun 2025. Anda tetap dapat menggunakannya kembali.',
            false,
        );
        $response->assertSee('min="1"', false);
    }
}
