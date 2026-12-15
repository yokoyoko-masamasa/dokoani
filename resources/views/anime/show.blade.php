<x-app-layout>
    <x-slot:title>{{ $animeTitle->title }}</x-slot:title>

    <div class="px-4 md:px-6 py-8">
        {{-- 検索バー共通コンポーネントを読み込む --}}
        <x-search-bar />
    </div>

    <section class="px-4 md:px-6 pb-8 flex flex-col md:flex-row gap-6">
        <div class="shrink-0 p-6 rounded-md bg-gray-300 md:p-0 md:bg-transparent">
            {{-- ポスター画像が無い作品は「No Image」と表示する --}}
            @if ($animeTitle->poster_image_url)
                <img src="{{ $animeTitle->poster_image_url }}" alt="{{ $animeTitle->title }}" class="mx-auto w-48 aspect-[2/3] object-cover rounded-md bg-gray-200">
            @else
                <div class="mx-auto w-48 aspect-[2/3] rounded-md bg-gray-200 flex items-center justify-center text-gray-500">
                    No Image
                </div>
            @endif
        </div>

        <div class="md:flex-1 min-w-0">
            <h1 class="text-xl font-bold text-gray-800 text-pretty">{{ $animeTitle->title }}</h1>

            {{-- メール認証済みのログインユーザーだけにボタンを出す --}}
            @auth
                @if (auth()->user()->hasVerifiedEmail())
                    @php
                        // 追加済みなら濃い青、未追加なら白（枠線は同じ太さでそろえる）
                        $wantClass = $listStatus === \App\Enums\ListStatus::Want
                            ? 'bg-primary-dark text-white border border-primary-dark'
                            : 'bg-white text-gray-800 border border-gray-300';
                        $watchedClass = $listStatus === \App\Enums\ListStatus::Watched
                            ? 'bg-primary-dark text-white border border-primary-dark'
                            : 'bg-white text-gray-800 border border-gray-300';
                    @endphp

                    <div class="mt-4 flex gap-2">
                        {{-- 見たい: 追加済みなら削除(DELETE)、それ以外は want で更新(PUT) --}}
                        @if ($listStatus === \App\Enums\ListStatus::Want)
                            <form method="POST" action="{{ route('list.destroy', $animeTitle) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-2 min-h-11 px-4 py-2 rounded-md text-sm {{ $wantClass }}">
                                    {{-- しおりのアイコン --}}
                                    <x-heroicon-o-bookmark class="w-5 h-5 shrink-0" aria-hidden="true" />
                                    見たい
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('list.update', $animeTitle) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="want">
                                <button type="submit" class="inline-flex items-center gap-2 min-h-11 px-4 py-2 rounded-md text-sm {{ $wantClass }}">
                                    {{-- しおりのアイコン --}}
                                    <x-heroicon-o-bookmark class="w-5 h-5 shrink-0" aria-hidden="true" />
                                    見たい
                                </button>
                            </form>
                        @endif

                        {{-- 視聴済み: 追加済みなら削除(DELETE)、それ以外は watched で更新(PUT) --}}
                        @if ($listStatus === \App\Enums\ListStatus::Watched)
                            <form method="POST" action="{{ route('list.destroy', $animeTitle) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-2 min-h-11 px-4 py-2 rounded-md text-sm {{ $watchedClass }}">
                                    {{-- チェック丸のアイコン --}}
                                    <x-heroicon-o-check-circle class="w-5 h-5 shrink-0" aria-hidden="true" />
                                    視聴済み
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('list.update', $animeTitle) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="watched">
                                <button type="submit" class="inline-flex items-center gap-2 min-h-11 px-4 py-2 rounded-md text-sm {{ $watchedClass }}">
                                    {{-- チェック丸のアイコン --}}
                                    <x-heroicon-o-check-circle class="w-5 h-5 shrink-0" aria-hidden="true" />
                                    視聴済み
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            @endauth

            <section id="services" class="mt-6">
                <x-section-heading>配信サービス</x-section-heading>

                {{-- 配信サービスが1件も無い場合はメッセージだけ表示する --}}
                @if ($logos->isEmpty())
                    <p class="mt-2 text-sm text-gray-500">配信サービスなし</p>
                @else
                    @php
                        $chipBase = 'inline-flex items-center min-h-8 px-3 rounded-full text-sm hover:brightness-90 focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2';
                        $chipOn = 'bg-primary-dark text-white border border-primary-dark';
                        $chipOff = 'bg-white text-gray-800 border border-gray-300';
                    @endphp
                    <div class="mt-3 flex flex-wrap gap-2">
                        {{-- 「すべて」は filter を外す。#services で配信サービスの位置へ戻る --}}
                        <a href="{{ route('anime.show', $animeTitle) }}#services" class="{{ $chipBase }} {{ $filter ? $chipOff : $chipOn }}">すべて</a>
                        @foreach ($filterLabels as $value => $label)
                            {{-- 区分を1つ付けた詳細画面の URL へ（選べるのは1つだけ） --}}
                            <a href="{{ route('anime.show', [$animeTitle, 'filter' => $value]) }}#services" class="{{ $chipBase }} {{ $filter === $value ? $chipOn : $chipOff }}">{{ $label }}</a>
                        @endforeach
                    </div>

                    {{-- 絞った結果が0件なら、区分名を入れた文言を出す --}}
                    @if ($shownLogos->isEmpty())
                        <p class="mt-3 text-sm text-gray-800">『{{ $filterLabels[$filter] }}』で配信しているサービスはありません。</p>
                    @else
                        {{-- 無料を選んだときだけ、一部の話だけ無料の作品も含むと添える --}}
                        @if ($filter === 'free')
                            <p class="mt-3 text-sm text-gray-800">※1話のみ・数話のみ無料の作品も含みます</p>
                        @endif
                        <div class="mt-3 flex flex-wrap gap-4">
                            @foreach ($shownLogos as $logo)
                                {{-- 別タブで開く。target="_blank"には安全対策としてrel属性を必ず付ける --}}
                                <a href="{{ $logo['service']->service_url }}" target="_blank" rel="noopener noreferrer">
                                    <img
                                        src="{{ $logo['service']->logo_image_url }}"
                                        alt="{{ $logo['service']->name }}"
                                        class="w-16 h-16 object-contain rounded border-4 {{ $logo['border_class'] }}"
                                    >
                                </a>
                            @endforeach
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </section>

    <section class="px-4 md:px-6 pb-8">
        <x-section-heading>あらすじ</x-section-heading>

        {{-- あらすじが無い作品は文言で代用する --}}
        @if ($animeTitle->synopsis)
            <p class="mt-2 text-base text-gray-800">{{ $animeTitle->synopsis }}</p>
        @else
            <p class="mt-2 text-base text-gray-500">あらすじ情報がありません</p>
        @endif

        {{-- 日時は UTC で保存。表示のときだけ日本時間の日付に変える --}}
        {{-- 列は NULL 不可だが、値が無いときは段落ごと出さない --}}
        @if ($animeTitle->last_synced_at)
            <p class="mt-6 text-sm text-gray-600">最終更新日：{{ \Illuminate\Support\Carbon::parse($animeTitle->last_synced_at)->timezone('Asia/Tokyo')->format('Y/m/d') }}（配信情報の同期には<span class="whitespace-nowrap">最大1週間程度</span>の遅延があります）</p>
        @endif
    </section>
</x-app-layout>
