<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function index()
    {
        redirect('login');
    }

    // =========================
    // REGISTER
    // =========================
    public function register()
    {
        // Menampilkan halaman register
        if ($this->input->method(TRUE) !== 'POST') {
            $this->load->view('auth/register');
            return;
        }

        $this->form_validation->set_rules(
            'name',
            'Nama',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[6]'
        );

        $this->form_validation->set_rules(
            'passconf',
            'Konfirmasi Password',
            'required|matches[password]'
        );

        if ($this->form_validation->run() === FALSE) {
            $response = array(
                'status' => false,
                'pesan' => strip_tags(validation_errors())
            );
        } else {
            $email = $this->input->post('email', TRUE);

            $existing = $this->db->get_where(
                'users',
                array('email' => $email)
            )->row();

            if ($existing) {
                $response = array(
                    'status' => false,
                    'pesan' => 'Email sudah terdaftar!'
                );
            } else {
                $data = array(
                    'name' => $this->input->post('name', TRUE),
                    'email' => $email,
                    'password' => password_hash(
                        $this->input->post('password'),
                        PASSWORD_DEFAULT
                    )
                );

                $this->db->insert('users', $data);

                if ($this->db->affected_rows() > 0) {
                    $response = array(
                        'status' => true,
                        'pesan' => 'Registrasi berhasil. Silakan login.',
                        'redirect' => site_url('login')
                    );
                } else {
                    $response = array(
                        'status' => false,
                        'pesan' => 'Registrasi gagal. Silakan coba lagi.'
                    );
                }
            }
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    // =========================
    // LOGIN
    // =========================
    public function login()
    {
        // Menampilkan halaman login
        if ($this->input->method(TRUE) !== 'POST') {
            $this->load->view('auth/login');
            return;
        }

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required'
        );

        if ($this->form_validation->run() === FALSE) {
            $response = array(
                'status' => false,
                'pesan' => strip_tags(validation_errors())
            );
        } else {
            $email = $this->input->post('email', TRUE);

            $user = $this->db->get_where(
                'users',
                array('email' => $email)
            )->row();

            if ($user && password_verify(
                $this->input->post('password'),
                $user->password
            )) {
                $this->session->set_userdata(array(
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'is_logged_in' => TRUE
                ));

                $response = array(
                    'status' => true,
                    'pesan' => 'Login berhasil!',
                    'redirect' => site_url('dashboard')
                );
            } else {
                $response = array(
                    'status' => false,
                    'pesan' => 'Email atau password salah!'
                );
            }
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    // =========================
    // FORGOT PASSWORD
    // =========================
    public function forgot_password()
    {
        // Menampilkan halaman forgot password
        if ($this->input->method(TRUE) !== 'POST') {
            $this->load->view('auth/forgot_password');
            return;
        }

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email'
        );

        if ($this->form_validation->run() === FALSE) {
            $response = array(
                'status' => false,
                'pesan' => strip_tags(validation_errors())
            );
        } else {
            $email = $this->input->post('email', TRUE);

            $user = $this->db->get_where(
                'users',
                array('email' => $email)
            )->row();

            if (!$user) {
                $response = array(
                    'status' => false,
                    'pesan' => 'Email tidak ditemukan!'
                );
            } else {
                $token = bin2hex(random_bytes(32));

                $this->db->where('id', $user->id);
                $this->db->update('users', array(
                    'reset_token' => $token,
                    'reset_expires_at' => date(
                        'Y-m-d H:i:s',
                        strtotime('+1 hour')
                    )
                ));

                $reset_link = site_url(
                    'reset-password/' . $token
                );

                $response = array(
                    'status' => true,
                    'pesan' => 'Link reset password berhasil dibuat.',
                    'reset_link' => $reset_link
                );
            }
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    // =========================
    // RESET PASSWORD
    // =========================
    public function reset_password($token = NULL)
    {
        if (!$token) {
            show_404();
        }

        $user = $this->db->get_where(
            'users',
            array('reset_token' => $token)
        )->row();

        if (
            !$user ||
            !$user->reset_expires_at ||
            strtotime($user->reset_expires_at) < time()
        ) {
            if ($this->input->method(TRUE) === 'POST') {
                $response = array(
                    'status' => false,
                    'pesan' => 'Token reset password tidak valid atau sudah kedaluwarsa.'
                );

                return $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
            }

            $this->session->set_flashdata(
                'error',
                'Token reset password tidak valid atau sudah kedaluwarsa.'
            );

            redirect('forgot-password');
            return;
        }

        // Menampilkan halaman reset password
        if ($this->input->method(TRUE) !== 'POST') {
            $this->load->view('auth/reset_password');
            return;
        }

        $this->form_validation->set_rules(
            'password',
            'Password Baru',
            'required|min_length[6]'
        );

        $this->form_validation->set_rules(
            'passconf',
            'Konfirmasi Password',
            'required|matches[password]'
        );

        if ($this->form_validation->run() === FALSE) {
            $response = array(
                'status' => false,
                'pesan' => strip_tags(validation_errors())
            );
        } else {
            $new_password = password_hash(
                $this->input->post('password'),
                PASSWORD_DEFAULT
            );

            $this->db->where('id', $user->id);
            $this->db->update('users', array(
                'password' => $new_password,
                'reset_token' => NULL,
                'reset_expires_at' => NULL
            ));

            $response = array(
                'status' => true,
                'pesan' => 'Password berhasil diubah. Silakan login.',
                'redirect' => site_url('login')
            );
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('login');
            return;
        }

        $this->session->sess_destroy();

        $response = array(
            'status' => true,
            'pesan' => 'Logout berhasil.',
            'redirect' => site_url('login')
        );

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
}