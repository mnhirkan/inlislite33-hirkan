<?php
$db=db_connect();
$nama_perpustakaan=$db->table('settingparameters')->where('Name', 'NamaPerpustakaan')->get()->getRow()->Value?:"Perpustakaan Mitra;";
$year = date('Y');
?>
<div class="app-wrapper-footer">
    <div class="app-footer">
        <div class="app-footer__inner">
            <div class="app-footer-left">
                  &copy; <?= $year ?> <?= $nama_perpustakaan ?>. All rights reserved.
                </div>
            </div>
            <div class="app-footer-right">
                <div class="footer-copyright">
                    Modifikasi oleh: <a href="https://wa.me/6287855887556" target="_blank" rel="noopener noreferrer">Hirkan Librarian 087855887556</a>
                </div>
        </div>      
    </div>
</div>