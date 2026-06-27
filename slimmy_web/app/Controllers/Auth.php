<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function register()
    {
        if (! $this->request->is('post')) {
            return redirect()->to('/');
        }

        $prefix   = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $email    = s_account_email($prefix);

        if ($prefix === '' || ! preg_match('/^[a-z0-9._-]+$/', str_replace('@scount.com', '', strtolower(trim($prefix))))) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Username hanya boleh huruf kecil, angka, titik, strip, dan underscore.',
            ]);
        }

        $userModel = new UserModel();

        if ($userModel->where('email', $email)->first()) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Username sudah digunakan!',
            ]);
        }

        $otp    = sprintf('%06d', mt_rand(1, 999999));
        $prefix = str_replace('@scount.com', '', strtolower(trim($prefix)));

        $userModel->insert([
            's_account_prefix' => $prefix,
            'email'            => $email,
            'password'         => password_hash($password, PASSWORD_DEFAULT),
            'role'             => 'user',
            'otp_code'         => $otp,
            'is_verified'      => 0,
        ]);

        session()->set('mock_otp', $otp);
        session()->set('mock_email', $email);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Registrasi berhasil. Silakan cek OTP.',
            'email'   => $email,
        ]);
    }

    public function otp()
    {
        if (! $this->request->is('post')) {
            return redirect()->to('/');
        }

        $email = $this->request->getPost('email');
        $code  = $this->request->getPost('otp_code');

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if ($user && $user['otp_code'] === $code) {
            $userModel->update($user['id'], [
                'is_verified' => 1,
                'otp_code'    => null,
            ]);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Verifikasi berhasil. Silakan login.',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Kode OTP tidak valid!',
        ]);
    }

    public function login()
    {
        if (! $this->request->is('post')) {
            return redirect()->to('/')->with('error', 'Silakan login melalui form S-Account.');
        }

        $prefix   = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $email    = s_account_email($prefix);

        $userModel = new UserModel();
        $user      = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            if ((int) $user['is_verified'] === 0) {
                return $this->response->setJSON([
                    'status'      => 'error',
                    'require_otp' => true,
                    'email'       => $email,
                    'message'     => 'Silakan verifikasi OTP terlebih dahulu.',
                ]);
            }

            session()->set([
                'user_id'          => $user['id'],
                's_account_prefix' => $user['s_account_prefix'],
                'role'             => $user['role'],
                'logged_in'        => true,
            ]);

            return $this->response->setJSON([
                'status'   => 'success',
                'redirect' => $user['role'] === 'admin' ? '/admin' : '/dashboard',
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'error',
            'message' => 'Username atau password salah.',
        ]);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }

    public function mockInbox()
    {
        return view('auth/mock_inbox');
    }
}
