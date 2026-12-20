<?php

declare(strict_types=1);

if (!extension_loaded('zip')) {
    fwrite(STDERR, "Ekstensi PHP 'zip' (ZipArchive) harus aktif di php.ini.\n");
    exit(1);
}

$namaFileZip = 'sembada-caffe-eatery.zip';
$zip = new ZipArchive();

if ($zip->open($namaFileZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "Gagal membuat arsip ZIP: {$namaFileZip}\n");
    exit(1);
}

$akarProyek = realpath(dirname(__DIR__)) ?: dirname(__DIR__);
$abaikanFolder = ['vendor', 'node_modules', '.git', '.next'];
$jumlahFile = 0;

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($akarProyek, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

foreach ($iterator as $infoFile) {
    /** @var SplFileInfo $infoFile */
    if (!$infoFile->isFile()) {
        continue;
    }

    $jalurPenuh = $infoFile->getRealPath();
    if ($jalurPenuh === false) {
        continue;
    }

    $jalurRelatif = str_replace('\\', '/', substr($jalurPenuh, strlen($akarProyek) + 1));
    if ($jalurRelatif === basename($namaFileZip)) {
        continue;
    }

    $lewati = false;
    foreach ($abaikanFolder as $prefixAbaikan) {
        if (str_starts_with($jalurRelatif, $prefixAbaikan . '/')) {
            $lewati = true;
            break;
        }
    }

    if ($lewati) {
        continue;
    }

    $zip->addFile($jalurPenuh, 'sembada-caffe-eatery/' . $jalurRelatif);
    $jumlahFile++;
}

$zip->close();
fwrite(STDOUT, "Berhasil mengemas {$jumlahFile} file ke dalam {$namaFileZip}\n");
