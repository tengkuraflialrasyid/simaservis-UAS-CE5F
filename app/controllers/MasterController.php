<?php

class MasterController {

    function index($p) {

        role('Admin');

        $id = (int) ($_GET['id'] ?? 0);

        $pesan = '';

        if ($_POST) {

            try {

                if (isset($_POST['hapus'])) {

                    Master::delete($p, (int) $_POST['hapus']);

                } else {

                    Master::save($p, $id, $_POST);

                }

                go("?p=$p");

            } catch (PDOException $e) {

                $pesan = 'Gagal menyimpan data. Pastikan data tidak duplikat dan tidak sedang digunakan.';

            } catch (Exception $e) {

                $pesan = $e->getMessage();

            }

        }

        view('master', [

            'p' => $p,

            'pesan' => $pesan,

            'kolom' => Master::DATA[$p][1],

            'rows' => Master::all($p),

            'edit' => $id ? Master::find($p, $id) : []

        ]);

    }

}
