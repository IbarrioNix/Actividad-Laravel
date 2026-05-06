@if ($message = Session::get('success'))
    <div class="alert-toast alert-toast--success" id="alertToast">
        <div class="alert-toast__icon">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <span class="alert-toast__msg">{{ $message }}</span>
        <button class="alert-toast__close" onclick="dismissToast()">
            <i class="bi bi-x"></i>
        </button>
        <div class="alert-toast__bar"></div>
    </div>
@endif

@if ($message = Session::get('danger'))
    <div class="alert-toast alert-toast--danger" id="alertToast">
        <div class="alert-toast__icon">
            <i class="bi bi-x-circle-fill"></i>
        </div>
        <span class="alert-toast__msg">{{ $message }}</span>
        <button class="alert-toast__close" onclick="dismissToast()">
            <i class="bi bi-x"></i>
        </button>
        <div class="alert-toast__bar"></div>
    </div>
@endif

<style>
.alert-toast {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1rem 0.85rem 1.1rem;
    margin: 0 0 1rem;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.10);
    position: relative;
    overflow: hidden;
    animation: toastIn 0.35s cubic-bezier(.4,0,.2,1);
    transition: opacity 0.4s ease, transform 0.4s ease;
}

.alert-toast--success {
    background: #f0fdf4;
    border: 1.5px solid #86efac;
    color: #166534;
}

.alert-toast--danger {
    background: #fef2f2;
    border: 1.5px solid #fca5a5;
    color: #991b1b;
}

/* Ícono */
.alert-toast__icon {
    font-size: 1.2rem;
    flex-shrink: 0;
    display: flex;
    align-items: center;
}

.alert-toast--success .alert-toast__icon { color: #16a34a; }
.alert-toast--danger  .alert-toast__icon { color: #dc2626; }

/* Mensaje */
.alert-toast__msg {
    flex: 1;
    font-size: 0.9rem;
    font-weight: 500;
    font-family: 'Segoe UI', sans-serif;
}

/* Botón cerrar */
.alert-toast__close {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1.1rem;
    line-height: 1;
    padding: 0.1rem 0.2rem;
    border-radius: 6px;
    opacity: 0.5;
    transition: opacity 0.15s ease;
    display: flex;
    align-items: center;
}

.alert-toast--success .alert-toast__close { color: #166534; }
.alert-toast--danger  .alert-toast__close { color: #991b1b; }

.alert-toast__close:hover { opacity: 1; }

/* Barra de progreso inferior */
.alert-toast__bar {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    width: 100%;
    border-radius: 0 0 12px 12px;
    animation: toastBar 3s linear forwards;
}

.alert-toast--success .alert-toast__bar { background: #16a34a; }
.alert-toast--danger  .alert-toast__bar { background: #dc2626; }

/* Animaciones */
@keyframes toastIn {
    from { opacity: 0; transform: translateY(-10px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes toastBar {
    from { width: 100%; }
    to   { width: 0%; }
}

.alert-toast--hiding {
    opacity: 0;
    transform: translateY(-8px);
}
</style>

<script>
    const TOAST_DURATION = 3000;

    function dismissToast() {
        const toast = document.getElementById('alertToast');
        if (!toast) return;
        toast.classList.add('alert-toast--hiding');
        setTimeout(() => toast.remove(), 400);
    }

    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(dismissToast, TOAST_DURATION);
    });
</script>