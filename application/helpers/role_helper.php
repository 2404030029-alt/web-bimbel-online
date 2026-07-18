<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function is_admin()
{
    $ci = &get_instance();
    return $ci->session->userdata('role') === 'admin';
}

function enforce_admin()
{
    if (!is_admin()) {
        // For AJAX or POST requests, show error; otherwise redirect with message
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json', TRUE, 403);
            echo json_encode(array('error' => 'Forbidden'));
            exit;
        }
        show_error('Akses ditolak: hanya admin yang dapat melakukan aksi ini.', 403);
    }
}

function is_teacher()
{
    $ci = &get_instance();
    return $ci->session->userdata('role') === 'pengajar';
}

function is_teacher_or_admin()
{
    return is_admin() || is_teacher();
}

function enforce_teacher_or_admin()
{
    if (!is_teacher_or_admin()) {
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json', TRUE, 403);
            echo json_encode(array('error' => 'Forbidden'));
            exit;
        }
        show_error('Akses ditolak: hanya pengajar atau admin yang dapat melakukan aksi ini.', 403);
    }
}
