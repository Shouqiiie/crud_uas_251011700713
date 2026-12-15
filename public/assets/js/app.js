document.addEventListener('DOMContentLoaded', function () {
  // DataTables initialization (admin table)
  if (typeof window.jQuery !== 'undefined' && typeof window.jQuery.fn.DataTable !== 'undefined') {
    const tableEl = window.jQuery('#aplikasiTable');
    if (tableEl.length && tableEl.find('tbody tr td').length > 1) {
      tableEl.DataTable({
        pageLength: 6,
        lengthMenu: [6, 10, 25, 50, 100],
        layout: {
          topStart: 'search',
          topEnd: 'pageLength',
          bottomEnd: { paging: { firstLast: false, buttons: 3 } }
        },
        initComplete: function () {
          const container = this.api().table().container();
          container.querySelector('.dt-search label').classList.add('visually-hidden');
          const scroll = tableEl[0].parentElement;
          scroll.classList.add('table-responsive');
          scroll.tabIndex = 0;
          scroll.setAttribute('role', 'region');
          scroll.setAttribute('aria-label', 'Daftar aplikasi, geser untuk melihat semua kolom');
        },
        order: [[0, 'desc']],
        columnDefs: [
          { orderSequence: ['asc', 'desc'], targets: 0 },
          { orderable: false, searchable: false, targets: [1, 6] }
        ],
        language: {
          search: 'Cari aplikasi',
          searchPlaceholder: 'Cari aplikasi, developer, versi…',
          lengthMenu: '_MENU_ per halaman',
          info: '_START_–_END_ dari _TOTAL_ aplikasi',
          infoEmpty: 'Menampilkan 0 data',
          infoFiltered: '(difilter dari _MAX_ total data)',
          zeroRecords: 'Tidak ada data aplikasi yang cocok.',
          emptyTable: 'Belum ada data aplikasi mobile.',
          paginate: {
            first: 'Awal',
            last: 'Akhir',
            next: '›',
            previous: '‹'
          },
          aria: {
            paginate: { next: 'Halaman berikutnya', previous: 'Halaman sebelumnya', number: 'Halaman %d' }
          }
        }
      });
    }
  }

  const editor = document.getElementById('app-editor');
  if (editor) {
    editor.querySelectorAll('[data-preview]').forEach((target) => {
      const field = editor.elements[target.dataset.preview];
      const placeholder = target.textContent;
      function update() {
        const value = field.value.trim();
        target.textContent = value && field.name === 'versi'
          ? 'v' + value.replace(/^[vV]+/, '')
          : value || placeholder;
      }
      field.addEventListener('input', update);
      update();
    });

    const input = editor.elements.gambar;
    const image = document.getElementById('gambarPreview');
    const status = document.getElementById('image-status');
    const clear = document.getElementById('clear-image');
    const original = image.src;
    const hint = status.textContent;
    let previewUrl;

    function updateImage() {
      if (previewUrl) URL.revokeObjectURL(previewUrl);
      previewUrl = null;
      const file = input.files[0];
      clear.hidden = !file;
      const invalid = file && (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2097152);
      status.classList.toggle('text-danger', Boolean(invalid));
      status.textContent = file ? file.name : hint;
      if (invalid) {
        status.textContent += ' — Pilih JPG atau PNG maksimal 2 MB.';
      } else if (file) {
        previewUrl = URL.createObjectURL(file);
      }
      image.src = previewUrl || original;
    }

    image.addEventListener('error', () => {
      if (image.src === image.dataset.fallback) return;
      if (image.src === previewUrl) {
        status.textContent = input.files[0].name + ' — Gambar tidak dapat dibaca.';
        status.classList.add('text-danger');
        image.src = original;
      } else {
        image.src = image.dataset.fallback;
      }
    });
    input.addEventListener('change', updateImage);
    clear.addEventListener('click', () => {
      input.value = '';
      updateImage();
      input.focus();
    });
    updateImage();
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
