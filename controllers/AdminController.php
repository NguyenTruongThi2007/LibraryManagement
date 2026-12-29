<?php
class AdminController extends Controller {
    public function index(): void { $this->render('admin/index', 'admin/index'); }
    public function regulations(): void { $this->render('admin/regulations', 'admin/regulations'); }
    public function roles(): void { $this->render('admin/roles', 'admin/roles'); }
}
