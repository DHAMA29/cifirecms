<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ruangkelas_model extends CI_Model
{
    private $table_ruang = 'tb_ruang_kelas';
    private $table_dosen = 'tb_dosen';
    private $table_jadwal = 'tb_jadwal_kelas';

    // ========================================
    // CRUD RUANG KELAS
    // ========================================

    public function get_all_ruang($status = null)
    {
        $this->db->order_by('gedung', 'ASC');
        $this->db->order_by('kode_ruang', 'ASC');
        
        if ($status !== null) {
            $this->db->where('status', $status);
        }
        
        return $this->db->get($this->table_ruang)->result_array();
    }

    public function get_ruang_by_id($id)
    {
        return $this->db->get_where($this->table_ruang, ['id' => $id])->row_array();
    }

    public function get_ruang_by_kode($kode)
    {
        return $this->db->get_where($this->table_ruang, ['kode_ruang' => $kode])->row_array();
    }

    public function insert_ruang($data)
    {
        return $this->db->insert($this->table_ruang, $data);
    }

    public function update_ruang($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table_ruang, $data);
    }

    public function delete_ruang($id)
    {
        // Cek apakah ada jadwal yang menggunakan ruangan ini
        $jadwal = $this->db->get_where($this->table_jadwal, ['id_ruang' => $id])->num_rows();
        
        if ($jadwal > 0) {
            return ['status' => false, 'message' => 'Ruang tidak dapat dihapus karena masih memiliki jadwal.'];
        }
        
        $this->db->where('id', $id);
        $delete = $this->db->delete($this->table_ruang);
        
        return ['status' => $delete, 'message' => $delete ? 'Ruang berhasil dihapus.' : 'Gagal menghapus ruang.'];
    }

    public function datatable_ruang($action, $type = 'count')
    {
        $columns = ['id', 'kode_ruang', 'nama_ruang', 'gedung', 'kapasitas', 'status'];
        
        $this->db->from($this->table_ruang);
        
        // Search
        if ($this->input->post('search')['value']) {
            $search = $this->input->post('search')['value'];
            $this->db->group_start();
            $this->db->like('kode_ruang', $search);
            $this->db->or_like('nama_ruang', $search);
            $this->db->or_like('gedung', $search);
            $this->db->group_end();
        }
        
        // Order
        if ($this->input->post('order')) {
            $this->db->order_by($columns[$this->input->post('order')[0]['column']], $this->input->post('order')[0]['dir']);
        } else {
            $this->db->order_by('id', 'DESC');
        }
        
        if ($type == 'count') {
            return $this->db->count_all_results();
        } else {
            if ($this->input->post('length') != -1) {
                $this->db->limit($this->input->post('length'), $this->input->post('start'));
            }
            return $this->db->get()->result_array();
        }
    }

    // ========================================
    // CRUD DOSEN
    // ========================================

    public function get_all_dosen($status = 'aktif')
    {
        $this->db->order_by('nama_dosen', 'ASC');
        if ($status !== null) {
            $this->db->where('status', $status);
        }
        return $this->db->get($this->table_dosen)->result_array();
    }

    public function get_dosen_by_id($id)
    {
        return $this->db->get_where($this->table_dosen, ['id' => $id])->row_array();
    }

    public function insert_dosen($data)
    {
        return $this->db->insert($this->table_dosen, $data);
    }

    public function update_dosen($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table_dosen, $data);
    }

    public function delete_dosen($id)
    {
        // Cek apakah ada jadwal dengan dosen ini
        $jadwal = $this->db->get_where($this->table_jadwal, ['id_dosen' => $id])->num_rows();
        
        if ($jadwal > 0) {
            return ['status' => false, 'message' => 'Dosen tidak dapat dihapus karena masih memiliki jadwal.'];
        }
        
        $this->db->where('id', $id);
        $delete = $this->db->delete($this->table_dosen);
        
        return ['status' => $delete, 'message' => $delete ? 'Dosen berhasil dihapus.' : 'Gagal menghapus dosen.'];
    }

    public function datatable_dosen($action, $type = 'count')
    {
        $columns = ['id', 'kode_dosen', 'nama_dosen', 'mata_kuliah', 'fakultas', 'status'];
        
        $this->db->from($this->table_dosen);
        
        // Search
        if ($this->input->post('search')['value']) {
            $search = $this->input->post('search')['value'];
            $this->db->group_start();
            $this->db->like('kode_dosen', $search);
            $this->db->or_like('nama_dosen', $search);
            $this->db->or_like('mata_kuliah', $search);
            $this->db->or_like('fakultas', $search);
            $this->db->group_end();
        }
        
        // Order
        if ($this->input->post('order')) {
            $this->db->order_by($columns[$this->input->post('order')[0]['column']], $this->input->post('order')[0]['dir']);
        } else {
            $this->db->order_by('id', 'DESC');
        }
        
        if ($type == 'count') {
            return $this->db->count_all_results();
        } else {
            if ($this->input->post('length') != -1) {
                $this->db->limit($this->input->post('length'), $this->input->post('start'));
            }
            return $this->db->get()->result_array();
        }
    }

    // ========================================
    // CRUD JADWAL KELAS
    // ========================================

    public function get_all_jadwal($status = 'aktif')
    {
        $this->db->select('tj.*, tr.kode_ruang, tr.nama_ruang, tr.gedung, td.nama_dosen, td.mata_kuliah, td.fakultas');
        $this->db->from($this->table_jadwal . ' tj');
        $this->db->join($this->table_ruang . ' tr', 'tj.id_ruang = tr.id');
        $this->db->join($this->table_dosen . ' td', 'tj.id_dosen = td.id');
        
        if ($status !== null) {
            $this->db->where('tj.status', $status);
        }
        
        $this->db->order_by('FIELD(tj.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu")');
        $this->db->order_by('tj.jam_mulai', 'ASC');
        
        return $this->db->get()->result_array();
    }

    public function get_jadwal_by_id($id)
    {
        $this->db->select('tj.*, tr.kode_ruang, tr.nama_ruang, tr.gedung, td.nama_dosen, td.mata_kuliah, td.fakultas');
        $this->db->from($this->table_jadwal . ' tj');
        $this->db->join($this->table_ruang . ' tr', 'tj.id_ruang = tr.id');
        $this->db->join($this->table_dosen . ' td', 'tj.id_dosen = td.id');
        $this->db->where('tj.id', $id);
        
        return $this->db->get()->row_array();
    }

    public function get_jadwal_by_hari($hari)
    {
        $this->db->select('tj.*, tr.kode_ruang, tr.nama_ruang, tr.gedung, tr.lantai, tr.kapasitas, td.nama_dosen, td.mata_kuliah, td.fakultas');
        $this->db->from($this->table_jadwal . ' tj');
        $this->db->join($this->table_ruang . ' tr', 'tj.id_ruang = tr.id');
        $this->db->join($this->table_dosen . ' td', 'tj.id_dosen = td.id');
        $this->db->where('tj.hari', $hari);
        $this->db->where('tj.status', 'aktif');
        $this->db->where('tr.status', 'aktif');
        $this->db->order_by('tj.jam_mulai', 'ASC');
        
        return $this->db->get()->result_array();
    }

    public function get_jadwal_detail_by_ruang($id_ruang)
    {
        $now = date('H:i:s');
        $today = date('Y-m-d');
        
        // Hari sekarang dalam bahasa Indonesia
        $hari_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $hari_sekarang = $hari_map[date('l')];
        
        // Get info ruang
        $ruang = $this->get_ruang_by_id($id_ruang);
        
        if (!$ruang) {
            return null;
        }
        
        // Get semua jadwal ruang ini
        $this->db->select('tj.*, td.nama_dosen, td.mata_kuliah, td.fakultas');
        $this->db->from($this->table_jadwal . ' tj');
        $this->db->join($this->table_dosen . ' td', 'tj.id_dosen = td.id');
        $this->db->where('tj.id_ruang', $id_ruang);
        $this->db->where('tj.status', 'aktif');
        $this->db->order_by('FIELD(tj.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu")');
        $this->db->order_by('tj.jam_mulai', 'ASC');
        
        $jadwal = $this->db->get()->result_array();
        
        // Add status real-time untuk setiap jadwal
        foreach ($jadwal as &$j) {
            // Cek apakah jadwal ini untuk hari ini
            if ($j['hari'] == $hari_sekarang) {
                // Filter: either recurring (tanggal IS NULL) or specific date matches today
                $is_today = (empty($j['tanggal']) || $j['tanggal'] == $today);
                
                if ($is_today) {
                    // Convert time strings to timestamps for proper comparison
                    $now_time = strtotime($now);
                    $mulai_time = strtotime($j['jam_mulai']);
                    $selesai_time = strtotime($j['jam_selesai']);
                    
                    // Handle midnight crossover (e.g., 23:00-01:00)
                    if ($selesai_time < $mulai_time) {
                        // Schedule crosses midnight
                        if ($now_time >= $mulai_time || $now_time <= $selesai_time) {
                            $j['status_ruang'] = 'berlangsung';
                            $j['badge_class'] = 'danger';
                            $j['badge_text'] = 'Sedang Berlangsung';
                        } elseif ($now_time < $mulai_time) {
                            $diff_minutes = ($mulai_time - $now_time) / 60;
                            if ($diff_minutes <= 30) {
                                $j['status_ruang'] = 'disiapkan';
                                $j['badge_class'] = 'warning';
                                $j['badge_text'] = 'Sedang Disiapkan';
                            } else {
                                $j['status_ruang'] = 'tersedia';
                                $j['badge_class'] = 'info';
                                $j['badge_text'] = 'Akan Digunakan';
                            }
                        } else {
                            $j['status_ruang'] = 'selesai';
                            $j['badge_class'] = 'success';
                            $j['badge_text'] = 'Selesai';
                        }
                    } else {
                        // Normal schedule (doesn't cross midnight)
                        if ($now_time < $mulai_time) {
                            $diff_minutes = ($mulai_time - $now_time) / 60;
                            if ($diff_minutes <= 30) {
                                $j['status_ruang'] = 'disiapkan';
                                $j['badge_class'] = 'warning';
                                $j['badge_text'] = 'Sedang Disiapkan';
                            } else {
                                $j['status_ruang'] = 'tersedia';
                                $j['badge_class'] = 'info';
                                $j['badge_text'] = 'Akan Digunakan';
                            }
                        } elseif ($now_time >= $mulai_time && $now_time <= $selesai_time) {
                            $j['status_ruang'] = 'berlangsung';
                            $j['badge_class'] = 'danger';
                            $j['badge_text'] = 'Sedang Berlangsung';
                        } else {
                            $j['status_ruang'] = 'selesai';
                            $j['badge_class'] = 'success';
                            $j['badge_text'] = 'Selesai';
                        }
                    }
                    $j['is_today'] = true;
                } else {
                    $j['is_today'] = false;
                    $j['status_ruang'] = 'terjadwal';
                    $j['badge_class'] = 'secondary';
                    $j['badge_text'] = 'Terjadwal';
                }
            } else {
                $j['is_today'] = false;
                $j['status_ruang'] = 'terjadwal';
                $j['badge_class'] = 'secondary';
                $j['badge_text'] = 'Terjadwal';
            }
        }
        
        return [
            'nama_ruang' => $ruang['nama_ruang'],
            'kode_ruang' => $ruang['kode_ruang'],
            'gedung' => $ruang['gedung'],
            'lantai' => $ruang['lantai'],
            'kapasitas' => $ruang['kapasitas'],
            'status' => $ruang['status'],
            'hari_sekarang' => $hari_sekarang,
            'jadwal' => $jadwal
        ];
    }

    public function get_jadwal_by_gedung($gedung, $hari = null)
    {
        $this->db->select('tj.*, tr.kode_ruang, tr.nama_ruang, tr.gedung, tr.kapasitas, td.nama_dosen, td.mata_kuliah, td.fakultas');
        $this->db->from($this->table_jadwal . ' tj');
        $this->db->join($this->table_ruang . ' tr', 'tj.id_ruang = tr.id');
        $this->db->join($this->table_dosen . ' td', 'tj.id_dosen = td.id');
        $this->db->where('tr.gedung', $gedung);
        $this->db->where('tj.status', 'aktif');
        $this->db->where('tr.status', 'aktif');
        
        if ($hari !== null) {
            $this->db->where('tj.hari', $hari);
        }
        
        $this->db->order_by('FIELD(tj.hari, "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu")');
        $this->db->order_by('tj.jam_mulai', 'ASC');
        
        return $this->db->get()->result_array();
    }

    public function insert_jadwal($data)
    {
        // Validasi bentrok ruang
        $bentrok_ruang = $this->cek_bentrok_jadwal(
            $data['id_ruang'], 
            $data['hari'], 
            $data['jam_mulai'], 
            $data['jam_selesai'],
            null, // id_jadwal untuk update
            $data['tanggal'] ?? null
        );
        
        if ($bentrok_ruang) {
            return [
                'status' => false, 
                'message' => 'Jadwal bentrok! Ruang sudah digunakan pada waktu tersebut.',
                'conflict' => $bentrok_ruang
            ];
        }
        
        // Validasi bentrok dosen
        $bentrok_dosen = $this->cek_bentrok_dosen(
            $data['id_dosen'],
            $data['hari'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            null,
            $data['tanggal'] ?? null
        );
        
        if ($bentrok_dosen) {
            return [
                'status' => false,
                'message' => 'Jadwal bentrok! Dosen sudah mengajar di ruang lain pada waktu tersebut.',
                'conflict' => $bentrok_dosen
            ];
        }
        
        $insert = $this->db->insert($this->table_jadwal, $data);
        return [
            'status' => $insert, 
            'message' => $insert ? 'Jadwal berhasil ditambahkan.' : 'Gagal menambahkan jadwal.'
        ];
    }

    public function update_jadwal($id, $data)
    {
        // Validasi bentrok ruang (kecuali dengan diri sendiri)
        $bentrok_ruang = $this->cek_bentrok_jadwal(
            $data['id_ruang'], 
            $data['hari'], 
            $data['jam_mulai'], 
            $data['jam_selesai'], 
            $id,
            $data['tanggal'] ?? null
        );
        
        if ($bentrok_ruang) {
            return [
                'status' => false, 
                'message' => 'Jadwal bentrok! Ruang sudah digunakan pada waktu tersebut.',
                'conflict' => $bentrok_ruang
            ];
        }
        
        // Validasi bentrok dosen
        $bentrok_dosen = $this->cek_bentrok_dosen(
            $data['id_dosen'],
            $data['hari'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $id,
            $data['tanggal'] ?? null
        );
        
        if ($bentrok_dosen) {
            return [
                'status' => false,
                'message' => 'Jadwal bentrok! Dosen sudah mengajar di ruang lain pada waktu tersebut.',
                'conflict' => $bentrok_dosen
            ];
        }
        
        $this->db->where('id', $id);
        $update = $this->db->update($this->table_jadwal, $data);
        
        return [
            'status' => $update, 
            'message' => $update ? 'Jadwal berhasil diupdate.' : 'Gagal mengupdate jadwal.'
        ];
    }

    public function delete_jadwal($id)
    {
        $this->db->where('id', $id);
        $delete = $this->db->delete($this->table_jadwal);
        
        return ['status' => $delete, 'message' => $delete ? 'Jadwal berhasil dihapus.' : 'Gagal menghapus jadwal.'];
    }

    /**
     * Cek bentrok jadwal dengan logic yang akurat
     * Bentrok terjadi jika:
     * 1. Ruang sama
     * 2. Hari sama (untuk recurring) atau Tanggal sama (untuk specific date)
     * 3. Waktu overlap: (jam_mulai < existing_jam_selesai) AND (jam_selesai > existing_jam_mulai)
     */
    private function cek_bentrok_jadwal($id_ruang, $hari, $jam_mulai, $jam_selesai, $exclude_id = null, $tanggal = null)
    {
        $this->db->select('tj.*, td.nama_dosen, td.mata_kuliah, tr.nama_ruang');
        $this->db->from($this->table_jadwal . ' tj');
        $this->db->join($this->table_dosen . ' td', 'td.id = tj.id_dosen');
        $this->db->join($this->table_ruang . ' tr', 'tr.id = tj.id_ruang');
        $this->db->where('tj.id_ruang', $id_ruang);
        $this->db->where('tj.hari', $hari);
        $this->db->where('tj.status', 'aktif');
        
        // Filter berdasarkan tanggal
        if (!empty($tanggal)) {
            // Jika jadwal baru punya tanggal spesifik, cek:
            // 1. Jadwal recurring (tanggal IS NULL) - BENTROK
            // 2. Jadwal dengan tanggal sama - BENTROK
            $this->db->group_start();
            $this->db->where('tj.tanggal IS NULL'); // Recurring schedule
            $this->db->or_where('tj.tanggal', $tanggal); // Same date
            $this->db->group_end();
        } else {
            // Jika jadwal baru recurring (tanggal NULL), bentrok dengan SEMUA jadwal di hari itu
            // Karena akan repeat setiap minggu
        }
        
        // Cek overlap waktu menggunakan interval logic
        // Overlap jika: (new_start < existing_end) AND (new_end > existing_start)
        $this->db->group_start();
        $this->db->where("tj.jam_mulai < '$jam_selesai'");
        $this->db->where("tj.jam_selesai > '$jam_mulai'");
        $this->db->group_end();
        
        if ($exclude_id !== null) {
            $this->db->where('tj.id !=', $exclude_id);
        }
        
        $result = $this->db->get()->row_array();
        
        return $result; // Return conflict data or null
    }

    private function cek_bentrok_dosen($id_dosen, $hari, $jam_mulai, $jam_selesai, $exclude_id = null, $tanggal = null)
    {
        $this->db->select('tj.*, td.nama_dosen, td.mata_kuliah, tr.nama_ruang, tr.gedung');
        $this->db->from($this->table_jadwal . ' tj');
        $this->db->join($this->table_dosen . ' td', 'td.id = tj.id_dosen');
        $this->db->join($this->table_ruang . ' tr', 'tr.id = tj.id_ruang');
        $this->db->where('tj.id_dosen', $id_dosen);
        $this->db->where('tj.hari', $hari);
        $this->db->where('tj.status', 'aktif');
        
        // Filter berdasarkan tanggal
        if (!empty($tanggal)) {
            $this->db->group_start();
            $this->db->where('tj.tanggal IS NULL');
            $this->db->or_where('tj.tanggal', $tanggal);
            $this->db->group_end();
        }
        
        // Cek overlap waktu
        $this->db->group_start();
        $this->db->where("tj.jam_mulai < '$jam_selesai'");
        $this->db->where("tj.jam_selesai > '$jam_mulai'");
        $this->db->group_end();
        
        if ($exclude_id !== null) {
            $this->db->where('tj.id !=', $exclude_id);
        }
        
        $result = $this->db->get()->row_array();
        
        return $result; // Return conflict data or null
    }

    public function datatable_jadwal($action, $type = 'count')
    {
        $columns = ['tj.id', 'tr.kode_ruang', 'td.nama_dosen', 'td.mata_kuliah', 'tj.hari', 'tj.jam_mulai', 'tj.status'];
        
        $this->db->select('tj.*, tr.kode_ruang, tr.gedung, td.nama_dosen, td.mata_kuliah');
        $this->db->from($this->table_jadwal . ' tj');
        $this->db->join($this->table_ruang . ' tr', 'tj.id_ruang = tr.id');
        $this->db->join($this->table_dosen . ' td', 'tj.id_dosen = td.id');
        
        // Search
        if ($this->input->post('search')['value']) {
            $search = $this->input->post('search')['value'];
            $this->db->group_start();
            $this->db->like('tr.kode_ruang', $search);
            $this->db->or_like('td.nama_dosen', $search);
            $this->db->or_like('td.mata_kuliah', $search);
            $this->db->or_like('tj.hari', $search);
            $this->db->group_end();
        }
        
        // Order
        if ($this->input->post('order')) {
            $this->db->order_by($columns[$this->input->post('order')[0]['column']], $this->input->post('order')[0]['dir']);
        } else {
            $this->db->order_by('tj.id', 'DESC');
        }
        
        if ($type == 'count') {
            return $this->db->count_all_results();
        } else {
            if ($this->input->post('length') != -1) {
                $this->db->limit($this->input->post('length'), $this->input->post('start'));
            }
            return $this->db->get()->result_array();
        }
    }

    // ========================================
    // UTILITY FUNCTIONS
    // ========================================

    public function get_nama_hari($date = null)
    {
        $hari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        
        $day = $date ? date('l', strtotime($date)) : date('l');
        return $hari[$day];
    }

    public function get_statistik()
    {
        $stats = [];
        
        // Total ruang kelas
        $stats['total_ruang'] = $this->db->count_all($this->table_ruang);
        $stats['ruang_aktif'] = $this->db->where('status', 'aktif')->count_all_results($this->table_ruang);
        
        // Total dosen
        $stats['total_dosen'] = $this->db->count_all($this->table_dosen);
        $stats['dosen_aktif'] = $this->db->where('status', 'aktif')->count_all_results($this->table_dosen);
        
        // Total jadwal
        $stats['total_jadwal'] = $this->db->count_all($this->table_jadwal);
        $stats['jadwal_aktif'] = $this->db->where('status', 'aktif')->count_all_results($this->table_jadwal);
        
        // Statistik per gedung
        $stats['per_gedung'] = $this->db->select('gedung, COUNT(*) as total')
                                        ->group_by('gedung')
                                        ->get($this->table_ruang)
                                        ->result_array();
        
        return $stats;
    }

    // ========================================
    // JADWAL METHODS
    // ========================================

    /**
     * Get jadwal for specific ruang and hari
     * Returns current active jadwal based on time
     */
    public function get_jadwal_by_ruang_hari($id_ruang, $hari)
    {
        $now = date('H:i:s');
        $today = date('Y-m-d');
        
        $this->db->select('j.*, d.nama_dosen, d.nip, d.mata_kuliah, r.nama_ruang, r.gedung');
        $this->db->from($this->table_jadwal . ' j');
        $this->db->join($this->table_dosen . ' d', 'd.id = j.id_dosen');
        $this->db->join($this->table_ruang . ' r', 'r.id = j.id_ruang');
        $this->db->where('j.id_ruang', $id_ruang);
        $this->db->where('j.hari', $hari);
        $this->db->where('j.status', 'aktif');
        
        // Filter: either recurring (tanggal IS NULL) or specific date
        $this->db->group_start();
        $this->db->where('j.tanggal IS NULL');
        $this->db->or_where('j.tanggal', $today);
        $this->db->group_end();
        
        $this->db->order_by('j.jam_mulai', 'ASC');
        
        $jadwal = $this->db->get()->result_array();
        
        // Add status field based on current time
        foreach ($jadwal as &$j) {
            if ($now < $j['jam_mulai']) {
                // 30 menit sebelum mulai = sedang disiapkan
                $diff_minutes = (strtotime($j['jam_mulai']) - strtotime($now)) / 60;
                if ($diff_minutes <= 30) {
                    $j['status_ruang'] = 'disiapkan';
                } else {
                    $j['status_ruang'] = 'tersedia';
                }
            } elseif ($now >= $j['jam_mulai'] && $now <= $j['jam_selesai']) {
                $j['status_ruang'] = 'berlangsung';
            } else {
                $j['status_ruang'] = 'selesai';
            }
        }
        
        return $jadwal;
    }

    /**
     * Get current active jadwal (happening now)
     */
    public function get_jadwal_hari_ini()
    {
        $now = date('H:i:s');
        $today = date('Y-m-d');
        
        // Convert day name to Indonesian
        $hari_map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        $hari = $hari_map[date('l')];
        
        $this->db->select('j.*, d.nama_dosen, d.nip, d.mata_kuliah, r.nama_ruang, r.gedung, r.lantai, r.kode_ruang');
        $this->db->from($this->table_jadwal . ' j');
        $this->db->join($this->table_dosen . ' d', 'd.id = j.id_dosen');
        $this->db->join($this->table_ruang . ' r', 'r.id = j.id_ruang');
        $this->db->where('j.hari', $hari);
        $this->db->where('j.status', 'aktif');
        
        // Filter: either recurring or specific date
        $this->db->group_start();
        $this->db->where('j.tanggal IS NULL');
        $this->db->or_where('j.tanggal', $today);
        $this->db->group_end();
        
        $this->db->order_by('j.jam_mulai', 'ASC');
        
        $jadwal = $this->db->get()->result_array();
        
        // Add status field
        foreach ($jadwal as &$j) {
            // Convert time strings to timestamps for proper comparison
            $now_time = strtotime($now);
            $mulai_time = strtotime($j['jam_mulai']);
            $selesai_time = strtotime($j['jam_selesai']);
            
            // Handle midnight crossover
            if ($selesai_time < $mulai_time) {
                // Schedule crosses midnight
                $is_now = ($now_time >= $mulai_time || $now_time <= $selesai_time);
                $is_done = ($now_time > $selesai_time && $now_time < $mulai_time);
                $is_next = !$is_now && !$is_done;
            } else {
                // Normal schedule
                $is_now = ($now_time >= $mulai_time && $now_time <= $selesai_time);
                $is_next = ($now_time < $mulai_time);
                $is_done = ($now_time > $selesai_time);
            }
            
            // Status untuk dashboard
            $j['is_now'] = $is_now;
            $j['is_next'] = $is_next;
            $j['is_done'] = $is_done;
            
            // Status untuk public view
            if ($is_next) {
                $diff_minutes = ($mulai_time - $now_time) / 60;
                if ($diff_minutes <= 30) {
                    $j['status_ruang'] = 'disiapkan';
                    $j['badge_class'] = 'warning';
                } else {
                    $j['status_ruang'] = 'tersedia';
                    $j['badge_class'] = 'secondary';
                }
            } elseif ($is_now) {
                $j['status_ruang'] = 'berlangsung';
                $j['badge_class'] = 'danger';
            } else {
                $j['status_ruang'] = 'selesai';
                $j['badge_class'] = 'success';
            }
        }
        
        return $jadwal;
    }


    /**
     * Get ruangan yang bentrok pada waktu tertentu
     */
    public function get_ruangan_bentrok($hari, $jam_mulai, $jam_selesai, $exclude_id = null)
    {
        $this->db->select('id_ruang');
        $this->db->from($this->table_jadwal);
        $this->db->where('hari', $hari);
        $this->db->where('status', 'aktif');
        
        // Time overlap logic
        $this->db->group_start();
        $this->db->where("(jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')");
        $this->db->group_end();
        
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        
        return $this->db->get()->result_array();
    }

    /**
     * Get dosen yang bentrok pada waktu tertentu
     */
    public function get_dosen_bentrok($hari, $jam_mulai, $jam_selesai, $exclude_id = null)
    {
        $this->db->select('id_dosen');
        $this->db->from($this->table_jadwal);
        $this->db->where('hari', $hari);
        $this->db->where('status', 'aktif');
        
        // Time overlap logic
        $this->db->group_start();
        $this->db->where("(jam_mulai < '$jam_selesai' AND jam_selesai > '$jam_mulai')");
        $this->db->group_end();
        
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        
        return $this->db->get()->result_array();
    }
}
