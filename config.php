<?php
// サイト共通の設定。header.php / header-recruit.php から読み込む。

// 採用エントリー（応募）ページの URL。エントリーへのリンクはすべてこの値を使う。
define('ENTRY_URL', 'https://herp.careers/v1/citycraft/luW_203HX5ds/apply');

// お問い合わせフォームの送信先（Google フォームの formResponse）。
// 各項目の entry ID は contact/index.php の CONTACT_FIELDS で対応付けている。
define('CONTACT_FORM_URL', 'https://docs.google.com/forms/d/e/1FAIpQLSepxohmBdhKMLC9d73faG7e40Q2IRW590jhe_vIGSZpPSZ8xQ/formResponse');
