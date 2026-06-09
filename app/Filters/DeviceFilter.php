<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class DeviceFilter implements FilterInterface
{
  public function before(RequestInterface $request, $arguments = null)
  {
    $userAgent = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');

    $mobileAgents = [
      'iphone',
      'android',
      'webos',
      'blackberry',
      'ipod',
      'opera mini',
      'iemobile',
      'mobile'
    ];

    if (uri_string() == 'blocked-device') {
      return;
    }

    foreach ($mobileAgents as $device) {
      if (strpos($userAgent, $device) !== false) {
        return redirect()->to(base_url('blocked-device'));
      }
    }
  }

  public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
