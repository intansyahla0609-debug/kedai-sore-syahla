<?php
function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rupiah($v):string{return 'Rp '.number_format((int)$v,0,',','.');}
function go(string $url='?'):never{header('Location: '.$url);exit;}
function flash(string $msg,string $type='ok'):void{$_SESSION['flash']=['msg'=>$msg,'type'=>$type];}
function needLogin():void{if(empty($_SESSION['user']))go('?page=login');}
function needRole(array $roles):void{needLogin();if(!in_array($_SESSION['user']['role'],$roles,true)){http_response_code(403);exit('Akses ditolak.');}}
function csrf():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function verifyCsrf():void{if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(400);exit('Permintaan tidak valid. Muat ulang halaman.');}}
function post(string $key):string{return trim((string)($_POST[$key]??''));}
