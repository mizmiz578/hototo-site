/**
 * hototo 応募・お問い合わせフォーム（Google フォーム＋スプレッドシート＋自動メール）
 *
 * 使い方（1回だけ）
 *  1. mizukami@hototo.jp でログインした状態で、新しいスプレッドシートを作る
 *  2. 「拡張機能」→「Apps Script」を開き、中身を全部消してこのファイルを貼り付けて保存
 *  3. 上の関数の選択で「setup」を選んで「実行」→ 許可の画面で「許可」
 *  4. 実行ログに出る2つのフォームのURLを Claude に渡す（ホームページのボタンにつなぐ）
 *
 * 動き
 *  - 応募・お問い合わせは、このスプレッドシートの「応募」「お問い合わせ」シートにたまる
 *  - 送ってきた人に、受付の返信メールを自動で送る
 *  - 内容を mizukami@hototo.jp に転送する
 */

const NOTIFY_TO = 'mizukami@hototo.jp';
const FROM_NAME = 'hototo（ホトト）';

const JOBS = [
  '正社員（月給30万円〜）',
  '業務委託・お店や加工場の運営（月35万〜100万円）',
  '職人・元大工（業務委託 月42万円〜）',
  'アルバイト・お店（時給1,500円〜）',
  'アルバイト・加工場（時給1,300円〜）',
  '季節アルバイト・ぶどう園（時給1,500円〜）',
  '研修生・インターン',
];
const PLACES = ['完熟屋 甲州', '完熟屋 百間', '完熟屋 河口湖', 'まっさと加工場', 'ツチと実（ぶどう園）', '建築・古民家再生の現場', 'どこでもよい'];
const TOPICS = ['取材・講演のご依頼', '牧丘再生ラボ（見学・参加）について', 'お取引・パートナーシップ', 'その他'];

function setup() {
  const ss = SpreadsheetApp.getActiveSpreadsheet();

  // ---- 応募フォーム ----
  const apply = FormApp.create('hototo 応募フォーム（アルバイト・正社員・業務委託・研修生）');
  apply.setDescription('ご応募ありがとうございます。内容を確認して、折り返しご連絡します。');
  apply.addTextItem().setTitle('お名前').setRequired(true);
  apply.addTextItem().setTitle('ふりがな').setRequired(true);
  apply.addTextItem().setTitle('メールアドレス').setRequired(true)
    .setValidation(FormApp.createTextValidation().requireTextIsEmail().build());
  apply.addTextItem().setTitle('電話番号').setRequired(true);
  apply.addTextItem().setTitle('年齢');
  apply.addMultipleChoiceItem().setTitle('希望する仕事').setChoiceValues(JOBS).setRequired(true);
  apply.addCheckboxItem().setTitle('希望する勤務地').setChoiceValues(PLACES);
  apply.addParagraphTextItem().setTitle('働ける曜日・時間（研修生は来られる時期と期間）').setRequired(true);
  apply.addTextItem().setTitle('いつから働けますか').setRequired(true);
  apply.addMultipleChoiceItem().setTitle('普通自動車免許').setChoiceValues(['あり（AT限定）', 'あり（MT）', 'なし']).setRequired(true);
  apply.addTextItem().setTitle('持っている資格（大工・溶接・フォークリフト・重機・調理師など）');
  apply.addParagraphTextItem().setTitle('これまでの経験・自己紹介').setRequired(true);
  apply.addParagraphTextItem().setTitle('hototoでやってみたいこと');
  apply.addMultipleChoiceItem().setTitle('hototoを知ったきっかけ')
    .setChoiceValues(['Indeed', 'ホームページ', 'Instagram・Facebook', 'note・『農FIRE』', '知人の紹介', '大学', 'お店に来て'])
    .showOtherOption(true);
  linkForm_(ss, apply, '応募');

  // ---- お問い合わせフォーム ----
  const contact = FormApp.create('hototo お問い合わせフォーム');
  contact.setDescription('お問い合わせありがとうございます。内容を確認して、折り返しご連絡します。');
  contact.addTextItem().setTitle('お名前').setRequired(true);
  contact.addTextItem().setTitle('会社・団体名');
  contact.addTextItem().setTitle('メールアドレス').setRequired(true)
    .setValidation(FormApp.createTextValidation().requireTextIsEmail().build());
  contact.addTextItem().setTitle('電話番号');
  contact.addMultipleChoiceItem().setTitle('お問い合わせの種類').setChoiceValues(TOPICS).setRequired(true);
  contact.addParagraphTextItem().setTitle('内容').setRequired(true);
  linkForm_(ss, contact, 'お問い合わせ');

  // ---- 送信時に動く仕組み ----
  ScriptApp.getProjectTriggers().forEach(t => ScriptApp.deleteTrigger(t));
  ScriptApp.newTrigger('onSubmit').forSpreadsheet(ss).onFormSubmit().create();

  Logger.log('応募フォーム: ' + apply.getPublishedUrl());
  Logger.log('お問い合わせフォーム: ' + contact.getPublishedUrl());
}

// フォームの回答先をこのスプレッドシートにして、シート名を付ける
function linkForm_(ss, form, name) {
  form.setDestination(FormApp.DestinationType.SPREADSHEET, ss.getId());
  SpreadsheetApp.flush();
  Utilities.sleep(2000);
  const sheet = ss.getSheets().find(s => {
    const url = s.getFormUrl();
    return url && FormApp.openByUrl(url).getId() === form.getId();
  });
  if (sheet) sheet.setName(name);
}

function onSubmit(e) {
  const sheetName = e.range.getSheet().getName();
  const v = {};
  Object.keys(e.namedValues).forEach(k => (v[k] = e.namedValues[k].join(', ')));
  const name = v['お名前'] || '';
  const email = (v['メールアドレス'] || '').trim();
  const isApply = sheetName === '応募';

  // 内容をまとめた文章
  const body = Object.keys(v)
    .filter(k => k !== 'タイムスタンプ' && v[k])
    .map(k => '■ ' + k + '\n' + v[k])
    .join('\n\n');

  // 1. 水上さんへ転送
  const subject = isApply
    ? '【応募】' + name + '／' + (v['希望する仕事'] || '')
    : '【お問い合わせ】' + name + '／' + (v['お問い合わせの種類'] || '');
  GmailApp.sendEmail(NOTIFY_TO, subject, body + '\n\n― スプレッドシート ―\n' + e.source.getUrl(), {
    name: FROM_NAME,
    replyTo: email || NOTIFY_TO,
  });

  // 2. 送ってきた人へ受付の返信
  if (!email) return;
  const reply = isApply
    ? name + ' 様\n\nこのたびは hototo（ホトト）の募集にご応募いただき、ありがとうございます。\n' +
      '内容を確認のうえ、担当より折り返しご連絡いたします。数日たっても連絡がない場合は、このメールにご返信ください。\n\n'
    : name + ' 様\n\nhototo（ホトト）へのお問い合わせ、ありがとうございます。\n' +
      '内容を確認のうえ、折り返しご連絡いたします。\n\n';
  GmailApp.sendEmail(
    email,
    isApply ? '【hototo】ご応募を受け付けました' : '【hototo】お問い合わせを受け付けました',
    reply + '― 送っていただいた内容 ―\n\n' + body +
      '\n\n────────────\n農業生産法人 株式会社hototo（ホトト）\n山梨県山梨市牧丘町杣口1010\nhttps://hototo.jp',
    { name: FROM_NAME, replyTo: NOTIFY_TO }
  );
}
