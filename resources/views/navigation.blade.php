@php
    /**
     * @bladestan-signature
     *
     * @var string|null $subject
     * @var mixed $send
     * @var Xammie\Mailbook\Data\MailableItem $current
     * @var mixed $currentLocale
     * @var string|null $send_to
     * @var array $locales
     * @var mixed $download
     * @var string $download_url
     */
@endphp
<div class="z-20 flex h-16 shrink-0 grow-0 items-stretch bg-[#151e2b]">
    <div class="flex flex-1 items-stretch justify-between">
        <div class="flex flex-col justify-center px-5 py-1">
            <div class="text-xs font-bold tracking-wide uppercase">Subject</div>
            <div class="text-xl">{{ $subject }}</div>
        </div>
        <div class="hidden gap-2 sm:flex">
            @if ($download)
                <x-mailbook::action-button :href="$download_url" label="Download" description="Download mail">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="h-4 w-4 fill-current">
                        <path fill-rule="evenodd" d="M3.5 2A1.5 1.5 0 0 0 2 3.5v9A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5v-7A1.5 1.5 0 0 0 12.5 4H9.621a1.5 1.5 0 0 1-1.06-.44L7.439 2.44A1.5 1.5 0 0 0 6.38 2H3.5Zm5.25 4.75a.75.75 0 0 0-1.5 0v2.69l-.72-.72a.75.75 0 0 0-1.06 1.06l2 2a.75.75 0 0 0 1.06 0l2-2a.75.75 0 1 0-1.06-1.06l-.72.72V6.75Z" clip-rule="evenodd" />
                    </svg>
                </x-mailbook::action-button>
            @endif
            @if ($send)
                <x-mailbook::action-button
                    :href="route('mailbook.send', ['class' => $current->class(), 'variant' => $current->currentVariant()?->slug, 'locale' => $currentLocale])"
                    label="Send"
                    :description="'Send to '.$send_to"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="h-4 w-4 fill-current">
                        <path d="M498.1 5.6c10.1 7 15.4 19.1 13.5 31.2l-64 416c-1.5 9.7-7.4 18.2-16 23s-18.9 5.4-28 1.6L284 427.7l-68.5 74.1c-8.9 9.7-22.9 12.9-35.2 8.1S160 493.2 160 480V396.4c0-4 1.5-7.8 4.2-10.7L331.8 202.8c5.8-6.3 5.6-16-.4-22s-15.7-6.4-22-.7L106 360.8 17.7 316.6C7.1 311.3 .3 300.7 0 288.9s5.9-22.8 16.1-28.7l448-256c10.7-6.1 23.9-5.5 34 1.4z" />
                    </svg>
                </x-mailbook::action-button>
            @endif
            @if ($locales)
                <div class="flex flex-col justify-center gap-1 p-2">
                    <label for="locale" class="px-2 text-xs font-bold tracking-wide uppercase">Locale</label>
                    <select id="locale" name="locale" class="rounded-lg bg-[#475569] p-1 text-sm text-white">
                        @foreach ($locales as $key => $locale)
                            <option value="{{ $key }}" @selected($currentLocale == $key)>{{ $locale }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>
    </div>
</div>
