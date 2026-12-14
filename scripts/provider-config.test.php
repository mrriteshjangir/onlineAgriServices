<?php
$dir=sys_get_temp_dir().'/smtp-ci-'.bin2hex(random_bytes(5));mkdir($dir);
copy(__DIR__.'/../mail/index.php',$dir.'/index.php');
mkdir($dir.'/smtp');
file_put_contents($dir.'/smtp/PHPMailerAutoload.php', <<<'STUB'
<?php
#[AllowDynamicProperties]
class PHPMailer {
 public static $last;
 public function __construct(){ self::$last=$this; }
 public function IsSMTP(){}
 public function IsHTML($v){}
 public function SetFrom($v){}
 public function AddAddress($v){}
 public function Send(){ return true; }
}
STUB
);
chdir($dir);require './index.php';
putenv('SMTP_USERNAME');putenv('SMTP_PASSWORD');
if(smtp_mailer('recipient@example.test','subject','body')!==false)throw new RuntimeException('Missing credential handling failed');
putenv('SMTP_USERNAME=sender@example.test');putenv('SMTP_PASSWORD=ci-placeholder');
if(!smtp_mailer('recipient@example.test','subject','body'))throw new RuntimeException('Configured sender failed');
$mail=PHPMailer::$last;
if($mail->Password!=='ci-placeholder'||$mail->Username!=='sender@example.test')throw new RuntimeException('Configuration wiring failed');
if($mail->SMTPOptions['ssl']['verify_peer']!==true||$mail->SMTPOptions['ssl']['verify_peer_name']!==true||$mail->SMTPOptions['ssl']['allow_self_signed']!==false)throw new RuntimeException('TLS verification configuration failed');
echo "PASS: SMTP configuration, missing credentials and TLS verification\n";
