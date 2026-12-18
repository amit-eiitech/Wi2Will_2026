<?php

namespace Tests\Feature;

use App\Enums\EmploymentType;
use App\Enums\JobPostStatus;
use App\Models\JobPost;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RecruitmentJobsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recruitment_page_shows_only_published_jobs(): void
    {
        $this->freezeTime();

        $publishedJob = $this->createJobPost([
            'title' => '公開中の求人',
            'slug' => 'published-job',
        ]);
        $draftJob = $this->createJobPost([
            'title' => '下書きの求人',
            'slug' => 'draft-job',
            'status' => JobPostStatus::Draft,
        ]);
        $scheduledJob = $this->createJobPost([
            'title' => '公開予定の求人',
            'slug' => 'scheduled-job',
            'published_at' => now()->addDay(),
        ]);

        $response = $this->get(route('recruit'));

        $response->assertOk()
            ->assertSee($publishedJob->title)
            ->assertDontSee($draftJob->title)
            ->assertDontSee($scheduledJob->title)
            ->assertSee(route('recruit.jobs.show', $publishedJob->slug), false);
    }

    public function test_recruitment_page_groups_jobs_by_department(): void
    {
        $this->createJobPost([
            'title' => 'エンジニア求人',
            'slug' => 'engineer-job',
            'department' => 'エンジニア事業',
        ]);
        $this->createJobPost([
            'title' => '販売求人',
            'slug' => 'sales-job',
            'department' => 'モバイル事業',
        ]);

        $response = $this->get(route('recruit'));

        $response->assertOk()
            ->assertSee('エンジニア事業')
            ->assertSee('モバイル事業')
            ->assertSee('エンジニア求人')
            ->assertSee('販売求人')
            ->assertSee('role="tab"', false)
            ->assertSee('role="tabpanel"', false);
    }

    public function test_published_job_page_displays_job_details_and_application_link(): void
    {
        $this->freezeTime();

        $jobPost = $this->createJobPost([
            'title' => 'ITサポートエンジニア',
            'department' => 'エンジニア事業',
            'employment_type' => EmploymentType::Contract,
            'location' => '大阪府大阪市',
            'salary_range' => '月給 25万円〜38万円',
            'description' => '企業のIT環境を支えるサポート業務です。',
            'requirements' => ['PCの基本操作ができる方'],
            'application_url' => 'https://example.com/apply/it-support-engineer',
            'application_closes_at' => now()->addDays(10),
        ]);

        $response = $this->get(route('recruit.jobs.show', $jobPost->slug));

        $response->assertOk()
            ->assertSee($jobPost->title)
            ->assertSee($jobPost->department)
            ->assertSee($jobPost->location)
            ->assertSee($jobPost->salary_range)
            ->assertSee($jobPost->description)
            ->assertSee($jobPost->requirements[0])
            ->assertSee($jobPost->application_url, false)
            ->assertSee('応募する');
    }

    public function test_unpublished_job_detail_returns_not_found(): void
    {
        $jobPost = $this->createJobPost([
            'status' => JobPostStatus::Draft,
        ]);

        $response = $this->get(route('recruit.jobs.show', $jobPost->slug));

        $response->assertNotFound();
    }

    public function test_job_detail_sanitizes_job_description_html(): void
    {
        $jobPost = $this->createJobPost([
            'description' => '<p>安全な説明文</p><script>alert("job")</script>',
        ]);

        $response = $this->get(route('recruit.jobs.show', $jobPost->slug));

        $response->assertOk()
            ->assertSee('<p>安全な説明文</p>', false)
            ->assertDontSee('alert("job")', false);
    }

    public function test_job_detail_does_not_render_unsafe_application_url(): void
    {
        $jobPost = $this->createJobPost([
            'application_url' => 'javascript:alert("job")',
        ]);

        $response = $this->get(route('recruit.jobs.show', $jobPost->slug));

        $response->assertOk()
            ->assertDontSee('href="javascript:alert', false)
            ->assertDontSee('この求人に応募する');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createJobPost(array $attributes = []): JobPost
    {
        return JobPost::query()->create(array_merge([
            'title' => 'テスト求人',
            'slug' => 'test-job',
            'department' => 'テスト事業',
            'employment_type' => EmploymentType::FullTime,
            'location' => '大阪府大阪市',
            'salary_range' => '月給 20万円〜30万円',
            'description' => 'テスト用の求人詳細です。',
            'requirements' => ['基本的なPC操作ができる方'],
            'application_url' => 'https://example.com/apply/test-job',
            'application_closes_at' => now()->addDays(30),
            'status' => JobPostStatus::Published,
            'published_at' => now()->subDay(),
        ], $attributes));
    }
}
