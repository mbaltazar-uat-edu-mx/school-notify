import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

const toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 2200,
    timerProgressBar: true,
});

const success = (title, text = '') => {
    Swal.fire({
        icon: 'success',
        title,
        text,
        confirmButtonText: 'Entendido',
        confirmButtonColor: '#206bc4',
    });
};

const info = (title, text = '') => {
    Swal.fire({
        icon: 'info',
        title,
        text,
        confirmButtonText: 'Listo',
        confirmButtonColor: '#206bc4',
    });
};

const setActiveNav = (hash) => {
    document.querySelectorAll('.nav-link').forEach((link) => {
        link.classList.toggle('is-active', link.getAttribute('href') === hash);
    });
};

document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (event) => {
        const hash = link.getAttribute('href');
        const target = document.querySelector(hash);

        if (!target) {
            return;
        }

        event.preventDefault();
        setActiveNav(hash);
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        history.replaceState(null, '', hash);
    });
});

document.querySelectorAll('[data-child]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-child]').forEach((item) => item.classList.remove('is-active'));
        button.classList.add('is-active');

        toast.fire({
            icon: 'success',
            title: `Viendo recados de ${button.dataset.child}`,
        });
    });
});

document.querySelectorAll('[data-segment]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-segment]').forEach((item) => item.classList.remove('is-selected'));
        button.classList.add('is-selected');

        info(
            'Segmento seleccionado',
            `${button.dataset.segment} quedó listo para filtrar destinatarios en el siguiente paso.`,
        );
    });
});

document.querySelectorAll('[data-channel]').forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
        const status = checkbox.checked ? 'activado' : 'silenciado';

        toast.fire({
            icon: checkbox.checked ? 'success' : 'info',
            title: `${checkbox.dataset.channel} ${status}`,
        });
    });
});

document.querySelectorAll('[data-action]').forEach((control) => {
    control.addEventListener('click', () => {
        const notice = control.dataset.notice;

        switch (control.dataset.action) {
            case 'search':
                info('Búsqueda lista', 'Aquí abriremos el buscador de alumnos, recados, grupos y tutores.');
                break;

            case 'preferences':
                info('Preferencias', 'Aquí se configurarán notificaciones, canales y datos de contacto.');
                break;

            case 'reminder':
                success('Recordatorio enviado', 'Se notificó nuevamente a las familias con firma pendiente.');
                break;

            case 'sign':
                success('Firma registrada', `El acuse digital para "${notice}" quedó guardado correctamente.`);
                control.textContent = 'Firmado';
                control.disabled = true;
                control.classList.add('is-complete');
                break;

            case 'read':
                success('Recado marcado como leído', `"${notice}" quedó confirmado por el tutor.`);
                control.textContent = 'Leído';
                control.disabled = true;
                control.classList.add('is-complete');
                break;

            case 'mute':
                success('Canal silenciado', `Se silenciaron los avisos opcionales relacionados con "${notice}".`);
                break;

            case 'more':
                Swal.fire({
                    title: notice,
                    text: 'Opciones disponibles: reenviar, archivar, descargar acuse o revisar destinatarios.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Reenviar',
                    cancelButtonText: 'Cerrar',
                    confirmButtonColor: '#206bc4',
                }).then((result) => {
                    if (result.isConfirmed) {
                        toast.fire({
                            icon: 'success',
                            title: 'Recado reenviado',
                        });
                    }
                });
                break;
        }
    });
});
