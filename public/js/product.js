// Inisialisasi DataTable dan Event Handlers
$(document).ready(function() {
    
    const table = $('#productTable').DataTable({
        responsive: true,
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            zeroRecords: "Data tidak ditemukan",
            info: "Menampilkan halaman _PAGE_ dari _PAGES_",
            infoEmpty: "Tidak ada data yang tersedia",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            },
            emptyTable: "Belum ada data produk",
            loadingRecords: "Memuat data...",
            processing: "Memproses...",
            infoPostFix: "",
            thousands: ".",
            decimal: ","
        },
        order: [[0, 'asc']],
        columnDefs: [
            { 
                orderable: false, 
                targets: 5 
            }
        ],
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    //modal tambah produk
    $('#addProductForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        
        if (form.checkValidity()) {
            // ambil data
            const productData = {
                name: $('#productName').val().trim(),
                price: $('#productPrice').val(),
                stock: $('#productStock').val()
            };

            const saveBtn = $('#saveProductBtn');
            const originalBtnText = saveBtn.html();
            saveBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...');

            console.log('Data produk yang akan disimpan:', productData);

            setTimeout(function() {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Produk "' + productData.name + '" berhasil ditambahkan',
                        showConfirmButton: false,
                        timer: 2000
                    });
                } else {
                    alert('Produk berhasil ditambahkan!\n\n' + 
                          'Nama: ' + productData.name + '\n' +
                          'Harga: Rp ' + parseInt(productData.price).toLocaleString('id-ID') + '\n' +
                          'Stok: ' + productData.stock + ' unit');
                }

                form.reset();

                $('#addProductModal').modal('hide');

                saveBtn.prop('disabled', false).html(originalBtnText);

            }, 1000);

        } else {
            form.reportValidity();
        }
    });

    //reset
    $('#addProductModal').on('hidden.bs.modal', function () {
        $('#addProductForm')[0].reset();
        $('#addProductForm').removeClass('was-validated');
    });

    //detail
    $(document).on('click', '.btn-dtl', function() {
        const productId = $(this).data('id');
        const productName = $(this).closest('tr').find('td:eq(1)').text().trim();
        const productPrice = $(this).closest('tr').find('td:eq(2)').text().trim();
        const productStock = $(this).closest('tr').find('td:eq(3)').text().trim();
        const productDate = $(this).closest('tr').find('td:eq(4)').text().trim();

        // Isi konten modal detail
        const detailHTML = `
            <div class="product-detail">
                <div class="row mb-3">
                    <div class="col-4 fw-bold">ID Produk:</div>
                    <div class="col-8">${productId}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 fw-bold">Nama:</div>
                    <div class="col-8">${productName}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 fw-bold">Harga:</div>
                    <div class="col-8">${productPrice}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 fw-bold">Stok:</div>
                    <div class="col-8">${productStock}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-4 fw-bold">Tanggal Dibuat:</div>
                    <div class="col-8">${productDate}</div>
                </div>
            </div>
        `;

        $('#detailContent').html(detailHTML);
        $('#detailProductModal').modal('show');
    });

    //edit
    $(document).on('click', '.btn-edt', function() {
        const productId = $(this).data('id');
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'info',
                title: 'Coming Soon!',
                text: 'Fitur Edit Produk #' + productId + ' akan segera hadir!',
                confirmButtonText: 'OK'
            });
        } else {
            alert('Fitur Edit Produk #' + productId + ' akan segera hadir!');
        }
    });

    //delete
    $(document).on('click', '.btn-delete', function() {
        const productId = $(this).data('id');
        const productName = $(this).data('name');

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                html: 'Produk <strong>"' + productName + '"</strong> akan dihapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: 'Produk "' + productName + '" berhasil dihapus.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            });
        } else {
            if (confirm('Apakah Anda yakin ingin menghapus produk "' + productName + '"?\n\nData yang dihapus tidak dapat dikembalikan!')) {
                alert('Produk "' + productName + '" berhasil dihapus!');
            }
        }
    });

    //input harga
    $('#productPrice').on('input', function() {
        let value = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(value);
    });

    //input stok
    $('#productStock').on('input', function() {
        let value = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(value);
    });

    //validasi
    $('#productName').on('input', function() {
        const value = $(this).val();
        const minLength = 3;
        
        if (value.length > 0 && value.length < minLength) {
            $(this).addClass('is-invalid');
            if (!$(this).next('.invalid-feedback').length) {
                $(this).after('<div class="invalid-feedback">Minimal ' + minLength + ' karakter</div>');
            }
        } else {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        }
    });


});