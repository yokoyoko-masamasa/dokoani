<x-app-layout>
    <x-slot:title>ランク順変更</x-slot:title>

    <div class="px-4 md:px-6 py-8">
        {{-- 検索バー共通コンポーネントを読み込む --}}
        <x-search-bar />
    </div>

    {{-- マイページのタブ共通コンポーネントを読み込む --}}
    <x-mypage-tabs />

    <section class="px-4 md:px-6 py-8">
        <h1 class="mb-4 text-2xl font-bold text-gray-800">ランク順変更</h1>

        <p class="mb-2 text-sm text-gray-600">矢印ボタンで順番を入れ替えて、「完了」を押すと保存されます。「キャンセル」を押すと元に戻ります。</p>

        {{-- 並び順を保存するPUT。@csrf は不正な送信を防ぐ合言葉 --}}
        <form method="POST" action="{{ route('mypage.want.order') }}">
            @csrf
            @method('PUT')

            {{-- 行の入れ替えは resources/js/want-sort.js が行う --}}
            <ol id="want-sort-list">
                {{-- 作品があれば1行ずつ並べ、無ければ0件の文言を出す --}}
                @forelse ($lists as $list)
                    @php($anime = $list->animeTitle)
                    <li class="flex items-center gap-4 py-4 border-b border-gray-200">
                        <span data-rank class="w-5 shrink-0 text-center text-sm font-bold text-gray-600">{{ $loop->iteration }}</span>

                        {{-- ポスター画像が無い作品は「No Image」と表示する --}}
                        @if ($anime->poster_image_url)
                            <img src="{{ $anime->poster_image_url }}" alt="" class="w-12 shrink-0 aspect-[2/3] object-cover rounded-md bg-gray-200">
                        @else
                            <div class="w-12 shrink-0 aspect-[2/3] rounded-md bg-gray-200 flex items-center justify-center text-center text-xs text-gray-500">
                                No Image
                            </div>
                        @endif

                        <span class="flex-1 text-sm font-bold text-gray-800 text-pretty">{{ $anime->title }}</span>

                        {{-- 行の並び順のまま作品IDを送る --}}
                        <input type="hidden" name="order[]" value="{{ $list->anime_title_id }}">

                        <div class="flex flex-col gap-2 shrink-0">
                            {{-- 先頭の行の上ボタンは、場所を残して隠し、押せなくする --}}
                            <button type="button" data-move="up" aria-label="「{{ $anime->title }}」を1つ上へ" class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-white text-gray-800 border border-gray-300 focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 {{ $loop->first ? 'invisible' : '' }}" @disabled($loop->first)>
                                {{-- 上向き矢印のアイコン --}}
                                <x-heroicon-o-arrow-up class="w-5 h-5" aria-hidden="true" />
                            </button>
                            {{-- 最後の行の下ボタンは、場所を残して隠し、押せなくする --}}
                            <button type="button" data-move="down" aria-label="「{{ $anime->title }}」を1つ下へ" class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-white text-gray-800 border border-gray-300 focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 {{ $loop->last ? 'invisible' : '' }}" @disabled($loop->last)>
                                {{-- 下向き矢印のアイコン --}}
                                <x-heroicon-o-arrow-down class="w-5 h-5" aria-hidden="true" />
                            </button>
                        </div>
                    </li>
                @empty
                    <li class="text-center text-gray-800">見たいリストに作品がありません</li>
                @endforelse
            </ol>

            <div class="mt-6 flex gap-4">
                <button type="submit" class="flex-1 min-h-11 px-4 py-2 rounded-md text-sm font-bold bg-primary-dark text-white border border-primary-dark hover:brightness-90">完了</button>
                {{-- キャンセルは何も送らず、見たいリストへ戻るだけ --}}
                <a href="{{ route('mypage.want') }}" class="flex-1 flex items-center justify-center min-h-11 px-4 py-2 rounded-md text-sm bg-white text-gray-800 border border-gray-300">キャンセル</a>
            </div>
        </form>
    </section>
</x-app-layout>
