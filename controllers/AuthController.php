<?php
class AuthController extends Controller {
    public function login(): void { $this->render('auth/login', 'auth/login'); }
    public function logout(): void { $this->render('auth/logout', 'auth/logout'); }
    public function password(): void { $this->render('auth/password', 'auth/password'); }
}
