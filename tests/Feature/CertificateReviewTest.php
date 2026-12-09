<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CertificateReviewTest extends TestCase
{
    public function test_review_page_renders_only_one_recipient_pagination(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificate-templates/template.png', 'template');

        $this->withSession([
            'template' => [
                'source' => 'upload',
                'path' => 'certificate-templates/template.png',
                'mime' => 'image/png',
            ],
            'recipients' => [
                ['name' => 'Ayu Lestari', 'note' => 'Peserta'],
                ['name' => 'Bima Putra', 'note' => 'Panitia'],
            ],
            'certificate_numbers' => ['CERT-21', 'CERT-22'],
            'certificate_number_settings' => [
                'year' => 2025,
                'month' => 7,
                'start_number' => 1,
            ],
            'certificate_edit_settings' => [
                'syncTextBoxes' => false,
                'global' => [
                    'textBoxes' => [],
                ],
                'individual' => [
                    0 => [
                        'textBoxes' => [[
                            'id' => 'text-one',
                            'content' => 'Teks Ayu',
                            'font_family' => 'Manrope',
                            'font_size' => 24,
                            'color' => '#4042A4',
                            'alignment' => 'center',
                            'bold' => false,
                            'italic' => false,
                            'underline' => false,
                            'x' => 50,
                            'y' => 80,
                        ]],
                    ],
                    1 => [
                        'textBoxes' => [[
                            'id' => 'text-two',
                            'content' => 'Teks Bima',
                            'font_family' => 'Manrope',
                            'font_size' => 16,
                            'color' => '#4042A4',
                            'alignment' => 'left',
                            'bold' => false,
                            'italic' => false,
                            'underline' => false,
                            'x' => 60,
                            'y' => 90,
                        ]],
                    ],
                ],
            ],
        ]);

        $response = $this->get(route('certificate-review.index'));

        $response->assertOk();
        $response->assertSee(route('certificate-export.pdf'), false);
        $response->assertSee(route('certificate-export.zip'), false);
        $response->assertDontSee('Template Excel');
        $response->assertSee('Teks Ayu');
        $response->assertSee('Teks Bima');
        $this->assertSame(1, substr_count($response->getContent(), 'id="previousPage"'));
        $this->assertSame(1, substr_count($response->getContent(), 'id="nextPage"'));
    }
}
