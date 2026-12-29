<?php
class StaffController extends Controller {
    public function bookadd(): void { $this->render('staff/bookadd', 'staff/bookadd'); }
    public function bookcopy(): void { $this->render('staff/bookcopy', 'staff/bookcopy'); }
    public function bookdelete(): void { $this->render('staff/bookdelete', 'staff/bookdelete'); }
    public function bookedit(): void { $this->render('staff/bookedit', 'staff/bookedit'); }
    public function booklist(): void { $this->render('staff/booklist', 'staff/booklist'); }
    public function books(): void { $this->render('staff/books', 'staff/books'); }
    public function borrowadd(): void { $this->render('staff/borrowadd', 'staff/borrowadd'); }
    public function borrowlist(): void { $this->render('staff/borrowlist', 'staff/borrowlist'); }
    public function borrowrequest(): void { $this->render('staff/borrowrequest', 'staff/borrowrequest'); }
    public function borrowreturn(): void { $this->render('staff/borrowreturn', 'staff/borrowreturn'); }
    public function index(): void { $this->render('staff/index', 'staff/index'); }
}
