<?php // Poster ilustrasi per kategori; diganti berkas unggahan saat modul acara dibuat. ?>
<svg class="poster" viewBox="0 0 400 260" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
<?php if ($type === 'konser'): ?>
    <rect width="400" height="260" fill="#123B72"/>
    <path d="M90 0 10 260h170zM310 0 220 260h170z" fill="#2563EB"/>
    <path d="M200 0 100 260h200z" fill="#F59E0B"/>
    <path d="M0 216h400v44H0z" fill="#0B2750"/><circle cx="200" cy="160" r="24" fill="#0B2750"/><path d="M160 260v-34q0-34 40-34t40 34v34z" fill="#0B2750"/>
<?php elseif ($type === 'seminar'): ?>
    <rect width="400" height="260" fill="#BFD4FB"/>
    <rect x="76" y="36" width="248" height="150" fill="#fff"/><path d="M76 36h248v26H76z" fill="#123B72"/>
    <rect x="100" y="84" width="84" height="78" fill="#2563EB"/><path d="M206 88h94v12h-94zM206 118h94v12h-94zM206 148h58v12h-58z" fill="#BFD4FB"/>
    <g fill="#123B72"><circle cx="70" cy="240" r="30"/><circle cx="156" cy="246" r="30"/><circle cx="330" cy="240" r="30"/></g><circle cx="244" cy="246" r="30" fill="#F59E0B"/>
<?php elseif ($type === 'festival'): ?>
    <rect width="400" height="260" fill="#F59E0B"/>
    <circle cx="200" cy="260" r="150" fill="#FCD48A"/>
    <path d="M0 24q100 70 200 0 100 70 200 0" fill="none" stroke="#123B72" stroke-width="3"/>
    <path d="m24 39 34 10-22 30zm62 18 36-2-14 36zm156-6 36 6-26 30zm72 5 36-8-8 36z" fill="#2563EB"/>
    <path d="m100 150 100-58 100 58v110H100z" fill="#fff"/><path d="m100 150 100-58v58zM100 150h50v110h-50zM250 150h50v110h-50z" fill="#123B72"/>
<?php elseif ($type === 'pendidikan'): ?>
    <rect width="400" height="260" fill="#2563EB"/>
    <g fill="none" stroke="#fff" stroke-width="6"><ellipse cx="200" cy="130" rx="130" ry="46"/><ellipse cx="200" cy="130" rx="130" ry="46" transform="rotate(60 200 130)"/><ellipse cx="200" cy="130" rx="130" ry="46" transform="rotate(120 200 130)"/></g>
    <circle cx="200" cy="130" r="26" fill="#F59E0B"/><circle cx="330" cy="130" r="13" fill="#123B72"/><circle cx="135" cy="18" r="13" fill="#123B72"/>
<?php else: ?>
    <rect width="400" height="260" fill="#DCE6F5"/><circle cx="310" cy="80" r="44" fill="#F59E0B"/>
    <path d="M0 180q120-90 230-20t170-20v120H0z" fill="#2563EB"/><path d="M0 220q140-60 250 0t150-10v50H0z" fill="#123B72"/>
    <path d="M60 260q120-70 290-50" fill="none" stroke="#fff" stroke-width="5" stroke-dasharray="16 12"/>
<?php endif ?>
</svg>
