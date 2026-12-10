<?php
// Valores por defecto por si se incluye el archivo sin haber inicializado alguna variable
$mostrarModal = $mostrarModal ?? false;
$modalTipo    = $modalTipo ?? "success"; // success | warning | danger | info
$modalTitulo  = $modalTitulo ?? "";
$modalMensaje = $modalMensaje ?? "";
$modalBoton   = $modalBoton ?? "Aceptar";
?>

<style>
  .modal-icon-circle {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: bold;
  }
</style>

<!-- MODAL REUTILIZABLE EN MODO OSCURO -->
<div class="modal fade" id="modalNotificacion" tabindex="-1" aria-labelledby="modalNotificacionLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark border border-secondary border-opacity-50 shadow-lg rounded-4" style="background-color: #1b1e22 !important;">
      
      <div class="modal-body text-center p-4">
        <!-- Ícono dinámico según el parámetro $modalTipo -->
        <?php if ($modalTipo === "success"): ?>
          <div class="modal-icon-circle bg-success bg-opacity-25 text-success mb-3">✓</div>
        <?php elseif ($modalTipo === "warning"): ?>
          <div class="modal-icon-circle bg-warning bg-opacity-25 text-warning mb-3">!</div>
        <?php elseif ($modalTipo === "danger"): ?>
          <div class="modal-icon-circle bg-danger bg-opacity-25 text-danger mb-3">✕</div>
        <?php else: ?>
          <div class="modal-icon-circle bg-info bg-opacity-25 text-info mb-3">i</div>
        <?php endif; ?>

        <h4 class="fw-bold text-white mb-2" id="modalNotificacionLabel">
          <?php echo $modalTitulo; ?>
        </h4>
        
        <p class="text-light text-opacity-75 mb-4">
          <?php echo $modalMensaje; ?>
        </p>

        <div class="d-grid">
          <button 
            type="button" 
            class="btn <?php echo ($modalTipo === 'success') ? 'btn-warning text-dark fw-bold' : 'btn-outline-light'; ?> py-2" 
            data-bs-dismiss="modal"
          >
            <?php echo htmlspecialchars($modalBoton); ?>
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<?php if ($mostrarModal): ?>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    var modalEl = document.getElementById('modalNotificacion');
    if (modalEl && typeof bootstrap !== 'undefined') {
      var myModal = new bootstrap.Modal(modalEl);
      myModal.show();
    }
  });
</script>
<?php endif; ?>