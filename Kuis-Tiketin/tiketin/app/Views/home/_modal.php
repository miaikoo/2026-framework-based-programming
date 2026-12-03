<div class="modal fade" id="acara-<?= $e['slug'] ?>" tabindex="-1" aria-labelledby="judul-<?= $e['slug'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        <div class="modal-body">
            <?= view('home/_poster', ['type' => $e['category']]) ?>
            <h2 id="judul-<?= $e['slug'] ?>"><?= esc($e['event_name']) ?></h2>
            <p><?= esc($e['description']) ?></p>
            <ul class="facts">
                <li><i class="bi bi-calendar-event" aria-hidden="true"></i><?= tanggal($e['event_date']) ?>, <?= $e['start_time'] ?> sampai <?= $e['end_time'] ?> WIB</li>
                <li><i class="bi bi-geo-alt" aria-hidden="true"></i><?= esc($e['venue']) ?>, <?= esc($e['address']) ?></li>
            </ul>
            <ul class="tickets">
                <?php foreach ($e['tickets'] as $t): ?>
                <li class="<?= $t['available'] > 0 ? '' : 'sold-out' ?>"><span><strong><?= esc($t['ticket_name']) ?></strong><small><?= $t['available'] > 0 ? 'Sisa ' . $t['available'] . ' tiket' : 'Tiket habis' ?></small></span><b><?= rupiah($t['price']) ?></b></li>
                <?php endforeach ?>
            </ul>
            <a class="btn btn-main w-100" href="<?= site_url('register') ?>">Daftar untuk memesan</a>
        </div>
    </div></div>
</div>
