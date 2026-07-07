import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

Alpine.start();

document.addEventListener('DOMContentLoaded', function () {
    let toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });

    let success = document.querySelector('[data-swal-success]');
    if (success) {
        toast.fire({
            icon: 'success',
            title: success.dataset.swalSuccess,
        });
    }
});
