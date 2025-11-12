<?php
/* phpMyAdmin config for Railway */

$i = 0;
$i++;
$cfg['blowfish_secret'] = 'railway_secret_key_123456'; // random aja

$cfg['Servers'][$i]['host'] = 'mysql.railway.internal';
$cfg['Servers'][$i]['port'] = '3306';
$cfg['Servers'][$i]['user'] = 'root';
$cfg['Servers'][$i]['password'] = 'uxbitHHzWPjpxRmvUinmOeuKhtMtgnCG';
$cfg['Servers'][$i]['auth_type'] = 'config';
$cfg['Servers'][$i]['AllowNoPassword'] = false;

$cfg['Servers'][$i]['verbose'] = 'Railway MySQL';
$cfg['UploadDir'] = '';
$cfg['SaveDir']='';