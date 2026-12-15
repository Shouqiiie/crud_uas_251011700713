document.addEventListener('DOMContentLoaded', function () {
  // DataTables initialization (admin table)
  if (typeof window.jQuery !== 'undefined' && typeof window.jQuery.fn.DataTable !== 'undefined') {
    const tableEl = window.jQuery('#aplikasiTable');
    if (tableEl.length && tableEl.find('tbody tr td').length > 1) {
      tableEl.DataTable({
        pageLength: 10,
        order: [[0, 'desc']],
        columnDefs: [
          { orderable: false, searchable: false, targets: [1, 6] }
        ],
        language: {
          search: 'Cari:',
          lengthMenu: 'Tampilkan _MENU_ data',
          info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
          infoEmpty: 'Menampilkan 0 data',
          infoFiltered: '(difilter dari _MAX_ total data)',
          zeroRecords: 'Tidak ada data aplikasi yang cocok.',
          emptyTable: 'Belum ada data aplikasi mobile.',
          paginate: {
            first: 'Awal',
            last: 'Akhir',
            next: 'Berikutnya',
            previous: 'Sebelumnya'
          }
        }
      });
    }
  }

  // Image preview before upload
  const fileInput = document.getElementById('gambar');
  const previewImg = document.getElementById('gambarPreview');
  const previewHint = document.getElementById('gambarPreviewHint');
  if (fileInput && previewImg) {
    fileInput.addEventListener('change', function () {
      const file = this.files && this.files[0];
      if (!file) {
        return;
      }
      if (!['image/jpeg', 'image/png'].includes(file.type)) {
        if (previewHint) {
          previewHint.textContent = 'Format file harus JPG atau PNG.';
        }
        return;
      }
      const reader = new FileReader();
      reader.onload = function (e) {
        previewImg.src = e.target.result;
        previewImg.classList.remove('d-none');
        if (previewHint) {
          previewHint.textContent = 'Pratinjau: ' + file.name;
        }
      };
      reader.readAsDataURL(file);
    });
  }

  // Delete confirmation modal
  const deleteModalEl = document.getElementById('deleteModal');
  if (deleteModalEl) {
    deleteModalEl.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget;
      if (!button) return;
      const action = button.getAttribute('data-action');
      const appName = button.getAttribute('data-name') || 'aplikasi ini';
      const form = document.getElementById('deleteForm');
      const nameTarget = document.getElementById('deleteAppName');
      if (form && action) {
        form.setAttribute('action', action);
      }
      if (nameTarget) {
        nameTarget.textContent = appName;
      }
    });
  }
});
