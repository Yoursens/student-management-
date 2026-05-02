<?php

namespace App\Controllers;

use CodeIgniter\Controller;

/**
 * AuthController
 * Handles: Landing, Login, Register, Forgot Password
 *
 * NOTE: For a full production auth system, you would:
 * 1. Create a `users` table in your database
 * 2. Create a UserModel with password hashing
 * 3. Implement proper session-based authentication
 * 4. Integrate a mailer library for password reset emails (e.g., PHPMailer)
 *
 * This controller provides the complete VIEW routing and basic structure.
 */
class AuthController extends Controller
{
    // ─────────────────────────────────────────
    // LANDING PAGE
    // ─────────────────────────────────────────
    public function index()
    {
        return view('landing');
    }

    // ─────────────────────────────────────────
    // LOGIN
    // ─────────────────────────────────────────
    public function login()
    {
        // If already logged in, redirect to dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/students');
        }

        return view('auth/login', ['validation' => null]);
    }

    public function loginPost()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/login', ['validation' => $this->validator]);
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // ── TODO: Replace this block with real DB lookup ──────────────────
        // Example using UserModel:
        //
        // $userModel = new \App\Models\UserModel();
        // $user = $userModel->where('email', $email)->first();
        //
        // if (!$user || !password_verify($password, $user['password'])) {
        //     session()->setFlashdata('error', 'Invalid email or password.');
        //     return redirect()->to('/login');
        // }
        //
        // session()->set([
        //     'logged_in' => true,
        //     'user_id'   => $user['id'],
        //     'user_name' => $user['first_name'],
        //     'user_email'=> $user['email'],
        // ]);
        // return redirect()->to('/students');
        // ─────────────────────────────────────────────────────────────────

        // DEMO: Accept any email/password for now
        session()->set([
            'logged_in'  => true,
            'user_email' => $email,
            'user_name'  => 'Admin',
        ]);
        session()->setFlashdata('success', 'Welcome back!');
        return redirect()->to('/students');
    }

    // ─────────────────────────────────────────
    // REGISTER
    // ─────────────────────────────────────────
    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/students');
        }

        return view('auth/register', ['validation' => null]);
    }

    public function registerPost()
    {
        $rules = [
            'first_name'      => 'required|min_length[2]|max_length[100]',
            'last_name'       => 'required|min_length[2]|max_length[100]',
            'username'        => 'required|min_length[3]|max_length[50]|alpha_numeric',
            'email'           => 'required|valid_email|max_length[150]',
            'password'        => 'required|min_length[8]',
            'password_confirm'=> 'required|matches[password]',
        ];

        $messages = [
            'password_confirm' => [
                'matches' => 'Passwords do not match.',
            ],
            'username' => [
                'alpha_numeric' => 'Username may only contain letters and numbers.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return view('auth/register', ['validation' => $this->validator]);
        }

        // ── TODO: Save user to database ───────────────────────────────────
        // $userModel = new \App\Models\UserModel();
        //
        // // Check if email already exists
        // if ($userModel->where('email', $this->request->getPost('email'))->countAllResults() > 0) {
        //     session()->setFlashdata('error', 'This email is already registered.');
        //     return redirect()->to('/register');
        // }
        //
        // $userModel->insert([
        //     'first_name' => esc($this->request->getPost('first_name')),
        //     'last_name'  => esc($this->request->getPost('last_name')),
        //     'username'   => esc($this->request->getPost('username')),
        //     'email'      => esc($this->request->getPost('email')),
        //     'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        // ]);
        // ─────────────────────────────────────────────────────────────────

        session()->setFlashdata('success', 'Account created! You can now log in.');
        return redirect()->to('/login');
    }

    // ─────────────────────────────────────────
    // FORGOT PASSWORD
    // ─────────────────────────────────────────
    public function forgotPassword()
    {
        return view('auth/forgot_password', ['validation' => null]);
    }

    public function forgotPasswordPost()
    {
        $rules = [
            'email' => 'required|valid_email',
        ];

        if (! $this->validate($rules)) {
            return view('auth/forgot_password', ['validation' => $this->validator]);
        }

        $email = esc($this->request->getPost('email'));

        // ── TODO: Implement real password reset ───────────────────────────
        // 1. Check if the email exists in the users table
        // 2. Generate a secure token: bin2hex(random_bytes(32))
        // 3. Store the token + expiry in a password_resets table
        // 4. Send email with reset link using PHPMailer or CI4 Email library:
        //
        // $email_service = \Config\Services::email();
        // $email_service->setTo($email);
        // $email_service->setSubject('Password Reset – EduTrack');
        // $email_service->setMessage("Click here to reset: " . base_url('/reset-password/' . $token));
        // $email_service->send();
        // ─────────────────────────────────────────────────────────────────

        // Always show success (prevent email enumeration)
        session()->setFlashdata('success', "If {$email} is registered, a reset link has been sent.");
        return redirect()->to('/forgot-password');
    }

    // ─────────────────────────────────────────
    // LOGOUT
    // ─────────────────────────────────────────
    public function logout()
    {
        session()->destroy();
        session()->setFlashdata('success', 'You have been logged out.');
        return redirect()->to('/login');
    }
}
