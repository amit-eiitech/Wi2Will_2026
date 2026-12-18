<div>
    @if (session()->has('contact-form-success'))
        <p class="mb-6 rounded-lg bg-green-100 p-4 text-green-800" role="status">
            {{ session('contact-form-success') }}
        </p>
    @endif

    <form class="contact-form" wire:submit="submit">
        <div class="grid grid-cols-2 gap-x-6 space-y-6">
            <div class="col-span-full">
                <label for="name">名前<span class="required">[必須]</span></label>
                <input type="text" name="name" id="name" wire:model="name" autocomplete="name" maxlength="255" required>
                @error('name')
                    <span class="mt-1 block text-sm text-red-700">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-span-full">
                <label for="company">会社</label>
                <input type="text" name="company" id="company" wire:model="company" autocomplete="organization" maxlength="255">
                @error('company')
                    <span class="mt-1 block text-sm text-red-700">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="email">電子メール<span class="required">[必須]</span></label>
                <input type="email" name="email" id="email" wire:model="email" autocomplete="email" maxlength="254" required>
                @error('email')
                    <span class="mt-1 block text-sm text-red-700">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="phone">電話番号</label>
                <input type="tel" name="phone" id="phone" wire:model="phone" autocomplete="tel" maxlength="30">
                @error('phone')
                    <span class="mt-1 block text-sm text-red-700">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-span-full">
                <label for="message">お問い合わせ内容<span class="required">[必須]</span></label>
                <textarea name="message" id="message" wire:model="message" rows="7" maxlength="5000" required></textarea>
                @error('message')
                    <span class="mt-1 block text-sm text-red-700">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="mt-10 flex justify-end">
            <button type="submit" class="btn-primary-orange" wire:loading.attr="disabled" wire:target="submit">
                <span wire:loading.remove wire:target="submit">送信</span>
                <span wire:loading wire:target="submit">送信中...</span>
                <span class="icon" aria-hidden="true">
                    <x-lucide-arrow-right />
                </span>
            </button>
        </div>
    </form>
</div>
