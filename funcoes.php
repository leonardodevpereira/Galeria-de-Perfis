<?php
function renderizar_card_membro($membro) {
    ?>
    <div class="col-md-4">
        <div class="card shadow h-100 text-center">
            <div class="card-image">
                <img src="imagens/<?= htmlspecialchars($membro['foto']) ?>" 
                     alt="<?= htmlspecialchars($membro['nome']) ?>" 
                     class="img-fluid rounded-circle mb-3">
            </div>

            <div class="card-body text-start p-4">
                <h5 class="fw-bold mb-2"><?= htmlspecialchars($membro['nome']) ?></h5>
                <p class="text-muted mb-3"><?= htmlspecialchars($membro['bio']) ?></p>
                <hr class="my-3">
                <div class="d-flex align-items-center text-primary">
                    <i class="bi bi-lightbulb me-2"></i>
                    <span class="fw-semibold cargo"><?= htmlspecialchars($membro['cargo']) ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php
}
?>
