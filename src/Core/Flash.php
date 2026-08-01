<?php

namespace App\Core;

class Flash
{
  public static function set(string $message): void
  {
    Session::set('flash_message', $message);
  }

  public static function get(): ?string
  {
    $message = Session::get('flash_message');
    Session::remove('flash_message');
    return $message;
  }
}