<button type="button" class="event-row" data-bs-toggle="modal" data-bs-target="#acara-<?= $e['slug'] ?>">
    <time class="row-date" datetime="<?= $e['event_date'] ?>"><b><?= date('j', strtotime($e['event_date'])) ?></b><?= bulan_singkat($e['event_date']) ?></time>
    <span class="row-body"><strong><?= esc($e['event_name']) ?></strong><span><?= esc($e['venue']) ?>, <?= esc($e['address']) ?></span></span>
    <span class="row-price"><?= rupiah($e['price_from']) ?></span>
    <span class="row-go">Lihat tiket</span>
</button>
