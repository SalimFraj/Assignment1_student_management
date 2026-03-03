<?php

class StudentController extends Controller {

    /**
     * Check if user is logged in
     */
    private function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('user/login');
            exit;
        }
    }

    /**
     * List all students
     */
    public function index() {
        $this->requireLogin();

        $studentModel = $this->model('Student');
        $students = $studentModel->getAll();

        $this->view('students/index', [
            'students' => $students,
            'title' => 'All Students'
        ]);
    }

    /**
     * Show create form / handle create
     */
    public function create() {
        $this->requireLogin();

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $studentId = trim($_POST['student_id'] ?? '');
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if (empty($studentId) || empty($name) || empty($email)) {
                $error = 'All fields are required.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Please enter a valid email address.';
            } else {
                $studentModel = $this->model('Student');
                try {
                    if ($studentModel->create($studentId, $name, $email)) {
                        $this->redirect('student/index');
                        return;
                    } else {
                        $error = 'Something went wrong. Please try again.';
                    }
                } catch (PDOException $e) {
                    if ($e->getCode() == 23000) {
                        $error = 'A student with this Student ID already exists.';
                    } else {
                        $error = 'Database error. Please try again.';
                    }
                }
            }
        }

        $this->view('students/create', [
            'error' => $error,
            'success' => $success,
            'title' => 'Add Student'
        ]);
    }

    /**
     * Delete a student
     */
    public function delete($id = null) {
        $this->requireLogin();

        if ($id) {
            $studentModel = $this->model('Student');
            $studentModel->delete($id);
        }

        $this->redirect('student/index');
    }
}
