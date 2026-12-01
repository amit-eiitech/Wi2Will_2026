<x-layouts.app title="Company Profile">
    @push('styles')
        @vite('resources/css/pages/company.css')
    @endpush

    <!-- PAGE HEADER -->
    <section class="relative pt-32 pb-20">
        <div class="w-full max-w-5xl mx-auto px-6">
            <h1 class="letter-reveal text-6xl font-bold">会社概要</h1>
            <h2 class="text-2xl mt-12 max-w-xl reveal-up">私たちウィズウィルについて、会社情報や事業内容をご紹介します。</h2>
        </div>
    </section>

    <!-- COMPANY PROFILE -->
    <section class="relative py-20 bg-brand-cream/50 bg-dotted">

        <img class="absolute w-[20vw] h-auto right-0 top-0 -translate-x-1/2 -translate-y-1/2 z-0 reveal-opacity" data-reveal-delay="0.3" src="{{ asset('images/office.png') }}" alt="">
        <img class="absolute w-[20vw] h-auto left-0 bottom-0 translate-x-[55%] translate-y-[0%] z-0 opacity-5" src="{{ asset('images/character.jpg') }}" alt="">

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

    @include('partials.cta')

</x-layouts.app>
