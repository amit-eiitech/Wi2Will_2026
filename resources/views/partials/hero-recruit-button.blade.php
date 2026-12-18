<a href="{{ route('recruit') }}" class="relative flex size-42 xl:size-48 items-center justify-center">
    <img class="absolute inset-0 z-0 size-full" src="{{ asset('images/recruit-button.png') }}" alt="">

    <div class="relative z-1 flex flex-col items-center gap-2 text-brand-navy text-center leading-none">
        <span class="text-xs font-normal">求人情報を<br>お探しですか？</span>
        <span class="font-bold text-[18px]">空き状況確認</span>
        <x-lucide-external-link class="size-3.5 mt-2" />
    </div>
</a>
