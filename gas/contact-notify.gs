/**
 * お問い合わせフォーム（Google フォーム）の回答が届いたら、info@city-craft.co.jp へ通知メールを送る。
 *
 * 設置方法:
 *   1. フォームの回答先スプレッドシートを開き、[拡張機能] → [Apps Script] を開く
 *   2. このファイルの内容を貼り付けて保存する
 *   3. 左メニューの [トリガー] → [トリガーを追加] で次のように設定する
 *        実行する関数: onContactFormSubmit
 *        イベントのソース: スプレッドシートから
 *        イベントの種類: フォーム送信時
 *   4. 初回は Google アカウントの承認画面が出るので、メール送信を許可する
 *
 * 項目名はフォームの質問文と一致している必要がある。質問文を変えたら FIELDS も合わせる。
 *
 * NOTIFY_TO は Google Workspace のグループ。メールはトリガーを設定したアカウントから送られるため、
 * グループの「投稿できるユーザー」にそのアカウントが含まれている必要がある
 * （組織のメンバーなら既定で投稿可。外部アカウントで設置すると届かないことがある）。
 */

const NOTIFY_TO = 'info@city-craft.co.jp';

// メール本文に並べる順番（フォームの質問文）
const FIELDS = [
  'お問い合わせ種別',
  'お名前',
  'フリガナ',
  '会社名',
  '電話番号',
  'メールアドレス',
  'お問い合わせ内容',
];

function onContactFormSubmit(e) {
  const values = e.namedValues;
  const get = (key) => (values[key] && values[key][0]) || '';

  const name = get('お名前');
  const email = get('メールアドレス');
  const submittedAt = get('タイムスタンプ');

  const lines = FIELDS.map((key) => `■ ${key}\n${get(key) || '（未入力）'}\n`);
  const body = [
    'コーポレートサイトのお問い合わせフォームから送信がありました。',
    '',
    `受付日時: ${submittedAt}`,
    '',
    ...lines,
    '---',
    `回答一覧: ${SpreadsheetApp.getActiveSpreadsheet().getUrl()}`,
  ].join('\n');

  const options = { name: 'シティクラフト お問い合わせフォーム' };
  // 返信ボタンで問い合わせ者に直接返信できるようにする
  if (email) {
    options.replyTo = email;
  }

  MailApp.sendEmail(NOTIFY_TO, `【お問い合わせ】${name} 様より`, body, options);
}
