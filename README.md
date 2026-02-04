# My Snow Monkey（テンプレートリポジトリ）

WordPress テーマ **Snow Monkey** 用のカスタマイズを、プラグインとして管理するためのテンプレートです。

> **テンプレートとして有効にする**: GitHub の **Settings → General** で **Template repository** にチェックを入れると、「Use this template」ボタンが表示されます。  
> 子テーマの `functions.php` に書く代わりに、このプラグインにカスタマイズをまとめて SCSS ビルドと GitHub Actions デプロイまで一通り使えます。

---

## このテンプレートの使い方

1. **リポジトリを作成**

   - このページ上部の **Use this template** → **Create a new repository** をクリック
   - 新しいリポジトリ名（例: `my-snow-monkey`）を付けて作成

2. **クローンして開発**

   ```bash
   git clone https://github.com/<あなたのユーザー名>/<リポジトリ名>.git
   cd <リポジトリ名>
   npm install
   npm run dev   # SCSS のウォッチ（開発用）
   ```

3. **本番デプロイ**
   - 下記「GitHub Secrets の設定」で FTP を設定
   - デフォルトでは **手動実行のみ**。Actions タブから「Run workflow」でデプロイ。`main` の push で自動実行したい場合は「トリガーの設定」を参照

---

## 環境構築

### ローカル開発（SCSS コンパイル）

```bash
npm install
```

- **開発時（ウォッチ・ソースマップあり）**: `npm run dev`
- **本番用ビルド（圧縮・ソースマップなし）**: `npm run build`

- 入力: `assets/scss/`
- 出力: `assets/css/`（生成された CSS は Git 管理外）

エントリーポイント: `assets/scss/style.scss`

---

## ブランチ

- **main**: 安定版。ワークフローで push を有効にしている場合は、ここへの push で FTP デプロイが実行されます。

---

## GitHub Actions によるデプロイ（FTP）

### トリガーの設定

ワークフロー（`.github/workflows/deploy.yml`）は **デフォルトで push では動かず、手動実行のみ** です。

- **手動実行**: GitHub の **Actions** タブ → **Deploy my-snow-monkey plugin** → **Run workflow**
- **main の push で自動デプロイしたい場合**: `deploy.yml` の `on:` を次のように変更し、コメントアウトを外します。

  ```yaml
  on:
    push:
      branches:
        - main
    workflow_dispatch: # 手動実行も残す場合はこの行を追加
  ```

  （テンプレート側では push をコメントアウトし、`workflow_dispatch` のみ有効にしています。）

### ワークフロー概要

- ファイル: `.github/workflows/deploy.yml`
- 処理の流れ:
  1. リポジトリを checkout
  2. Node.js LTS をセットアップ
  3. `npm ci` で依存関係をインストール
  4. `npm run build` で SCSS をビルド
  5. リポジトリ直下のファイルを **FTP** でサーバー側のプラグインディレクトリへ同期

### GitHub Secrets の設定（FTP）

リポジトリの **Settings → Secrets and variables → Actions → New repository secret** で以下を追加します。

| Secret         | 説明                                                                                                            |
| -------------- | --------------------------------------------------------------------------------------------------------------- |
| `FTP_SERVER`   | FTP サーバーのホスト名または IP（例: `ftp.example.com`）                                                        |
| `FTP_PORT`     | ポート番号（通常は `21`。FTPS の場合はその値）                                                                  |
| `FTP_USERNAME` | FTP ログインユーザー名                                                                                          |
| `FTP_PASSWORD` | FTP ログインパスワード                                                                                          |
| `FTP_PROTOCOL` | `ftp` / `ftps`（推奨） / `ftps-legacy`                                                                          |
| `REMOTE_PATH`  | サーバー側のプラグインディレクトリのフルパス（例: `/home/USER/public_html/wp-content/plugins/my-snow-monkey/`） |

### よくあるエラーと対処

- **No such file or directory（REMOTE_PATH 間違い）**

  - `REMOTE_PATH` の末尾が正しいか確認（`.../wp-content/plugins/my-snow-monkey/` など）
  - サーバー側でディレクトリを事前に作成しておく

- **FTP 接続エラー（タイムアウト / 接続拒否 / ログイン失敗）**
  - ホスト・ポート・ユーザー名・パスワードを確認
  - FTPS を使う場合は `FTP_PROTOCOL` を `ftps` に
  - ファイアウォールや IP 制限がある場合は GitHub Actions の IP を許可する必要がある場合があります

---

## プラグインのカスタマイズについて

子テーマの `functions.php` に書くのと同様に、このプラグインの **`my-snow-monkey.php`** や **`functions/`** 配下の PHP にコードを追加すると、Snow Monkey に反映されます。

### 利用できる定数

| 定数                          | 説明                                                               |
| ----------------------------- | ------------------------------------------------------------------ |
| `MY_SNOW_MONKEY_URL`          | プラグインディレクトリの URL                                       |
| `MY_SNOW_MONKEY_PATH`         | プラグインディレクトリのファイルパス                               |
| `MY_SNOW_MONKEY_STYLE_HANDLE` | フロント用メインスタイルのハンドル名（`inc/constants.php` で定義） |

### ディレクトリ構成の目安

- **functions/** — フックやエンキューなど（`load.php` がサブディレクトリ含め自動読み込み。`_` で始まるファイルは読み込まない）
- **templates/** — テンプレート用 PHP（同様に `load.php` で自動読み込み）
- **assets/scss/** — スタイルのエントリは `style.scss`。共通・ページ別は `_common.scss` などで分割可能

---

## ライセンス

GPL-2.0+
