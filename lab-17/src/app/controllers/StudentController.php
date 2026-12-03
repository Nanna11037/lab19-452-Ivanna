<?php
class StudentController extends Controller
{
    public function index(): void
    {
        $students = Student::all($this->pdo);
        $this->render('students/v_index', [
            'students' => $students
        ]);
    }
    public function show(int $id): void
    {
        $student = Student::find($this->pdo, $id);
        if ($student === null) {
            $this->notFound();
            return;
        }
        $group = $student->group();
        $this->render('students/v_show', [
            'student' => $student,
            'group' => $group
        ]);
    }
}