<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Станция · Учёт оборудования</title><link rel="stylesheet" href="assets/style.css"></head><body><div id="root"></div><dialog id="dialog"></dialog><div id="toast" role="status"></div><div id="print"></div><noscript>Для работы нужен JavaScript.</noscript>
<script src="assets/qr.js"></script><script src="assets/zip.js"></script>
<script nonce="<?= $nonce ?>">
'use strict';
const local=false;
<?php foreach(['common','login','equipment_list','equipment_form','equipment_history','movements','reports','users','dictionaries','admin'] as $v) require __DIR__."/$v.php"; ?>
boot();
</script></body></html>
