<?php

if (!function_exists('pemesanan_statuses')) {
    function pemesanan_statuses()
    {
        return ['Proses', 'Siap diambil', 'Dibatalkan', 'Selesai'];
    }
}

if (!function_exists('pemesanan_status_class')) {
    function pemesanan_status_class($status)
    {
        switch ((string) $status) {
            case 'Proses':
                return 'bg-amber-50 border-amber-200 text-amber-700';
            case 'Siap diambil':
                return 'bg-green-50 border-green-200 text-green-700';
            case 'Dibatalkan':
                return 'bg-red-50 border-red-200 text-red-600';
            case 'Selesai':
                return 'bg-gray-100 border-gray-200 text-gray-600';
            default:
                return 'bg-gray-100 border-gray-200 text-gray-600';
        }
    }
}

if (!function_exists('pemesanan_pick_available_collection')) {
    function pemesanan_pick_available_collection($db, $catalogId)
    {
        $row = $db->table('collections')
            ->select('ID')
            ->where('Catalog_id', (int) $catalogId)
            ->where('Status_id', 1)
            ->where('active', 1)
            ->orderBy('ID', 'ASC')
            ->get(1)->getRow();
        return $row ? (int) $row->ID : 0;
    }
}

if (!function_exists('pemesanan_create')) {
    function pemesanan_create($memberNo, $catalogId, $pickupType = 'ambil_sendiri')
    {
        $db        = db_connect('data');
        $memberNo  = trim((string) $memberNo);
        $catalogId = (int) $catalogId;

        if ($memberNo === '' || $catalogId < 1) {
            return ['success' => false, 'message' => 'Data pemesanan tidak lengkap.'];
        }

        $catalog = $db->table('catalogs')->where('ID', $catalogId)->get()->getRow();
        if (!$catalog) {
            return ['success' => false, 'message' => 'Koleksi tidak ditemukan.'];
        }

        $duplicate = $db->table('bookinglogs')
            ->where('memberId', $memberNo)
            ->where('catalogId', $catalogId)
            ->whereIn('bookingStatus', ['Proses', 'Siap diambil'])
            ->countAllResults();
        if ($duplicate > 0) {
            return ['success' => false, 'message' => 'Anda sudah memesan koleksi ini dan masih diproses.'];
        }

        $collectionId = pemesanan_pick_available_collection($db, $catalogId);
        $now          = date('Y-m-d H:i:s');

        $db->table('bookinglogs')->insert([
            'memberId'       => $memberNo,
            'collectionId'   => $collectionId,
            'catalogId'      => $catalogId,
            'bookingDate'    => $now,
            'bookingExpired' => null,
            'Branch_id'      => null,
            'active'         => 1,
            'bookingStatus'  => 'Proses',
            'pickupType'     => $pickupType === 'kirim_kurir' ? 'kirim_kurir' : 'ambil_sendiri',
            'updatedAt'      => $now,
        ]);
        $id = $db->insertID();

        // Notifikasi petugas (Notification Center aplikasi).
        try {
            $memberName = '';
            $mrow = db_connect()->table('members')->select('Fullname')
                ->where('MemberNo', $memberNo)->limit(1)->get()->getRow();
            if ($mrow) {
                $memberName = (string) $mrow->Fullname;
            }
            $title = pemesanan_title($catalogId);
            \ApiMobile\Controllers\Notification::push(
                $db,
                'order',
                'Pesanan Buku Baru',
                ($memberName !== '' ? $memberName : $memberNo) .
                    ($title !== '' ? ' memesan "' . $title . '"' : ' memesan buku') .
                    '. Segera siapkan dari rak.',
                'pesanan'
            );
        } catch (\Throwable $e) {
            // Kegagalan notifikasi tidak boleh menggagalkan pesanan.
        }

        return ['success' => true, 'message' => 'Pesanan berhasil dibuat. Buku akan disiapkan petugas.', 'id' => $id];
    }
}

if (!function_exists('pemesanan_query')) {
    function pemesanan_query($memberNo = null, $status = null, $sort = '')
    {
        $db = db_connect('data');
        $b  = $db->table('bookinglogs b')
            ->select("
                b.*,
                cat.Title AS title,
                cat.Author AS author,
                cat.CoverURL AS cover,
                cat.CallNumber AS catalog_call_number,
                col.NomorBarcode AS barcode_no,
                COALESCE(NULLIF(col.CallNumber, ''), NULLIF(cat.CallNumber, ''), '') AS call_number,
                loc.Name AS location_name,
                m.Fullname AS member_name,
                m.Phone AS member_phone
            ")
            ->join('catalogs cat', 'cat.ID = b.catalogId', 'left')
            ->join('collections col', 'col.ID = b.collectionId', 'left')
            ->join('locations loc', 'loc.ID = col.Location_id', 'left')
            ->join('members m', 'm.MemberNo = b.memberId', 'left');

        if (!empty($memberNo)) {
            $b->where('b.memberId', trim((string) $memberNo));
        }

        if (!empty($status)) {
            if (is_array($status)) {
                $b->whereIn('b.bookingStatus', $status);
            } else {
                $b->where('b.bookingStatus', $status);
            }
        }

        if ($sort === 'shelf') {
            $b->orderBy('loc.Name', 'ASC')
                ->orderBy('call_number', 'ASC')
                ->orderBy('b.bookingDate', 'ASC');
        } else {
            $b->orderBy('b.bookingDate', 'DESC');
        }

        return $b;
    }
}

if (!function_exists('pemesanan_all')) {
    function pemesanan_all($memberNo = null, $status = null, $sort = '')
    {
        return pemesanan_query($memberNo, $status, $sort)->get()->getResult();
    }
}

if (!function_exists('pemesanan_find')) {
    function pemesanan_find($id)
    {
        $db = db_connect('data');
        return $db->table('bookinglogs b')
            ->select("
                b.*,
                cat.Title AS title,
                cat.Author AS author,
                cat.CallNumber AS catalog_call_number,
                col.NomorBarcode AS barcode_no,
                COALESCE(NULLIF(col.CallNumber, ''), NULLIF(cat.CallNumber, ''), '') AS call_number,
                loc.Name AS location_name,
                m.Fullname AS member_name,
                m.Phone AS member_phone
            ")
            ->join('catalogs cat', 'cat.ID = b.catalogId', 'left')
            ->join('collections col', 'col.ID = b.collectionId', 'left')
            ->join('locations loc', 'loc.ID = col.Location_id', 'left')
            ->join('members m', 'm.MemberNo = b.memberId', 'left')
            ->where('b.ID', (int) $id)
            ->get()->getRow();
    }
}

if (!function_exists('pemesanan_status_label')) {
    function pemesanan_status_label($status)
    {
        $map = [
            'Proses'       => 'Diproses',
            'Siap diambil' => 'Siap Diambil',
            'Dibatalkan'   => 'Dibatalkan',
            'Selesai'      => 'Selesai',
        ];
        return $map[(string) $status] ?? (string) $status;
    }
}

if (!function_exists('pemesanan_notify')) {
    function pemesanan_notify($memberNo, $title, $message, $link = '')
    {
        try {
            $db = db_connect('default');
            $member = $db->table('notifications');
            $member->insert([
                'memberId'   => trim((string) $memberNo),
                'member_id'  => null,
                'type'       => 'order',
                'title'      => mb_substr((string) $title, 0, 250),
                'message'    => (string) $message,
                'link'       => (string) $link,
                'isRead'     => 0,
                'CreateDate' => date('Y-m-d H:i:s'),
                'active'     => 1,
            ]);
        } catch (\Throwable $e) {
        }
    }
}

if (!function_exists('pemesanan_notifications')) {
    function pemesanan_notifications($memberNo, $onlyUnread = false, $limit = 20)
    {
        $db = db_connect('default');
        $b  = $db->table('notifications')
            ->where('memberId', trim((string) $memberNo))
            ->where('active', 1);
        if ($onlyUnread) {
            $b->where('isRead', 0);
        }
        return $b->orderBy('CreateDate', 'DESC')->orderBy('ID', 'DESC')->limit((int) $limit)->get()->getResult();
    }
}

if (!function_exists('pemesanan_notif_unread')) {
    function pemesanan_notif_unread($memberNo)
    {
        $db = db_connect('default');
        return (int) $db->table('notifications')
            ->where('memberId', trim((string) $memberNo))
            ->where('active', 1)
            ->where('isRead', 0)
            ->countAllResults();
    }
}

if (!function_exists('pemesanan_notif_read_all')) {
    function pemesanan_notif_read_all($memberNo)
    {
        $db = db_connect('default');
        return $db->table('notifications')
            ->where('memberId', trim((string) $memberNo))
            ->where('isRead', 0)
            ->update(['isRead' => 1]);
    }
}

if (!function_exists('pemesanan_set_siap')) {
    function pemesanan_set_siap($id, $staffId = 0, $note = '', $collectionId = 0)
    {
        $db   = db_connect('data');
        $row  = $db->table('bookinglogs')->where('ID', (int) $id)->get()->getRow();
        if (!$row) {
            return ['success' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }
        if (!in_array((string) $row->bookingStatus, ['Proses', 'Siap diambil'], true)) {
            return ['success' => false, 'message' => 'Status pesanan tidak dapat diubah menjadi Siap Diambil.'];
        }

        $now   = date('Y-m-d H:i:s');
        $data  = [
            'bookingStatus' => 'Siap diambil',
            'staffId'       => (int) $staffId,
            'staffNote'     => (string) $note,
            'preparedAt'    => $now,
            'updatedAt'     => $now,
        ];

        $collectionId = (int) $collectionId;
        if ($collectionId > 0) {
            $data['collectionId'] = $collectionId;
        }

        $db->table('bookinglogs')->where('ID', (int) $row->ID)->update($data);

        pemesanan_notify(
            $row->memberId,
            'Buku Siap Diambil',
            'Pesanan buku "' . ($row->catalogId ? pemesanan_title($row->catalogId) : '') . '" sudah siap diambil di perpustakaan.',
            site_url('member/reservasi')
        );

        return ['success' => true, 'message' => 'Pesanan ditandai Siap Diambil.'];
    }
}

if (!function_exists('pemesanan_set_batal')) {
    function pemesanan_set_batal($id, $staffId = 0, $reason = '')
    {
        $db   = db_connect('data');
        $row  = $db->table('bookinglogs')->where('ID', (int) $id)->get()->getRow();
        if (!$row) {
            return ['success' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }
        if (in_array((string) $row->bookingStatus, ['Dibatalkan', 'Selesai'], true)) {
            return ['success' => false, 'message' => 'Pesanan sudah final dan tidak dapat dibatalkan.'];
        }

        $reason = trim((string) $reason);
        if ($reason === '') {
            return ['success' => false, 'message' => 'Alasan pembatalan wajib diisi.'];
        }

        $now = date('Y-m-d H:i:s');
        $db->table('bookinglogs')->where('ID', (int) $row->ID)->update([
            'bookingStatus' => 'Dibatalkan',
            'staffId'       => (int) $staffId,
            'cancelReason'  => mb_substr($reason, 0, 65000),
            'updatedAt'     => $now,
        ]);

        pemesanan_notify(
            $row->memberId,
            'Pesanan Dibatalkan',
            'Pesanan buku "' . ($row->catalogId ? pemesanan_title($row->catalogId) : '') . '" dibatalkan. Alasan: ' . $reason,
            site_url('member/reservasi')
        );

        return ['success' => true, 'message' => 'Pesanan dibatalkan.'];
    }
}

if (!function_exists('pemesanan_set_dipenuhi')) {
    function pemesanan_set_dipenuhi($id)
    {
        $db  = db_connect('data');
        $row = $db->table('bookinglogs')->where('ID', (int) $id)->get()->getRow();
        if (!$row) {
            return ['success' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }

        $now = date('Y-m-d H:i:s');
        $db->table('bookinglogs')->where('ID', (int) $row->ID)->update([
            'bookingStatus' => 'Selesai',
            'fulfilledAt'   => $now,
            'updatedAt'     => $now,
        ]);

        pemesanan_notify(
            $row->memberId,
            'Pesanan Selesai',
            'Pesanan buku "' . ($row->catalogId ? pemesanan_title($row->catalogId) : '') . '" telah diproses menjadi peminjaman.',
            site_url('member/riwayat')
        );

        return ['success' => true, 'message' => 'Pesanan dipenuhi.'];
    }
}

if (!function_exists('pemesanan_batal_oleh_member')) {
    function pemesanan_batal_oleh_member($id, $memberNo)
    {
        $db  = db_connect('data');
        $row = $db->table('bookinglogs')->where('ID', (int) $id)->get()->getRow();
        if (!$row || (string) $row->memberId !== trim((string) $memberNo)) {
            return ['success' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }
        if (!in_array((string) $row->bookingStatus, ['Proses'], true)) {
            return ['success' => false, 'message' => 'Pesanan tidak dapat dibatalkan pada tahap ini.'];
        }

        $db->table('bookinglogs')->where('ID', (int) $row->ID)->update([
            'bookingStatus' => 'Dibatalkan',
            'cancelReason'  => 'Dibatalkan oleh anggota',
            'updatedAt'     => date('Y-m-d H:i:s'),
        ]);

        return ['success' => true, 'message' => 'Pesanan dibatalkan.'];
    }
}

if (!function_exists('pemesanan_title')) {
    function pemesanan_title($catalogId)
    {
        $db  = db_connect('data');
        $row = $db->table('catalogs')->select('Title')->where('ID', (int) $catalogId)->get()->getRow();
        return $row ? (string) $row->Title : '';
    }
}
