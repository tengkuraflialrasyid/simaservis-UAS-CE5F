
<?php

class LaporanController {

    function index() {

        role('Admin', 'Pemilik');

        $a = $_GET['dari'] ?? date('Y-m-01');
        $b = $_GET['sampai'] ?? date('Y-m-d');

        $validDate = function ($date) {
            if (!is_string($date) ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                return false;
            }

            $obj = DateTime::createFromFormat('!Y-m-d', $date);

            return $obj && $obj->format('Y-m-d') === $date;
        };

        if (!$validDate($a) || !$validDate($b) || $a > $b) {
            http_response_code(400);
            exit('Periode laporan tidak valid.');
        }

        $rows = Laporan::perTeknisi($a, $b);

        $format = $_GET['format'] ?? '';

        if ($format === 'xlsx') {
            $this->exportExcel($rows, $a, $b);
        }

        if ($format === 'pdf') {
            $this->exportPdf($rows, $a, $b);
        }

        view('laporan', compact('a', 'b', 'rows'));
    }

    private function exportExcel($rows, $a, $b) {

        if (!class_exists(
            \PhpOffice\PhpSpreadsheet\Spreadsheet::class
        )) {
            exit('PhpSpreadsheet belum terpasang. Jalankan composer install.');
        }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Laporan Servis');

        $sheet->fromArray([
            ['LAPORAN PENDAPATAN SERVIS'],
            ['TeknoFix Medan'],
            ['Periode', $a . ' sampai ' . $b],
            [],
            ['Teknisi', 'Jumlah Servis', 'Pendapatan']
        ], null, 'A1');

        $row = 6;

        foreach ($rows as $data) {

            $sheet->fromArray([
                [
                    $data['teknisi'],
                    (int) $data['jumlah'],
                    (float) $data['pendapatan']
                ]
            ], null, 'A' . $row);

            $row++;
        }

        $last = max(5, $row - 1);

        $sheet->mergeCells('A1:C1');

        $sheet->getStyle('A1:C1')
            ->getFont()
            ->setBold(true)
            ->setSize(16);

        $sheet->getStyle('A5:C5')
            ->getFont()
            ->setBold(true);

        $sheet->getStyle('A5:C5')
            ->getFill()
            ->setFillType(
                \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID
            )
            ->getStartColor()
            ->setARGB('FFEDE7F6');

        $sheet->getStyle('C6:C' . $last)
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0');

        foreach (['A', 'B', 'C'] as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->getStyle('A5:C' . $last)
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
            );

        $filename = 'laporan-servis-' . $a . '-' . $b . '.xlsx';

        // Bersihkan output buffer agar file Excel tidak rusak
      while (ob_get_level() > 0) {
    ob_end_clean();
}

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        header(
            'Content-Disposition: attachment; filename="' .
            $filename . '"'
        );

        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx(
            $spreadsheet
        );

        $writer->save('php://output');

        exit;
    }

    
private function exportPdf($rows, $a, $b) {

    if (!class_exists(\Dompdf\Dompdf::class)) {
        exit('Dompdf belum terpasang. Jalankan composer require dompdf/dompdf.');
    }

    // Hitung total pendapatan
    $total = array_sum(
        array_map(
            fn($r) => (float) $r['pendapatan'],
            $rows
        )
    );

    // Format tanggal
    $tanggalDari = date('d-m-Y', strtotime($a));
    $tanggalSampai = date('d-m-Y', strtotime($b));
    $tanggalCetak = date('d-m-Y H:i');

    // Buat isi tabel
    $tbody = '';

    if (empty($rows)) {

        $tbody = '
            <tr>
                <td colspan="3" class="empty">
                    Tidak ada data laporan pada periode ini.
                </td>
            </tr>';

    } else {

        foreach ($rows as $index => $r) {

            $tbody .= '
                <tr>
                    <td class="center">' . ($index + 1) . '</td>
                    <td>' . e($r['teknisi']) . '</td>
                    <td class="center">' . (int) $r['jumlah'] . '</td>
                    <td class="right">' . rp($r['pendapatan']) . '</td>
                </tr>';
        }
    }

    // HTML laporan PDF
    $html = '
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">

        <style>

            @page {
                margin: 35px 35px 55px 35px;
            }

            body {
                font-family: DejaVu Sans, sans-serif;
                font-size: 10px;
                color: #292334;
            }

            .header {
                text-align: center;
                margin-bottom: 20px;
            }

            .brand {
                font-size: 23px;
                font-weight: bold;
                color: #38264F;
                margin-bottom: 5px;
            }

            .subtitle {
                font-size: 12px;
                font-weight: bold;
                color: #8064A2;
            }

            .address {
                font-size: 9px;
                color: #777;
                margin-top: 5px;
            }

            .line {
                border-bottom: 2px solid #8064A2;
                margin: 15px 0;
            }

            h2 {
                text-align: center;
                font-size: 15px;
                color: #38264F;
                margin-bottom: 5px;
            }

            .period {
                text-align: center;
                color: #666;
                font-size: 10px;
                margin-bottom: 20px;
            }

            .info {
                margin-bottom: 12px;
                font-size: 9px;
                color: #555;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th {
                background-color: #38264F;
                color: white;
                padding: 10px 7px;
                text-align: center;
                font-size: 9px;
            }

            td {
                border: 1px solid #ddd;
                padding: 9px 7px;
                font-size: 9px;
            }

            tr:nth-child(even) {
                background-color: #F6F2FA;
            }

            .center {
                text-align: center;
            }

            .right {
                text-align: right;
            }

            .empty {
                text-align: center;
                color: #888;
                padding: 20px;
            }

            .summary {
                margin-top: 20px;
                width: 100%;
            }

            .summary td {
                border: none;
                padding: 8px;
            }

            .total-label {
                background-color: #EDE7F6;
                color: #38264F;
                font-weight: bold;
                text-align: right;
                font-size: 11px;
            }

            .total-value {
                background-color: #EDE7F6;
                color: #38264F;
                font-weight: bold;
                text-align: right;
                font-size: 12px;
            }

            .footer {
                margin-top: 35px;
                text-align: right;
                font-size: 9px;
                color: #666;
            }

        </style>
    </head>

    <body>

        <div class="header">

            <div class="brand">
                TEKNOFIX MEDAN
            </div>

            <div class="subtitle">
                SISTEM INFORMASI MANAJEMEN SERVIS
            </div>

            <div class="address">
                Laporan Administrasi dan Pendapatan Servis
            </div>

        </div>

        <div class="line"></div>

        <h2>LAPORAN PENDAPATAN SERVIS</h2>

        <div class="period">
            Periode ' . e($tanggalDari) . '
            sampai ' . e($tanggalSampai) . '
        </div>

        <div class="info">
            Tanggal cetak: ' . e($tanggalCetak) . '
        </div>

        <table>

            <thead>
                <tr>
                    <th width="8%">No</th>
                    <th width="42%">Nama Teknisi</th>
                    <th width="20%">Jumlah Servis</th>
                    <th width="30%">Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                ' . $tbody . '
            </tbody>

        </table>

        <table class="summary">
            <tr>
                <td width="60%"></td>

                <td width="40%" class="total-label">
                    TOTAL PENDAPATAN
                </td>
            </tr>

            <tr>
                <td></td>

                <td class="total-value">
                    ' . rp($total) . '
                </td>
            </tr>
        </table>

        <div class="footer">
            Dokumen dibuat secara otomatis oleh SIMASERVIS.
            <br>
            TeknoFix Medan
        </div>

    </body>
    </html>';

    // Konfigurasi Dompdf
    $options = new \Dompdf\Options();

    $options->set('isRemoteEnabled', false);
    $options->set('isHtml5ParserEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');

    $pdf = new \Dompdf\Dompdf($options);

    $pdf->loadHtml($html, 'UTF-8');

    $pdf->setPaper('A4', 'portrait');

    $pdf->render();

    // Tambahkan nomor halaman
    $canvas = $pdf->getCanvas();

    $canvas->page_text(
        480,
        815,
        "Halaman {PAGE_NUM} dari {PAGE_COUNT}",
        null,
        8,
        [0.35, 0.35, 0.35]
    );

    // Bersihkan output buffer
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    // Download PDF
    $pdf->stream(
        'laporan-servis-' . $a . '-' . $b . '.pdf',
        ['Attachment' => true]
    );

    exit;
}
}