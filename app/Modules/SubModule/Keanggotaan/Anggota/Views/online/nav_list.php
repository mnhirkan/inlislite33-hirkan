<style>
    .sidebar-nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .sidebar-nav-list li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 16px;
        color: #475569;
        text-decoration: none;
        font-size: .875rem;
        border-radius: 8px;
        transition: all .15s;
    }
    .sidebar-nav-list li a:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .sidebar-nav-list li a.active {
        background: #5e72e4;
        color: #fff;
    }
    .sidebar-nav-list li a i {
        width: 20px;
        text-align: center;
        font-size: 1rem;
    }
    .sidebar-nav-divider {
        height: 1px;
        background: #e2e8f0;
        margin: 8px 16px;
    }
</style>

<ul class="sidebar-nav-list">
    <li><a class="<?=($slug == 'loan')?'active':''?>" href="<?=base_url('anggota/online?slug=loan')?>">
        <i class="lnr-enter"></i> Peminjaman
    </a></li>
    <li><a class="<?=($slug == 'violation')?'active':''?>" href="<?=base_url('anggota/online?slug=violation')?>">
        <i class="lnr-flag"></i> Pelanggaran
    </a></li>
    <li><a class="<?=($slug == 'reserve')?'active':''?>" href="<?=base_url('anggota/online?slug=reserve')?>">
        <i class="lnr-cart"></i> Pemesanan
    </a></li>
    <li><a class="<?=($slug == 'request')?'active':''?>" href="<?=base_url('anggota/online?slug=request')?>">
        <i class="lnr-bookmark"></i> Usulan
    </a></li>
    <li><a class="<?=($slug == 'change_password')?'active':''?>" href="<?=base_url('anggota/online?slug=change_password')?>">
        <i class="lnr-lock"></i> Ubah Password
    </a></li>
</ul>