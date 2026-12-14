<?php
class DashboardController {
  function index() { view('dashboard', ['kartu'=>Laporan::ringkasan(), 'menipis'=>SukuCadang::menipis()]); }
}
