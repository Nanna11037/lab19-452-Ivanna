<?php
class GroupController extends Controller
{
    public function index(): void
    {
        $groups = Group::all($this->pdo);

        $this->render('groups/v_index', [
            'groups' => $groups
        ]);
    }
    public function show(int $id): void
    {
        $group = Group::find($this->pdo, $id);
        if ($group === null) {
            $this->notFound();
            return;
        }
        $students = $group->students();
        $this->render('groups/v_show', [
            'group' => $group,
            'students' => $students
        ]);
    }
    public function create(): void
    {
        $this->render('groups/v_create');
    }
    public function store(): void
    {
        if (!$this->checkCsrf()) {
            http_response_code(403);
            echo '403 Forbidden';
            return;
        }
        $name = trim($_POST['name'] ?? '');
        $length = preg_match_all('/./us', $name);
        if ($length === false || $length < 1 || $length > 80) {
            $this->render('groups/v_create', [
                'name' => $name,
                'error' => 'Назва повинна містити від 1 до 80 символів'
            ], 422);
            return;
        }
        Group::create($this->pdo, [
            'name' => $name
        ]);
        $this->redirect('/groups');
    }
    public function edit(int $id): void
    {
        $group = Group::find($this->pdo, $id);
        if ($group === null) {
            $this->notFound();
            return;
        }
        $this->render('groups/v_edit', [
            'group' => $group
        ]);
    }
    public function update(int $id): void
    {
        if (!$this->checkCsrf()) {
            http_response_code(403);
            echo '403 Forbidden';
            return;
        }
        $group = Group::find($this->pdo, $id);
        if ($group === null) {
            $this->notFound();
            return;
        }
        $name = trim($_POST['name'] ?? '');
        $length = preg_match_all('/./us', $name);
        if ($length === false || $length < 1 || $length > 80) {
            $this->render('groups/v_edit', [
                'group' => $group,
                'name' => $name,
                'error' => 'Назва повинна містити від 1 до 80 символів'
            ], 422);
            return;
        }
        $group->update([
            'name' => $name
        ]);
        $this->redirect('/groups/' . $id);
    }
    public function delete(int $id): void
    {
        if (!$this->checkCsrf()) {
            http_response_code(403);
            echo '403 Forbidden';
            return;
        }
        $group = Group::find($this->pdo, $id);
        if ($group === null) {
            $this->notFound();
            return;
        }
        $group->delete();
        $this->redirect('/groups');
    }
}