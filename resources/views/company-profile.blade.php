<x-layouts.app title="Company Profile">
    @push('styles')
        @vite('resources/css/pages/company.css')
    @endpush

    <!-- =========== -->
    <!-- PAGE HEADER -->
    <!-- =========== -->
    <section class="relative pt-36 pb-32 overflow-hidden bg-white">
        <div class="absolute top-0 bottom-0 right-0">
            <img class="h-full object-contain object-right scale-150" src="{{ asset('images/office-building.webp') }}" alt="">
        </div>
        <div class="absolute top-0 bottom-0 right-0">
            <img class="w-full h-full object-cover" src="{{ asset('images/page-header-company.png') }}" alt="">
        </div>

        <div class="relative mx-auto flex min-h-[40vh] w-full max-w-7xl flex-col items-center gap-8 px-6 lg:flex-row lg:gap-12">
            <div class="w-full lg:w-1/2">
                <h1 class="letter-reveal h1 mb-12">会社概要</h1>
            </div>
        </div>
    </section>

    <!-- =============== -->
    <!-- COMPANY PROFILE -->
    <!-- =============== -->
    <section class="relative py-20 bg-orange-50">
        <div class="relative w-full max-w-5xl mx-auto px-6">
            <table class="company-table w-full" data-reveal-delay="0.3">
                <tbody class="reveal-up-stagger">
                    <tr>
                        <th>会社名</th>
                        <td>株式会社ウィズウィル</td>
                    </tr>
                    <tr>
                        <th>所在地</th>
                        <td>
                            〒550-0005<br>
                            大阪市西区西本町3-1-43<br>
                            西本町ソーラービル701号B
                        </td>
                    </tr>
                    <tr>
                        <th>電話番号</th>
                        <td>06-4256-5245</td>
                    </tr>
                    <tr>
                        <th>設立</th>
                        <td>令和1年10月</td>
                    </tr>
                    <tr>
                        <th>資本金</th>
                        <td>2,000万円</td>
                    </tr>
                    <tr>
                        <th>代表取締役</th>
                        <td>髙橋 裕之</td>
                    </tr>
                    <tr>
                        <th>事業内容</th>
                        <td>
                            人材派遣・人材支援事業<br>
                            モバイル事業<br>
                            プロモーション事業<br>
                            研修事業<br>
                            エンジニア事業
                        </td>
                    </tr>
                    <tr>
                        <th>許可番号</th>
                        <td>派 27-304605</td>
                    </tr>
                    <tr>
                        <th>主要取引先</th>
                        <td>
                            株式会社NTTドコモ<br>
                            コネクシオ株式会社<br>
                            MXモバイリング株式会社
                        </td>
                    </tr>
                    <tr>
                        <th>主要取引金融機関</th>
                        <td>大阪信用金庫</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    @include('partials.cta-old', ['videoUrl' => 'https://www.pexels.com/download/video/8102827/'])

</x-layouts.app>
