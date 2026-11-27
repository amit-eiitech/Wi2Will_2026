<x-layouts.app title="Home">
    @push('styles')
        @vite('resources/css/pages/philosophy.css')
    @endpush

    <section class="py-32 mt-32 bg-gray-200">
        <div class="w-full max-w-7xl mx-auto">
            <h1 class="text-white text-6xl">理念</h1>
        </div>
    </section>

    <section class="pt-32">
        <div class="w-full max-w-7xl mx-auto flex">
            <div class="w-1/2">
                <h2 class="text-4xl leading-tight">私たちは、今後も信頼され、選ばれ続ける存在であり続けることを目指しています。</h2>
                <p class="leading-relaxed mt-12">The core philosophy of our company is to stay ahead in terms of service provided with advanced training and best employee recruritment frro our clients.</p>
            </div>

            <div class="w-1/2 flex justify-center">
                <div class="grid grid-cols-2 gap-2">
                    <div class="size-42 bg-amber-500 rounded rounded-tl-3xl"></div>
                    <div class="size-42 bg-orange-500 rounded rounded-tl-3xl"></div>
                    <div class="size-42 bg-yellow-400 rounded rounded-tl-3xl"></div>
                    <div class="size-42 bg-brand-cream rounded rounded-tl-3xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- PHILOSOPHY -->
    <section class="philosophy-section">
        <div class="philosophy-container mx-auto">
            <div class="philosophy-row">
                <div class="philosophy-content">
                    <h3 class="philosophy-title mb-6">NEW</h3>
                    <h4 class="philosophy-subtitle mb-8">変化を受け入れ、新しい可能性を創り出す。</h4>
                    <p class="philosophy-copy mb-4">私たちは、新しいことに挑戦する勇気が、進歩の始まりだと考えています。</p>
                    <p class="philosophy-copy">変化を恐れず、新しいアイデアを探求し、既成概念にとらわれない発想で、より良い価値の創造を目指し続けます。</p>
                </div>
                <div class="philosophy-media">
                    <img class="philosophy-image" src="https://media.istockphoto.com/id/1438046959/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E3%81%BF%E3%82%93%E3%81%AA%E3%81%A7%E4%BB%B2%E8%89%AF%E3%81%8F%E5%83%8D%E3%81%8F%E3%83%99%E3%83%B3%E3%83%81%E3%83%A3%E3%83%BC%E4%BC%81%E6%A5%AD%E3%81%AE%E3%82%AA%E3%83%95%E3%82%A3%E3%82%B9.jpg?s=2048x2048&w=is&k=20&c=vTpTYJUEIXIyePRLkrMoC2BTUlxWtYv3B5FPTO8_unw=" alt="">
                </div>
            </div>

            <div class="philosophy-row">
                <div class="philosophy-content">
                    <h3 class="philosophy-title mb-6">NIFTY</h3>
                    <h4 class="philosophy-subtitle mb-4">賢い発想で、確かな成果を。</h4>
                    <p class="philosophy-copy mb-4">素晴らしい仕事とは、ただ一生懸命に働くことではなく、より賢く、より効果的に取り組むことから生まれると考えています。</p>
                    <p class="philosophy-copy">創造力と経験、そして細部へのこだわりを大切にし、本当に価値のある成果をお届けします。</p>
                </div>
                <div class="philosophy-media">
                    <img class="philosophy-image" src="https://media.istockphoto.com/id/2268375017/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E3%82%AA%E3%83%95%E3%82%A3%E3%82%B9%E3%81%A7%E5%85%B1%E3%81%AB%E6%88%90%E5%8A%9F%E3%82%92%E7%A5%9D%E3%81%86%E5%A5%B3%E6%80%A7%E3%81%9F%E3%81%A1.jpg?s=2048x2048&w=is&k=20&c=qcT2rBpf84ZshX3Q-jqdRRUj2i9WWhmj5KHWYrkFyWI=" alt="">
                </div>
            </div>

            <div class="philosophy-row">
                <div class="philosophy-content">
                    <h3 class="philosophy-title mb-6">NEXUS</h3>
                    <h4 class="philosophy-subtitle mb-4">人と人をつなぎ、ともに成長する。</h4>
                    <p class="philosophy-copy mb-4">私たちのすべての活動の中心には、いつも「人」がいます。</p>
                    <p class="philosophy-copy">お客様、パートナー、そして仲間との一つひとつのつながりを大切にし、信頼と尊重を基盤とした、互いに成長できる関係を築いていきます。</p>
                </div>
                <div class="philosophy-media">
                    <img class="philosophy-image" src="https://media.istockphoto.com/id/2151094994/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E3%82%B9%E3%83%BC%E3%83%84%E3%82%92%E7%9D%80%E3%81%9F%E7%94%B7%E5%A5%B3.jpg?s=2048x2048&w=is&k=20&c=lqSpqbuaFpMMLjsy53FFZavnrQPeSG1i3PbEQ1X2Z7g=" alt="">
                </div>
            </div>

            <div class="philosophy-row">
                <div class="philosophy-content">
                    <h3 class="philosophy-title mb-6">NEVER</h3>
                    <h4 class="philosophy-subtitle mb-4">決して妥協せず、前進し続ける。</h4>
                    <p class="philosophy-copy mb-4">私たちは、現状に満足することなく、常により良いものを追求します。</p>
                    <p class="philosophy-copy"> 困難に直面しても、正しい道を見つける努力を惜しまず、責任を持って最後までやり遂げます。</p>
                </div>
                <div class="philosophy-media">
                    <img class="philosophy-image" src="https://media.istockphoto.com/id/2234460457/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E6%B4%97%E7%B7%B4%E3%81%95%E3%82%8C%E3%81%9F%E3%82%A2%E3%82%B8%E3%82%A2%E7%B3%BB%E3%83%9E%E3%83%AC%E3%83%BC%E3%82%B7%E3%82%A2%E4%BA%BA%E5%AE%9F%E6%A5%AD%E5%AE%B6%E3%81%AE%E8%82%96%E5%83%8F%E7%94%BB.jpg?s=2048x2048&w=is&k=20&c=PJLWjYBTd8I1R7dHtj7icTsWxyG71Qd2Ki_r1EWhrqk=" alt="">
                </div>
            </div>

            <div class="philosophy-row">
                <div class="philosophy-content">
                    <h3 class="philosophy-title mb-6">NECESSARY</h3>
                    <h4 class="philosophy-subtitle mb-4">誰かの成功に欠かせない存在へ。</h4>
                    <p class="philosophy-copy mb-4">私たちが目指すのは、単なるサービス提供者ではありません。</p>
                    <p class="philosophy-copy">お客様から信頼され、安心して頼っていただけるパートナーとして、ともに価値を生み出し、成長を支え続ける存在でありたいと考えています。</p>
                </div>
                <div class="philosophy-media">
                    <img class="philosophy-image" src="https://media.istockphoto.com/id/860887548/ja/%E3%82%B9%E3%83%88%E3%83%83%E3%82%AF%E3%83%95%E3%82%A9%E3%83%88/%E8%8B%A5%E3%81%84%E6%97%A5%E6%9C%AC%E5%A5%B3%E6%80%A7%E3%83%93%E3%82%B8%E3%83%8D%E3%82%B9-%E3%83%AA%E3%83%BC%E3%83%80%E3%83%BC%E3%81%A8%E5%BD%BC%E5%A5%B3%E3%81%AE%E3%83%81%E3%83%BC%E3%83%A0.jpg?s=2048x2048&w=is&k=20&c=yOqRrRMQNTr-ObAV-13DlXQ7pawHe69_cRzXJ5LiNO8=" alt="">
                </div>
            </div>
        </div>
    </section>
    @push('scripts')
        @vite('resources/js/pages/philosophy.js')
    @endpush
</x-layouts.app>
