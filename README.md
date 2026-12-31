# ドコアニ

契約中の動画サブスクで、見たいアニメが今すぐ見られるかがわかるWebアプリです。

[![CI](https://github.com/yokoyoko-masamasa/dokoani/actions/workflows/ci.yml/badge.svg)](https://github.com/yokoyoko-masamasa/dokoani/actions/workflows/ci.yml)

**公開版**: <https://dokoani.fly.dev>（[公開版で使える範囲と注意](#公開版について)）

<img src="docs/images/05-search-pc.png" width="800" alt="PC幅（1280px）の「ガンダム」の検索結果画面（13件）。作品のポスター・作品名・配信サービスのロゴが5列で並んでいる">

## 目次

- [概要](#概要)
- [主な機能](#主な機能)
- [工夫した点](#工夫した点)
- [技術スタック](#技術スタック)
- [構成図](#構成図)
- [ER図](#er図)
- [テストとCI](#テストとci)

## 概要

### 制作背景

動画のサブスクを複数契約していると、見たいアニメがどこで見られるかを調べるために、アプリを1つずつ開いて検索することになります。見つかってもレンタル（追加料金）だったり、どこにも無かったりします。
ドコアニは、作品を1回検索するだけで配信中のサービスがわかり、自分の契約で見放題かどうかまで一目でわかるようにしました。

### 想定ユーザー

- 動画のサブスクを複数契約していて、アニメをよく見る人
- 見たい作品をためておき、今の契約で見られるものから見たい人
- 契約中のサブスクが見たい作品にどれだけ役立っているかを知り、契約を続けるかを決めたい人

### 使い方

1. **サブスクを登録する**: 会員登録の後、マイページの設定で、契約中のサービスと月額料金のプランを選びます。
2. **作品を検索する**: 作品名の一部を入れると、入力の途中で候補が出ます。
3. **自分の契約で見られるかを確かめる**: 作品の詳細画面で、契約中で見放題のサービスは緑、契約中でもレンタルが必要なサービスはオレンジの枠で表示されます。気になる作品は見たいリストに追加できます。

- 会員登録しなくても、検索と作品の詳細は見られます。
- 対応している配信サービスは、Netflix・Amazon Prime Video・U-NEXT・Disney+・Hulu・FODの6つです。
- 作品と配信の情報は、TMDBから日本のアニメ（テレビ作品）を人気順に取り込んでいます。画面を作るときは取り込み済みの情報だけを使い、ポスターとロゴの画像はブラウザがTMDBの画像サーバーから読み込みます。

### 公開版について

<https://dokoani.fly.dev> で公開しています。

- **使える範囲**: 検索と作品の詳細は、会員登録なしで使えます。会員登録すると、マイページの機能（見たいリスト・サブスクの登録など）も使えます。登録せずに試したい方には、デモ用アカウントを用意しています。ログイン情報は公開せず、必要な方に個別にお渡ししています。公開版はメールを送らないため、パスワードを忘れたときの再設定は使えません。ログイン中のパスワード変更は使えます。
- **最初の表示**: しばらくアクセスが無いと、サーバーが止まります。最初の表示でエラー（502）が出たら、再読み込みしてください。
- **作品データ**: 手動で取り込んだ約200作品です。取り込みと配信情報の更新を行うコマンドは用意していますが、公開版では定期実行の仕組みを動かしていないため、自動では更新されません。配信情報は取り込んだ日のままです。作品の詳細画面にある「最大1週間程度の遅延があります」という表示は、公開版には当てはまりません。

## 主な機能

### 探す

<table>
  <tr>
    <th>トップ</th>
    <th>検索結果</th>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center"><img src="docs/images/01-top.png" width="250" alt="スマホ幅のトップ画面。中央揃えのキャッチコピー「そのアニメ、契約中のサブスクで見られる？」と説明文、検索バーの下に、人気のアニメのポスターが2列で並んでいる"></td>
    <td width="50%" valign="top" align="center"><img src="docs/images/02-search.png" width="250" alt="スマホ幅の「ガンダム」の検索結果画面（13件）。作品のポスター・作品名・配信サービスのロゴが2列で並んでいる"></td>
  </tr>
  <tr>
    <td valign="top">作品名で検索できます。人気のアニメも並びます。</td>
    <td valign="top">作品名の一部で探せます。ロゴを押すと、そのサービスのサイトが開きます。</td>
  </tr>
</table>

- **検索候補**: 正式な作品名を覚えていなくても、作品名の一部を入れると、入力の途中で候補が最大5件出ます。候補を押すと詳細画面へ移ります。
- **人気のアニメ**: 何を見るか決まっていないときは、トップに出る人気のアニメ12作品から選べます。
- **配信サービスへのリンク**: 検索結果（20件ずつ）に配信中サービスのロゴが出ます。ロゴを押すとそのサービスのサイトが別のタブで開くので、検索結果からすぐに見に行けます。

### 確かめる

<table>
  <tr>
    <th>作品詳細</th>
    <th>作品詳細（レンタルで絞り込み）</th>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center"><img src="docs/images/03-detail.png" width="250" alt="スマホ幅の「オーバーロード」の作品詳細画面。灰色の帯の中央にポスターがあり、その下に作品名、「見たい」「視聴済み」のボタン、配信状況の絞り込みボタン（すべて・サブスクリプション・無料・レンタル・契約外。「すべて」が選択中）、配信サービスのロゴ6つが並ぶ。NetflixとU-NEXTは緑、Amazon Prime Videoはオレンジ、Disney+・Hulu・FODはグレーの枠"></td>
    <td width="50%" valign="top" align="center"><img src="docs/images/06-detail-rental.png" width="250" alt="スマホ幅の「オーバーロード」の作品詳細画面で「レンタル」を選んだところ。灰色の帯の中央にポスターがあり、その下に作品名、「見たい」「視聴済み」のボタン、配信状況の絞り込みボタンが並ぶ。「レンタル」が選ばれ、Amazon Prime Videoのロゴ1つがオレンジの枠で出ている。その下に「あらすじ」がある"></td>
  </tr>
  <tr>
    <td valign="top">自分の契約で見放題か（緑）、レンタルが必要か（オレンジ）が一目でわかります。</td>
    <td valign="top">「レンタル」を選ぶと、レンタルで見られるサービスだけが出ます。</td>
  </tr>
</table>

- **枠の色**: 契約中のサービスで見放題か、追加料金がかかるかがわかるよう、詳細画面で配信サービスのロゴを枠の色で分けます（契約中で見放題は緑、契約中でもレンタルはオレンジ、契約外はグレー）。
- **配信状況の絞り込み**: 無料で見られるか、レンタルならどこかを知りたいときは、配信状況で絞り込めます（すべて／サブスクリプション／無料／レンタル／契約外。契約外はログイン中だけ）。
- **最終更新日**: 配信情報がいつのものかわかるよう、詳細画面に配信情報の最終更新日を出します。

### 見たいリスト

<table>
  <tr>
    <th>見たいリスト</th>
    <th>見たいリストの並び替え</th>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center"><img src="docs/images/07-want-list.png" width="250" alt="スマホ幅の見たいリスト画面。「ランク順変更」のボタンと、契約中サービスの絞り込みボタン（すべて・Amazon Prime Video・Netflix・U-NEXT）の下に、順位つきで作品が並ぶ。1位の「キラッとプリ☆チャン」は「配信サービスなし」、2位の「サイバーパンク: エッジランナーズ」にはNetflixのロゴがあり、行ごとに「視聴済みにする」「削除」のボタンがある"></td>
    <td width="50%" valign="top" align="center"><img src="docs/images/08-want-sort.png" width="250" alt="スマホ幅のランク順変更画面。説明文の下に、1位から3位の作品が順位の番号・小さなポスター・作品名と矢印ボタンで並ぶ。1位は下向きだけ、2位と3位は上下の矢印ボタンがある"></td>
  </tr>
  <tr>
    <td valign="top">見たい作品が順位つきで並びます。契約中のサービスで絞り込めます。</td>
    <td valign="top">矢印ボタンで順番を入れ替え、「完了」で保存します。</td>
  </tr>
</table>

- **見たいリストと視聴済みリスト**: 見たい作品を忘れないよう、見たいリストと視聴済みリストに追加できます。視聴済みへの切り替え、見たいリストへの差し戻し、削除もできます。
- **契約中のサービスでの絞り込み**: 見たい作品のうち、今の契約で見られるものだけを知りたいときは、契約中のサービス（複数選べる）の見放題で絞り込めます。
- **並び替え**: 見る順番を決められるよう、並び替え画面の矢印ボタンで見たいリストの順番を入れ替えられます。

### サブスク

<table>
  <tr>
    <th>契約状況</th>
    <th>サブスクの追加（料金プランの選択）</th>
  </tr>
  <tr>
    <td width="50%" valign="top" align="center"><img src="docs/images/04-subscriptions.png" width="250" alt="スマホ幅の契約状況画面。Amazon Prime Video・Netflix・U-NEXTの3つについて、月額料金と視聴可能な本数が並び、その下に「どのサブスクでも見られない作品：1本」がある"></td>
    <td width="50%" valign="top" align="center"><img src="docs/images/09-subscription-add.png" width="250" alt="スマホ幅のFODのサブスク追加画面。料金の案内と注意の文の下に、料金プランのラジオボタン（広告付きライトコース 976円/月・スタンダードコース 1,320円/月・ポイントMAXコース 2,090円/月・その他（金額を入力））が並び、どれも未選択"></td>
  </tr>
  <tr>
    <td valign="top">契約中のサブスクが、見たいリストの作品にどれだけ対応しているかがわかります。</td>
    <td valign="top">料金はプランから選ぶだけです。選択肢にない金額は「その他」に入力できます。</td>
  </tr>
</table>

- **契約状況**: 契約中のサブスクが役立っているかがわかるよう、サービスごとの月額料金と、見たいリストのうち見放題で見られる本数、どのサブスクでも見られない本数を出します。サービスの行を押すと、そのサービスで絞り込んだ見たいリストへ移ります。
- **料金の選択**: 月額料金を調べて入力しなくても、サブスクの追加と料金の変更はプランから選ぶだけです。選択肢にない金額は「その他」に入力できます。

### アカウント

- **会員登録**: 名前・メールアドレス・パスワードを入力すると、すぐにマイページを使えます。
- **ログイン**: 登録したメールアドレスとパスワードでログインできます。
- **パスワードの変更と再設定**: パスワードを変えられます。忘れたときは、メールで再設定できます（公開版はメールを送らないため、再設定は使えません）。
- **退会**: 退会できます。退会すると、リストと契約の情報も消えます。

## 工夫した点

### 配信情報が古いまま・空のままにならない

- **課題**: 配信状況は変わります。取り直しの途中で通信に失敗すると、作品の配信情報が消えたままになるおそれがあります。
- **対策**: 毎週月曜 3:00（日本時間）に全作品を取り直します。作品ごとに「消して入れ直す」を1つのトランザクションにまとめ、失敗した作品は何も変えずに、次回に先に取り直します。公開版では、この定期実行を動かしていません（[公開版について](#公開版について)）。
- **結果**: 失敗しても前回の配信情報が残ります。詳細画面の最終更新日で、いつの情報かがわかります。（[要件定義書「外部API連携」](docs/requirements.md#外部api連携)）

### 契約中でも追加料金がかかる作品を見落とさない

- **課題**: TMDBでは、Amazonのレンタル・購入が、見放題とは別の枠（Amazon Video）で届きます。そのまま取り込むと、Amazonのレンタル作品が表示されません。
- **対策**: 取り込むときに、その枠をAmazon Prime Videoにまとめます。
- **結果**: Amazonを契約している人には、レンタルが必要な作品がオレンジの枠で見えます。（[決定事項（表の『Amazon の provider』の行）](docs/decisions.md#3-決定事項)）

### 不正な連続操作から、アカウントとメールを守る

- **課題**: パスワードの総当たり、会員登録の連続した申し込み（大量の登録）、パスワード再設定の連続した申し込み（メールの大量送信）を防ぐ必要があります。
- **対策**: 同じメールアドレスと接続元から15分以内にログインに5回失敗すると、15分ログインできなくします。会員登録と再設定の申し込みは1分に6回、検索候補は1分に60回までです。
- **結果**: パスワードを推測されにくくなります。会員登録の制限で大量の登録を、再設定の制限でメールの大量送信を防げます。（[要件定義書「セキュリティ」](docs/requirements.md#セキュリティ)）

### 月額料金は選ぶだけで登録できる

- **課題**: 月額料金を手で入力すると、調べる手間がかかり、打ち間違いも起きます。
- **対策**: 6つのサービスのプランと料金（2026-11-29 時点の目安）を設定ファイルにまとめ、ラジオボタンで選べるようにしました。保存する金額は、画面から送られた値ではなく、サーバー側の設定から引きます。選択肢にない金額は「その他」に入力できます。
- **結果**: 料金を調べずに登録でき、打ち間違いも起きません。（[決定事項（表の『月額料金の選択式』の行）](docs/decisions.md#3-決定事項)）

## 技術スタック

| 分類 | 技術 | バージョン |
|---|---|---|
| 言語 | PHP | 8.5 |
| フレームワーク | Laravel | 13.48.0 |
| 認証 | Laravel Breeze（Blade） | 2.4.2 |
| 画面 | Blade（サーバー描画） | Laravelに同梱 |
| 画面 | Tailwind CSS | 3.4.19 |
| 画面 | Alpine.js | 3.17.3 |
| 画面 | Vite | 8.3.5 |
| 画面 | Noto Sans JP（@fontsource/noto-sans-jp） | 5.3.1 |
| 画面 | Heroicons（blade-heroicons） | 2.7.0 |
| DB | PostgreSQL | 18 |
| 外部API | TMDB API | v3 |
| 公開環境 | Fly.io（アプリ） | — |
| 公開環境 | Neon（PostgreSQL） | 18 |
| 開発環境 | Laravel Sail（Docker） | 1.67.0 |
| 開発環境 | Mailpit | — |
| テスト | PHPUnit | 12.5.35 |
| テスト | Laravel Pint | 1.33.0 |
| CI | GitHub Actions | — |

作品と配信の情報はTMDBとJustWatchから取得しています。

This product uses the TMDB API but is not endorsed or certified by TMDB.

## 構成図

### 公開版

```mermaid
flowchart TB
    browser["ブラウザ"]
    dev["開発者のPC"]

    subgraph tmdbgroup["TMDB（外部サービス）"]
        tmdbimg["TMDB画像サーバー<br>（image.tmdb.org）"]
        tmdb["TMDB API"]
    end

    subgraph fly["Fly.io"]
        proxy["入口の中継サーバー<br>HTTPSを受け持つ"]
        app["Laravel 13<br>PHP 8.5<br>画面・認証<br>作品の取り込み<br>（シンガポール）"]
    end

    subgraph neon["Neon"]
        db[("PostgreSQL 18<br>（シンガポール）")]
    end

    browser -- "https://dokoani.fly.dev" --> proxy
    proxy -- "http" --> app
    app -- "読み書き" --> db
    browser -- "ポスター・ロゴの画像" --> tmdbimg
    dev -- "取り込みを手動で実行" --> app
    app -- "作品と配信情報の取得" --> tmdb
```

公開版は、次のように動かしています。

- アプリとデータベースは、通信が遅れないよう同じ地域（シンガポール）に置いています。
- アクセスが無いとサーバーが止まる構成のため、定期実行は動かさず、作品データは手動で取り込んでいます。
- メールは送りません。

### 開発環境

```mermaid
flowchart TB
    browser["ブラウザ"]

    subgraph tmdbgroup["TMDB（外部サービス）"]
        tmdbimg["TMDB画像サーバー<br>（image.tmdb.org）"]
        tmdb["TMDB API"]
    end

    subgraph sail["Docker（Laravel Sail）"]
        scheduler["スケジューラ<br>（Laravelの定期実行）"]
        app["Laravel 13（PHP 8.5）<br>画面・認証"]
        db[("PostgreSQL 18")]
        mailpit["Mailpit<br>（メールの受信箱）"]
    end

    browser -- "ポスター・ロゴの画像" --> tmdbimg
    browser -- "http://localhost" --> app
    browser -- "http://localhost:8025" --> mailpit
    scheduler -- "毎日 4:00 新しい作品の取り込み<br>毎週月曜 3:00 配信情報の取り直し<br>（日本時間）" --> tmdb
    scheduler -- "保存" --> db
    app -- "読み書き" --> db
    app -- "再設定メール" --> mailpit
```

定期実行は、`./vendor/bin/sail artisan schedule:work` を動かしている間だけ働きます。

## ER図

```mermaid
erDiagram
    users ||--o{ user_subscriptions : "契約する"
    users ||--o{ user_anime_lists : "リストに入れる"
    user_subscriptions }o--|| streaming_services : "契約される"
    user_anime_lists }o--|| anime_titles : "入れられる"
    streaming_services ||--o{ anime_availabilities : "配信する"
    anime_titles ||--o{ anime_availabilities : "配信される"

    users {
        bigint id PK
        varchar name
        varchar email UK
        timestamp email_verified_at "NULL可"
        varchar password
        varchar remember_token "NULL可"
    }
    user_subscriptions {
        bigint id PK
        bigint user_id FK
        bigint streaming_service_id FK
        integer price "月額料金（円）"
    }
    user_anime_lists {
        bigint id PK
        bigint user_id FK
        bigint anime_title_id FK
        varchar status "want・watched"
        integer priority "見たいリストの順番（watchedはNULL）"
    }
    streaming_services {
        bigint id PK
        varchar name
        varchar logo_image_url "NULL可"
        integer tmdb_provider_id UK
        varchar service_url
    }
    anime_titles {
        bigint id PK
        integer tmdb_id UK
        varchar title
        varchar poster_image_url "NULL可"
        text synopsis "NULL可"
        timestamp last_synced_at "配信情報の最終更新日"
        numeric popularity "人気度"
    }
    anime_availabilities {
        bigint id PK
        bigint anime_title_id FK
        bigint streaming_service_id FK
        varchar availability_status "flatrate・free・ads・rent・buy"
    }
```

## テストとCI

- テスト（`./vendor/bin/sail test`）では、見たい・視聴済みの切り替えと順番、契約状況の集計、TMDBからの取り込みと取り直し（通信は偽の応答に置き換える）、ログインのロック、検索候補の回数制限、絞り込み、並び替え、料金の選択と、Laravel Breeze標準の認証を確かめます。
- テストもPostgreSQLで動かします（部分一致検索のILIKEは、SQLiteでは使えないため）。
- CI（GitHub Actions）は、mainへのpushとpull requestのたびに、PostgreSQL 18 を起動し、PHP 8.5 で次を順に実行します: `composer install` → `npm ci` → `npm run build` → `php artisan test` → `vendor/bin/pint --test`（書き方のずれの確認）。
