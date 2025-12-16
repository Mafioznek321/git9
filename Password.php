<?php

require_once (__DIR__.'/vendor/autoload.php');

use Mafioznek\Git9\PasswordValid;

$password = readline("Введите пароль для проверки: ");

if (PasswordValid::validate($password)) {
  echo "\nПароль соблюдает все требования.\n";
} else {
  echo "Пароль не соблюдает 1 или более требование.\n";
}
