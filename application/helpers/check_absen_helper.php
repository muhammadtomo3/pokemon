<?php
defined('BASEPATH') OR die('No direct script access allowed!');

function check_absen_harian()
{
    $CI =& get_instance();
    $id_user = $CI->session->id_user;
    $CI->load->model('Absensi_model', 'absensi');
    $absen_user = $CI->absensi->absen_harian_user($id_user)->num_rows();
    if (!is_weekend()) {
        if ($absen_user < 2) {
            $CI->session->set_userdata('absen_warning', 'true');
        } else {
            $CI->session->set_userdata('absen_warning', 'false');
        }
    }
}

function check_jam($jam, $status)
{
    $CI =& get_instance();
    $CI->load->model('Jam_model', 'jam');

    $status = ucfirst($status);

    // Jika belum absen
    if (!$jam) {
        return [
            'status' => 'kosong',
            'html'   => '<span class="badge badge-secondary">Belum ' . $status . '</span>'
        ];
    }

    $jam_kerja = $CI->jam->db
        ->where('keterangan', $status)
        ->get('jam')
        ->row();

    // Validasi jika jam kerja tidak ditemukan
    if (!$jam_kerja) {
        return [
            'status' => 'error',
            'html'   => '<span class="badge badge-dark">' . $jam . '</span>'
        ];
    }

    // Masuk terlambat
    if ($status === 'Masuk' && $jam > $jam_kerja->finish) {
        return [
            'status' => 'telat',
            'html'   => '<span class="badge badge-danger">' . $jam . '</span>'
        ];
    }

    // Pulang lembur
    if ($status === 'Pulang' && $jam > $jam_kerja->finish) {
        return [
            'status' => 'lembur',
            'html'   => '<span class="badge badge-warning">' . $jam . '</span>'
        ];
    }

    // Normal
    return [
        'status' => 'normal',
        'html'   => '<span class="badge badge-success">' . $jam . '</span>'
    ];
}

function is_weekend($tgl = false)
{
    $tgl = @$tgl ? $tgl : date('d-m-Y');
    return in_array(date('l', strtotime($tgl)), ['Saturday', 'Sunday']);
}

/* End of File: d:\Ampps\www\project\absen-pegawai\application\helpers\check_absen_helper.php */