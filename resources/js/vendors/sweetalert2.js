// SweetAlert
import Swal from "sweetalert2";
window.Swal = Swal;

// Toast - SweetAlert
window.toast = Swal.mixin({
    showCloseButton: true,
    showConfirmButton: false,
    toast: true,
    position: "top-end",
});
