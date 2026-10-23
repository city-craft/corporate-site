<?php
include(__DIR__ . "/../header.php");
?>

<main id="contactPage">

  <section class="lower_txt">
    <div class="container">
      <h1><span class="fontEn">Contact</span>お問い合わせ</h1>
      <nav class="pankz" aria-label="パンくずリスト">
        <ol>
          <li><a href="/">トップ</a></li>
          <li aria-current="page">お問い合わせ</li>
        </ol>
      </nav>
    </div>
  </section>

  <article>
    <section id="contactForm" class="contactForm bgGray02">
      <div class="container">
        <div class="formArea js-scroll fadeInUp">
          <!-- <div class="formWrap">
            <p class="txtSet alnleft">現在、このサイト上でのお問い合わせ受付を停止しています。</p>
            <p class="txtSet alnleft">受付再開までお待ちください。</p>
            <div class="formBtn d-flex jc-center ai-center f-wrap">
              <div><a href="/" class="btnCont">トップへ戻る</a></div>
            </div>
          </div> -->
          
          <form id="contactFormEl" action="<?php echo CONTACT_FORM_URL; ?>" method="post">
            <div class="formWrap">
              <dl class="formBox">
                <dt class="req">お問い合わせ種別</dt>
                <dd class="radioWrap d-flex">
                  <label><input type="radio" name="type" required value="個人のお客様">個人のお客様</label>
                  <label><input type="radio" name="type" required value="法人のお客様">法人のお客様</label>
                </dd>
                <dt class="req">お名前</dt>
                <dd>
                  <input type="text" name="name" required pattern=".*\S+.*">
                </dd>
                <dt class="req">フリガナ</dt>
                <dd>
                  <input type="text" name="kana" required pattern="^[\u30A0-\u30FFー\s]+$" title="全角カタカナで入力してください（長音記号・空白も可）">
                </dd>
                <dt>会社名</dt>
                <dd>
                  <input type="text" name="company02" pattern=".*\S+.*">
                </dd>
                <dt class="req">電話番号</dt>
                <dd>
                  <input type="text" name="tel" placeholder="000-0000-0000" required pattern="\d{2,4}-?\d{2,4}-?\d{3,4}">
                </dd>
                <dt class="req">メールアドレス</dt>
                <dd>
                  <input type="email" name="email" placeholder="example@mail.com" required>
                </dd>
                <dt class="req">お問い合わせ内容</dt>
                <dd>
                  <textarea name="detail" required pattern=".*\S+.*"></textarea>
                </dd>
              </dl>
              <p class="privacyCheck">
                <label><input type="checkbox" name="privacy" value="プライバシーポリシーに同意する" required>「<a href="/policies/#privacy" class="uline" target="_blank" rel="noopener noreferrer">プライバシーポリシー</a>」に同意する</label>
              </p>
              <div class="formBtn d-flex jc-center ai-center f-wrap">
                <div><input type="submit" name="submitConfirm" value="入力内容を確認する" class="btnCont"></div>
              </div>
            </div>
          </form>

          <div id="contactConfirm" hidden>
            <div class="formWrap">
              <p class="txtSet alnleft">以下の内容でよろしければ「送信する」を押してください。</p>
              <dl id="contactConfirmList" class="formBox _confirm"></dl>
              <div class="formBtn d-flex jc-center ai-center f-wrap">
                <div class="_back"><input type="button" id="contactBackBtn" value="入力画面に戻る" class="btnCont"></div>
                <div><input type="button" id="contactSendBtn" value="送信する" class="btnCont"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </article>

</main>

<script>
(function () {
  // フォームの name → Google フォームの entry ID と確認画面の見出し
  var CONTACT_FIELDS = [
    { key: 'type', entry: 'entry.411547451', label: 'お問い合わせ種別' },
    { key: 'name', entry: 'entry.1811711702', label: 'お名前' },
    { key: 'kana', entry: 'entry.2111668548', label: 'フリガナ' },
    { key: 'company02', entry: 'entry.1932306942', label: '会社名' },
    { key: 'tel', entry: 'entry.1277964386', label: '電話番号' },
    { key: 'email', entry: 'entry.538882833', label: 'メールアドレス' },
    { key: 'detail', entry: 'entry.1495472682', label: 'お問い合わせ内容' }
  ];

  var form = document.getElementById('contactFormEl');
  var confirmView = document.getElementById('contactConfirm');
  var confirmList = document.getElementById('contactConfirmList');
  var backBtn = document.getElementById('contactBackBtn');
  var sendBtn = document.getElementById('contactSendBtn');
  var formArea = form.parentNode;

  function switchView(showConfirm) {
    form.hidden = showConfirm;
    confirmView.hidden = !showConfirm;
    formArea.scrollIntoView({ behavior: 'smooth' });
  }

  // 入力チェックを通ったら確認画面を表示する
  form.addEventListener('submit', function (e) {
    e.preventDefault();

    var data = new FormData(form);
    confirmList.textContent = '';
    CONTACT_FIELDS.forEach(function (field) {
      var dt = document.createElement('dt');
      var dd = document.createElement('dd');
      dt.textContent = field.label;
      // 入力値は HTML として解釈させないよう textContent で表示する
      dd.textContent = data.get(field.key) || '（未入力）';
      dd.style.whiteSpace = 'pre-wrap';
      confirmList.appendChild(dt);
      confirmList.appendChild(dd);
    });

    switchView(true);
  });

  backBtn.addEventListener('click', function () {
    switchView(false);
  });

  sendBtn.addEventListener('click', function () {
    var body = new URLSearchParams();
    var data = new FormData(form);
    CONTACT_FIELDS.forEach(function (field) {
      body.append(field.entry, data.get(field.key) || '');
    });

    sendBtn.disabled = true;
    backBtn.disabled = true;

    // Google フォームは CORS を返さないため no-cors で送る（レスポンスは読めない）
    fetch(form.action, { method: 'POST', mode: 'no-cors', body: body })
      .then(function () {
        // BASE_PATH 付きの配信でも動くよう、現在のパスから完了ページを求める
        location.href = location.pathname.replace(/\/contact(\/(index\.(html|php))?)?$/, '/contact/thanks/');
      })
      .catch(function () {
        sendBtn.disabled = false;
        backBtn.disabled = false;
        alert('送信に失敗しました。通信環境をご確認のうえ、もう一度お試しください。');
      });
  });
})();
</script>


<?php
include(__DIR__ . "/../footer.php");
?>