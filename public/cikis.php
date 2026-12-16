<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Yalnızca POST kabul edilir.'); }
csrf_check(); $_SESSION = []; session_regenerate_id(true); flash('success','Güvenli şekilde çıkış yaptınız.'); redirect('giris.php');
