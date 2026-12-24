<?php

namespace Tests\Feature\Site;

use App\Models\JobApplication;
use App\Models\JobOpening;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class JobApplicationTest extends SiteTestCase
{
    private function job(): JobOpening
    {
        return JobOpening::query()->published()->firstOrFail();
    }

    private function payload(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Rina Kartika',
            'email' => 'rina@example.com',
            'phone' => '081298765432',
            'linkedin_url' => 'https://www.linkedin.com/in/rina',
            'cover_letter' => 'Saya tertarik bergabung.',
            'cv' => UploadedFile::fake()->create('cv-rina.pdf', 300, 'application/pdf'),
            'consent' => true,
            'website' => '',
            'started_at' => now()->subMinutes(2)->timestamp,
        ], $overrides);
    }

    public function test_application_with_cv_is_stored_privately(): void
    {
        Storage::fake('local');
        Notification::fake();
        $job = $this->job();

        $this->post($this->url('careers.apply', ['slug' => $job->slugFor('id')]), $this->payload())
            ->assertRedirect()
            ->assertSessionHas('applied');

        $application = JobApplication::query()->sole();
        $this->assertSame($job->id, $application->job_opening_id);
        $media = $application->getFirstMedia('cv');
        $this->assertNotNull($media);
        $this->assertSame('local', $media->disk);
    }

    public function test_cv_type_and_size_are_validated(): void
    {
        $job = $this->job();
        $url = $this->url('careers.apply', ['slug' => $job->slugFor('id')]);

        $this->post($url, $this->payload(['cv' => UploadedFile::fake()->create('virus.exe', 10, 'application/octet-stream')]))->assertSessionHasErrors('cv');
        $this->post($url, $this->payload(['cv' => UploadedFile::fake()->create('besar.pdf', 6000, 'application/pdf')]))->assertSessionHasErrors('cv');
        $this->post($url, $this->payload(['cv' => null]))->assertSessionHasErrors('cv');

        $this->assertDatabaseCount('job_applications', 0);
    }

    public function test_closed_job_cannot_receive_applications(): void
    {
        $job = $this->job();
        $job->update(['closes_at' => now()->subDay()]);

        $this->post($this->url('careers.apply', ['slug' => $job->slugFor('id')]), $this->payload())->assertNotFound();
    }
}
