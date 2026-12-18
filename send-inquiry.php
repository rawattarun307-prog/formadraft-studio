<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
function reply(int $code,bool $ok,string $msg): void { http_response_code($code); echo json_encode(['success'=>$ok,'message'=>$msg]); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405,false,'Method not allowed.');
if (!empty($_POST['website'] ?? '')) reply(200,true,'Thank you.');
function val(string $key,int $max=2000): string { $v=trim((string)($_POST[$key]??'')); $v=str_replace(["\r","\n"],' ',$v); return function_exists('mb_substr')?mb_substr($v,0,$max,'UTF-8'):substr($v,0,$max); }
$name=val('name',120); $email=trim((string)($_POST['email']??'')); $company=val('company',160); $country=val('country',100); $phone=val('phone',60); $service=val('service',120); $type=val('project_type',100); $budget=val('budget',60); $currency=val('currency',12); $timeline=val('timeline',100); $details=val('details',6000);
if($name===''||$country===''||$service===''||$budget===''||$details==='') reply(422,false,'Please complete all required fields.');
if(!filter_var($email,FILTER_VALIDATE_EMAIL)) reply(422,false,'Please enter a valid email address.');
if(!is_numeric($budget)||(float)$budget<=0) reply(422,false,'Please enter a valid project budget.');
$to='info@formadraftstudio.com'; $subject='New project inquiry — FormaDraft Studio';
$body="New project inquiry — FormaDraft Studio\n\nFull name: $name\nWork email: $email\nCompany / Studio: ".($company?:'Not provided')."\nCountry: $country\nPhone / WhatsApp: ".($phone?:'Not provided')."\nService required: $service\nProject type: ".($type?:'Not provided')."\nExpected timeline: ".($timeline?:'Not provided')."\nEstimated budget: $budget $currency\n\nProject details:\n$details\n\nSubmitted from https://formadraftstudio.com/";
$host=preg_replace('/[^a-z0-9.-]/i','',(string)($_SERVER['HTTP_HOST']??'formadraftstudio.com'));
$headers=['MIME-Version: 1.0','Content-Type: text/plain; charset=UTF-8','From: FormaDraft Studio Website <website@'.($host?:'formadraftstudio.com').'>','Reply-To: '.$email,'X-Mailer: PHP/'.phpversion()];
if(!mail($to,'=?UTF-8?B?'.base64_encode($subject).'?=',$body,implode("\r\n",$headers))) reply(500,false,'Mail service is unavailable. Please email info@formadraftstudio.com directly.');
reply(200,true,'Your enquiry has been sent.');
?>