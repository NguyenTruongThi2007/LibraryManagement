<?php
class UserController extends Controller {
    public function bookdetail(): void { $this->render('user/bookdetail', 'user/bookdetail'); }
    public function index(): void { $this->render('user/index', 'user/index'); }
    public function mybook(): void { $this->render('user/mybook', 'user/mybook'); }
    public function notification(): void { $this->render('user/notification', 'user/notification'); }
    public function renewbook(): void { $this->render('user/renewbook', 'user/renewbook'); }
    public function reservebook(): void { $this->render('user/reservebook', 'user/reservebook'); }
    public function search(): void { $this->render('user/search', 'user/search'); }
}
