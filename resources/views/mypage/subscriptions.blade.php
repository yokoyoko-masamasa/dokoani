<x-app-layout>
    <x-slot:title>契約状況</x-slot:title>

    <div class="px-4 md:px-6 py-8">
        {{-- 検索バー共通コンポーネントを読み込む --}}
        <x-search-bar />
    </div>

    {{-- マイページのタブ共通コンポーネントを読み込む --}}
    <x-mypage-tabs />

    <section class="px-4 md:px-6 py-8">
        <h1 class="mb-4 text-2xl font-bold text-gray-800">契約状況</h1>

        {{-- 契約中サービスを1行ずつ並べ、無ければ0件の文言を出す --}}
        @forelse ($services as $row)
            <div class="border-b border-gray-200">
                {{-- 行の全体を、このサービスで絞り込んだ見たいリストへのリンクにする --}}
                <a href="{{ route('mypage.want', ['services' => [$row->id]]) }}" class="flex items-center gap-4 -mx-2 px-2 py-4 rounded-md hover:bg-gray-200 focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                    {{-- ロゴが無いサービスは画像を出さず、名前だけ表示する --}}
                    @if ($row->logo_image_url)
                        {{-- 横に名前の文字があるので alt は空（読み上げの重複を防ぐ） --}}
                        <img src="{{ $row->logo_image_url }}" alt="" class="w-12 h-12 shrink-0 rounded-md bg-gray-200 object-cover">
                    @endif

                    <div class="flex-1">
                        <p class="text-sm font-bold text-gray-800">{{ $row->name }}</p>
                        <p class="mt-1 text-sm text-gray-800">月額 {{ number_format($row->price) }}円</p>
                    </div>

                    <p class="shrink-0 text-sm text-gray-800">視聴可能 {{ $row->watchable_count }}本</p>
                </a>
            </div>
        @empty
            <p class="text-center text-gray-800">契約中のサービスがありません</p>
        @endforelse
        
        {{-- 契約中のどれでも見放題でない、見たい作品の本数 --}}
        <p class="mt-4 text-sm text-gray-800">どのサブスクでも見られない作品：{{ $unwatchableCount }}本</p>
    </section>
</x-app-layout>
