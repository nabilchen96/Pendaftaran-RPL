$.extend(true, $.fn.dataTable.defaults, {
    language: {
        search: 'Cari:',
        searchPlaceholder: 'Cari di tabel',
        lengthMenu: 'Tampilkan _MENU_ baris',
        info: 'Menampilkan _START_–_END_ dari _TOTAL_ baris',
        infoEmpty: 'Belum ada data',
        infoFiltered: '(disaring dari _MAX_ baris)',
        zeroRecords: 'Tidak ada hasil yang cocok.',
        emptyTable: 'Belum ada data untuk ditampilkan.',
        processing: 'Memuat data…',
        paginate: {
            first: 'Awal',
            previous: 'Sebelumnya',
            next: 'Berikutnya',
            last: 'Akhir',
        },
    },
});
