import 'bootstrap';
import DataTable from 'datatables.net-bs5';
import Swal from 'sweetalert2';
import Chart from 'chart.js/auto';
import './employee';

window.Chart = Chart;
window.DataTable = DataTable;
window.Swal = Swal;

document.addEventListener('submit', function (event) {
    const form = event.target.closest('.delete-employee-form');
    if (!form) return;

    event.preventDefault();

    Swal.fire({
        title: form.getAttribute('data-title') || 'Delete this employee?',
        text: 'This cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
