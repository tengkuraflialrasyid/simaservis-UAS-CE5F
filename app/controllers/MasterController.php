<?php
class MasterController {
  function index($p) {
    role('Admin'); $id = (int)($_GET['id'] ?? 0); $pesan = '';
    if ($_POST) try {
      isset($_POST['hapus']) ? Master::delete($p, (int)$_POST['hapus']) : Master::save($p, $id, $_POST);
      go("?p=$p");
    } catch (PDOException $x) { $pesan = 'Gagal: data duplikat, tidak valid, atau masih dipakai.'; }
      catch (Exception $x) { $pesan = $x->getMessage(); }
    view('master', ['p'=>$p, 'pesan'=>$pesan, 'kolom'=>Master::DATA[$p][1], 'rows'=>Master::all($p), 'edit'=>$id ? Master::find($p, $id) : []]);
  }
}
