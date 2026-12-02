<?php
/** Site settings: public read; super_admin update (mawasiliano + branding). */

function settings_get(): void {
    $row = db()->query('SELECT * FROM settings WHERE id = 1')->fetch();
    unset($row['updated_by']);
    ok($row);
}

function settings_update(array $b): void {
    $user = require_role(['super_admin']);

    $fields = ['site_name','hero_headline','hero_subheadline','phone','whatsapp','email','facebook_url','instagram_url','youtube_url','address'];
    $set = []; $params = [];
    foreach ($fields as $f) {
        if (array_key_exists($f, $b)) { $set[] = "$f = ?"; $params[] = trim($b[$f]) ?: null; }
    }
    if (!$set) fail('Hakuna kilichobadilishwa.', 422);

    $set[] = 'updated_by = ?';
    $params[] = $user['id'];
    $params[] = 1;
    db()->prepare('UPDATE settings SET ' . implode(', ', $set) . ' WHERE id = ?')->execute($params);

    ok([], 'Mipangilio imehifadhiwa.');
}

function settings_branding(): void {
    $user = require_role(['super_admin']);

    $set = []; $params = [];
    if (!empty($_FILES['logo'])) { $set[] = 'logo_path = ?'; $params[] = store_upload($_FILES['logo'], 'branding', IMAGE_EXT, MAX_IMAGE_SIZE); }
    if (!empty($_FILES['background'])) { $set[] = 'background_path = ?'; $params[] = store_upload($_FILES['background'], 'branding', IMAGE_EXT, MAX_IMAGE_SIZE); }
    if (!$set) fail('Chagua logo au background image ya kupakia.', 422);

    $set[] = 'updated_by = ?';
    $params[] = $user['id'];
    $params[] = 1;
    db()->prepare('UPDATE settings SET ' . implode(', ', $set) . ' WHERE id = ?')->execute($params);

    ok([], 'Picha za mfumo zimesasishwa.');
}
