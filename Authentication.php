<?php

trait AppUserAuthentication
{
    private string $appLogin = 'ivan';
    private string $appPassword = 'demo1';

    public function authenticate(string $login, string $password): bool
    {
        return $login === $this->appLogin && $password === $this->appPassword;
    }
}

trait MobileUserAuthentication
{
    private string $mobileLogin = 'anna';
    private string $mobilePassword = 'demo2';

    public function authenticate(string $login, string $password): bool
    {
        return $login === $this->mobileLogin && $password === $this->mobilePassword;
    }
}

class User
{
    use AppUserAuthentication, MobileUserAuthentication {
        AppUserAuthentication::authenticate insteadof MobileUserAuthentication;
        MobileUserAuthentication::authenticate as authenticateMobile;
    }

    public function login(string $login, string $password): void
    {
        if ($this->authenticate($login, $password)) {
            echo 'Пользователь приложения', PHP_EOL;
        } elseif ($this->authenticateMobile($login, $password)) {
            echo 'Пользователь мобильного приложения', PHP_EOL;
        } else {
            echo 'Неверный логин или пароль', PHP_EOL;
        }
    }
}
