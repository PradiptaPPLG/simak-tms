<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->boot();

$students = DB::select("SELECT id, name, nis, status, mentor_id, account_id FROM users WHERE role = 'siswa' ORDER BY id");
foreach ($students as $s) {
    echo $s->id . ' | ' . $s->name . ' | NIS:' . $s->nis . ' | status:' . $s->status . ' | mentor_id:' . $s->mentor_id . ' | account_id:' . $s->account_id . "\n";
}
