<?php

namespace Database\Seeders;

use App\Enums\EmploymentType;
use App\Enums\JobPostStatus;
use App\Models\JobPost;
use Illuminate\Database\Seeder;

class JobPostSeeder extends Seeder
{
    public function run(): void
    {
        $jobs = [
            [
                'slug' => 'staffing-coordinator',
                'title' => '人材コーディネーター',
                'department' => '人材派遣・人材支援事業',
                'employment_type' => EmploymentType::FullTime,
                'location' => '大阪府大阪市（本町エリア）',
                'salary_range' => '月給 23万円〜32万円',
                'description' => '企業の採用ニーズを伺い、求職者との面談や就業後のフォローを行う仕事です。企業と働く人の双方をサポートし、より良い出会いをつくります。入社後は先輩社員が業務の流れを丁寧に説明します。',
                'requirements' => [
                    '人と接する仕事に興味がある方',
                    '基本的なPC入力ができる方',
                    '未経験の方も歓迎します',
                ],
                'application_url' => 'https://example.com/apply/staffing-coordinator',
                'application_closes_at' => now()->addDays(30),
                'status' => JobPostStatus::Published,
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'mobile-sales-staff',
                'title' => '携帯ショップ販売スタッフ',
                'department' => 'モバイル事業',
                'employment_type' => EmploymentType::FullTime,
                'location' => '大阪府内の携帯ショップ・家電量販店',
                'salary_range' => '月給 22万円〜30万円',
                'description' => '携帯ショップや家電量販店で、お客様のご希望に合わせたスマートフォンや通信プランをご案内します。商品知識や接客方法を学べる研修があり、販売の仕事が初めての方も安心して始められます。',
                'requirements' => [
                    '明るく丁寧な接客を心がけられる方',
                    'スマートフォンや通信サービスに興味がある方',
                    '経験不問、研修制度あり',
                ],
                'application_url' => 'https://example.com/apply/mobile-sales-staff',
                'application_closes_at' => now()->addDays(28),
                'status' => JobPostStatus::Published,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'event-promotion-staff',
                'title' => 'イベントプロモーションスタッフ',
                'department' => 'プロモーション事業',
                'employment_type' => EmploymentType::Temporary,
                'location' => '大阪府・京都府・兵庫県のイベント会場',
                'salary_range' => '日給 1万2,000円〜1万8,000円',
                'description' => '商品発表会や展示会、販売キャンペーンなどのイベント会場で、受付や会場案内、商品のご紹介を担当します。チームで協力しながら、来場されたお客様にイベントの魅力をお伝えします。',
                'requirements' => [
                    '人と話すことが好きな方',
                    'チームで協力して働ける方',
                    '土日祝日に勤務できる方歓迎',
                ],
                'application_url' => 'https://example.com/apply/event-promotion-staff',
                'application_closes_at' => now()->addDays(21),
                'status' => JobPostStatus::Published,
                'published_at' => now()->subDays(1),
            ],
            [
                'slug' => 'training-support-staff',
                'title' => '研修運営サポートスタッフ',
                'department' => '研修事業',
                'employment_type' => EmploymentType::PartTime,
                'location' => '大阪府大阪市（本町エリア）',
                'salary_range' => '時給 1,300円〜1,600円',
                'description' => '社内外の研修がスムーズに進むよう、会場準備や資料の用意、受講者の受付などをサポートします。研修後のアンケート集計や簡単な事務作業も担当していただきます。',
                'requirements' => [
                    '基本的なPC操作ができる方',
                    '準備や確認を丁寧に進められる方',
                    '教育や人材育成に興味がある方歓迎',
                ],
                'application_url' => 'https://example.com/apply/training-support-staff',
                'application_closes_at' => now()->addDays(25),
                'status' => JobPostStatus::Published,
                'published_at' => now()->subDays(4),
            ],
            [
                'slug' => 'it-support-engineer',
                'title' => 'ITサポートエンジニア',
                'department' => 'エンジニア事業',
                'employment_type' => EmploymentType::Contract,
                'location' => '大阪府大阪市（プロジェクト先）',
                'salary_range' => '月給 25万円〜38万円',
                'description' => '企業のIT環境を支えるサポート業務です。PCや業務システムに関する問い合わせ対応、アカウント設定、手順書の更新などを行います。経験やスキルに応じて、担当する業務を相談できます。',
                'requirements' => [
                    'PCの基本操作ができる方',
                    '相手の状況を聞き、分かりやすく説明できる方',
                    'ITサポートやヘルプデスクの経験者歓迎',
                ],
                'application_url' => 'https://example.com/apply/it-support-engineer',
                'application_closes_at' => now()->addDays(30),
                'status' => JobPostStatus::Published,
                'published_at' => now()->subDays(5),
            ],
        ];

        foreach ($jobs as $job) {
            JobPost::updateOrCreate(['slug' => $job['slug']], $job);
        }
    }
}
