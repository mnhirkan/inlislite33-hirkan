<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBebasPustakaLog extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nomor_surat' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'member_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'no_anggota' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
            ],
            'identitas' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'tipe_subjek' => [
                'type'       => 'ENUM',
                'constraint' => ['anggota', 'non-anggota'],
                'default'    => 'anggota',
            ],
            'keperluan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'tgl_terbit' => [
                'type' => 'DATETIME',
            ],
            'tgl_berlaku_hingga' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'pejabat_nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
            ],
            'pejabat_nip' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'pejabat_jabatan' => [
                'type'       => 'VARCHAR',
                'constraint' => '150',
                'null'       => true,
            ],
            'petugas' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'token_verifikasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '64',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'batal'],
                'default'    => 'aktif',
            ],
            'keterangan_batal' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nomor_surat', 'idx_bp_nomor');
        $this->forge->addUniqueKey('token_verifikasi', 'idx_bp_token');
        $this->forge->addKey('member_id', false, false, 'idx_bp_member');
        $this->forge->addKey('tgl_terbit', false, false, 'idx_bp_tgl');

        $this->forge->createTable('bebas_pustaka_log', true);
    }

    public function down()
    {
        $this->forge->dropTable('bebas_pustaka_log', true);
    }
}
