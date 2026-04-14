<?php

mb_language("Japanese");
mb_internal_encoding("UTF-8");

require __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';
require __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/*
--------------------------------
POST以外アクセス禁止
--------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: https://spc-nagoya.com/");
    exit;
}

/*
--------------------------------
SMTP設定
--------------------------------
*/

$SMTP_HOST = 'spc-japan.sakura.ne.jp';
$SMTP_PORT = 587;
$SMTP_USER = 'no-reply@spc-nagoya.com';
$SMTP_PASS = 'Wr7AzqGJs3pc';
$SMTP_SECURE = PHPMailer::ENCRYPTION_STARTTLS;

/*
--------------------------------
メール設定
--------------------------------
*/

$MAIL_FROM = 'no-reply@spc-nagoya.com';
$MAIL_FROM_NAME = 'SPC Japanese College';
$MAIL_ADMIN = 'omotenashi@spcgroup.me';

/*
--------------------------------
PHPMailer作成
--------------------------------
*/

function createMailer($host,$port,$user,$pass,$secure)
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = $host;
    $mail->SMTPAuth = true;
    $mail->Username = $user;
    $mail->Password = $pass;
    $mail->SMTPSecure = $secure;
    $mail->Port = $port;

    $mail->CharSet = 'UTF-8';

    return $mail;
}

/*
--------------------------------
エスケープ
--------------------------------
*/

function h($str){
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/*
--------------------------------
POST取得
--------------------------------
*/

$name = h($_POST['form00'] ?? '');
$nationality = h($_POST['form01'] ?? '');
$languages = $_POST['form02'] ?? [];
$language_other = h($_POST['form02_other'] ?? '');
$age = h($_POST['form03'] ?? '');
$tel = h($_POST['form04'] ?? '');
$resident = h($_POST['form05'] ?? '');
$email = h($_POST['form06'] ?? '');
$courses = $_POST['form07'] ?? [];
$comment = h($_POST['form08'] ?? '');

/*
--------------------------------
checkbox整形
--------------------------------
*/

$language_text = implode(', ', $languages);

if ($language_other) {
    $language_text .= ' / ' . $language_other;
}

$course_text = implode(', ', $courses);

/*
--------------------------------
管理者メール本文
--------------------------------
*/

$adminBody = <<<EOD
Webサイトよりお問い合わせがありました。

━━━━━━━━━━━━━━━━━━━━
■ お問い合わせ内容
━━━━━━━━━━━━━━━━━━━━

Name
{$name}

Nationality
{$nationality}

Native language
{$language_text}

Age
{$age}

Telephone
{$tel}

Current resident in
{$resident}

E-mail
{$email}

Course of interest
{$course_text}

Comments
{$comment}

━━━━━━━━━━━━━━━━━━━━
このメールはお問い合わせフォームから
自動送信されています。
EOD;

/*
--------------------------------
自動返信メール本文
--------------------------------
*/

$userBody = <<<EOD
{$name} 様

この度はSPC Japanese Collegeへ
お問い合わせいただき誠にありがとうございます。

下記内容にてお問い合わせを受け付けました。

担当者より2〜3営業日以内に
ご連絡させていただきますので
今しばらくお待ちください。

━━━━━━━━━━━━━━━━━━━━
■ お問い合わせ内容
━━━━━━━━━━━━━━━━━━━━

Name
{$name}

Nationality
{$nationality}

Native language
{$language_text}

Age
{$age}

Telephone
{$tel}

Current resident in
{$resident}

E-mail
{$email}

Course of interest
{$course_text}

Comments
{$comment}

━━━━━━━━━━━━━━━━━━━━
※このメールは自動送信メールです。

SPC Japanese College
https://spc-nagoya.com/
EOD;

try {

    /*
    --------------------------------
    管理者メール送信
    --------------------------------
    */

    $mail = createMailer(
        $SMTP_HOST,
        $SMTP_PORT,
        $SMTP_USER,
        $SMTP_PASS,
        $SMTP_SECURE
    );

    $mail->setFrom($MAIL_FROM, $MAIL_FROM_NAME);
    $mail->addAddress($MAIL_ADMIN);

    if ($email) {
        $mail->addReplyTo($email, $name);
    }

    $mail->Subject = '【お問い合わせ】Webサイトよりお問い合わせ';
    $mail->Body = $adminBody;

    $mail->send();


    /*
    --------------------------------
    自動返信
    --------------------------------
    */

    if ($email) {

        $mailUser = createMailer(
            $SMTP_HOST,
            $SMTP_PORT,
            $SMTP_USER,
            $SMTP_PASS,
            $SMTP_SECURE
        );

        $mailUser->setFrom($MAIL_FROM, $MAIL_FROM_NAME);
        $mailUser->addAddress($email, $name);

        $mailUser->Subject = '【お問い合わせありがとうございます】受付完了';
        $mailUser->Body = $userBody;

        $mailUser->send();
    }

} catch (Exception $e) {

    echo 'Mail Error: ' . $e->getMessage();
    exit;
}

/*
--------------------------------
完了画面
--------------------------------
*/

header("Location: https://spc-nagoya.com/finish");
exit;