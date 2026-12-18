<!-- ================== -->
<!-- WI2WILL IN FIGURES -->
<!-- ================== -->
<section class="relative py-20">
    <div class="mx-auto w-full max-w-6xl px-6">
        <div class="flex justify-center">
            <div>
                <div class="eyebrow">wi2will in figures</div>
                <h2 class="h2 letter-reveal">数字で分かるウィズウイル</h2>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-12 mt-12 recruit-chart-reveal">
            <!-- Men vs Women -->
            <div class="p-8">
                <x-donut-chart heading="男女比" :items="[
                    ['label' => '男性', 'value' => 74.2, 'color' => '#FF751F'],
                    ['label' => '女性', 'value' => 25.8, 'color' => '#FAD68F'],
                    //
                ]" />
            </div>

            <!-- Dog vs Cat -->
            <div class="p-8">
                <x-donut-chart heading="犬派・猫派" :items="[
                    ['label' => '犬派', 'value' => 69, 'color' => '#FF751F'],
                    ['label' => '猫派', 'value' => 31, 'color' => '#FAD68F'],
                    //
                ]" />
            </div>

            <!-- Morning vs Night -->
            <div class="p-8">
                <x-donut-chart heading="朝型・夜型" :items="[
                    ['label' => '朝型', 'value' => 34, 'color' => '#FF751F'],
                    ['label' => '夜型', 'value' => 66, 'color' => '#FAD68F'],
                    //
                ]" />
            </div>

            <!-- Indoor vs Outdoor -->
            <div class="p-8 ">
                <x-donut-chart heading="過ごし方" :items="[
                    ['label' => 'インドア', 'value' => 59, 'color' => '#FF751F'],
                    ['label' => 'アウトドア', 'value' => 41, 'color' => '#FAD68F'],
                    //
                ]" />
            </div>

            <!-- Average age -->
            <div class="p-8 ">
                <x-donut-chart heading="過ごし方" :items="[
                    ['label' => '20代', 'value' => 33.3, 'color' => '#FF751F'],
                    ['label' => '30代', 'value' => 43.3, 'color' => '#F79E3F'],
                    ['label' => '40代', 'value' => 20.0, 'color' => '#FAD68F'],
                    ['label' => '50代', 'value' => 3.3, 'color' => '#FFF0D6'],
                    //
                ]" centerLabel="平均年齢" centerValue="33.1歳" />
            </div>

            <!-- Average overtime -->
            <div class="p-8">
                <x-donut-chart heading="残業時間の内訳" :items="[
                    ['label' => '1時間', 'value' => 33.3, 'color' => '#FF751F'],
                    ['label' => '2時間', 'value' => 33.3, 'color' => '#F79E3F'],
                    ['label' => '3時間', 'value' => 33.4, 'color' => '#FAD68F'],
                    //
                ]" centerLabel="平均残業時間" centerValue="2時間" />
            </div>
        </div>
    </div>
</section>
