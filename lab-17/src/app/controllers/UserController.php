<?php
class UserController extends Controller
{
    public function index(): void
    {
        $users = User::all($this->pdo);
        $this->render('users/v_index', [
            'users' => $users
        ]);
    }
    public function show(int $id): void
    {
        $user = User::find($this->pdo, $id);
        if ($user === null) {
            $this->notFound();
            return;
        }
        $this->render('users/v_show', [
            'user' => $user
        ]);
    }
}