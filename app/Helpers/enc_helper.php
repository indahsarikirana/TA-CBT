<?php

function enc($string)
{
  $security = parse_ini_file('security.ini');
  $secret_key = $security['encryption_key'];
  $secret_iv = $security['iv'];
  $encrypt_method = $security['encryption_mechanism'];

  $key = hash('sha256', $secret_key);
  $iv = substr(hash('sha256', $secret_iv), 0, 16);

  $result = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);

  return base64_encode($result);
}

function dec($string)
{
  $security = parse_ini_file('security.ini');
  $secret_key = $security['encryption_key'];
  $secret_iv = $security['iv'];
  $encrypt_method = $security['encryption_mechanism'];

  $key = hash('sha256', $secret_key);
  $iv = substr(hash('sha256', $secret_iv), 0, 16);

  return openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
}

function menu_active($uris = [])
{
  $current = uri_string();
  return in_array($current, (array)$uris) ? 'active' : '';
}

function menu_open($uris = [])
{
  $current = uri_string();
  return in_array($current, (array)$uris) ? 'active' : '';
}

function isMobile()
{
  $userAgent = $_SERVER['HTTP_USER_AGENT'];

  $mobileAgents = [
    'iPhone',
    'Android',
    'webOS',
    'BlackBerry',
    'iPod',
    'Opera Mini',
    'IEMobile',
    'Mobile'
  ];

  foreach ($mobileAgents as $device) {
    if (strpos($userAgent, $device) !== false) {
      return true;
    }
  }
  return false;
}

function tgl_indo($tanggal)
{
  $hari = [
    'Minggu',
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu'
  ];

  $bulan = [
    1 => 'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
  ];

  $pecahkan = explode('-', $tanggal);

  $num_hari = date('w', strtotime($tanggal));
  $nama_hari = $hari[$num_hari];

  return $nama_hari . ', ' . $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
