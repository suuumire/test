<?php
//フォームデータが空の場合は処理終了
if (empty($_POST)){
    echo"処理終了";
    exit;
}

//セッション開始
session_start();


//文字化け防止設定
mb_language("Japanese");
mb_internal_encoding("UTF-8");


//入力値の取得・加工
$user_name = htmlspecialchars($_REQUEST["user_name"], ENT_QUOTES, "UTF-8");
$user_email = htmlspecialchars($_REQUEST["user_email"], ENT_QUOTES, "UTF-8");
$postalCode = htmlspecialchars($_REQUEST["postalCode"], ENT_QUOTES, "UTF-8");
$address = htmlspecialchars($_REQUEST["address"], ENT_QUOTES, "UTF-8");
$user_tel = htmlspecialchars($_REQUEST["user_tel"], ENT_QUOTES, "UTF-8");
$message = htmlspecialchars($_REQUEST["message"], ENT_QUOTES, "UTF-8");


//メールの組み立て
$to = "mkm.t.626@gmail.com";
$from = "mail@cleaning-economy.com";
$title_fa = "【お問い合わせ】お問い合わせフォーム";
$title = "お問い合わせありがとうございます";
$ext_header = "From: ".mb_encode_mimeheader("特殊清掃エコノミー")."<{$from}>\n";
$ext_header .= "Reply-To: {$to}";
$return_path = "-f {$to}";

$body = <<<EOM
お問い合わせ( https://cleaning-economy.com/ )より
下記内容のお問合せがございました。
ご確認よろしくお願いします。

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
【お問い合わせ内容】

お名前  　 ：{$user_name}
メールアドレス ：{$user_email}
住所       ：{$postalCode}
{$address}
電話番号   ：{$user_tel}
メッセージ：{$message}
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
EOM;

$body2 = <<<EOM
※このメールはシステムからの自動返信です

{$user_name}様

お問い合わせをいただき誠にありがとうございました。
下記内容にて受付をいたしました。
お問い合わせいただいた内容につきましては、
3営業日以内を目安に担当者よりご連絡させていただきます。
※本メールは送信専用アドレスからの自動送信メールです。本メールにご返信いただきましてもご用件を承ることができませんのであらかじめご了承ください。
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
【お問い合わせ内容】

お名前  　 ：{$user_name}
メールアドレス ：{$user_email}
住所       ：{$postalCode}
{$address}
電話番号   ：{$user_tel}
メッセージ：{$message}
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
EOM;


//メール送信の実行
ini_set("sendmail_from", $to);
$rc = mb_send_mail($to, $title_fa, $body, $ext_header, $return_path);
$rc2 = mb_send_mail($user_email, $title, $body2, $ext_header, $return_path);