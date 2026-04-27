<?php
$query = Database::getCon()->query("SELECT s.*, p.name as provider_name FROM sell s LEFT JOIN person p ON s.person_id = p.id WHERE s.operation_type_id=1 ORDER BY s.created_at DESC");
$compras = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row">
    <div class="col-md-12 d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Compras</h1>
            <p class="text-muted">Historial de abastecimiento de inventario.</p>
        </div>
        <a href="./?view=nuevacompra" class="btn btn-primary">
            <i class="bi bi-cart-plus me-2"></i>Nueva Compra
        </a>
    </div>

    <div class="col-md-12">
        <div class="card p-4">
            <?php if(count($compras) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Proveedor</th>
                            <th>Total</th>
                            <th>Fecha</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($compras as $c): ?>
                        <tr>
                            <td>#<?php echo $c["id"]; ?></td>
                            <td><span class="fw-bold"><?php echo $c["provider_name"] ?? 'Sin proveedor'; ?></span></td>
                            <td class="text-success fw-bold">$<?php echo number_format($c["total"], 2); ?></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($c["created_at"])); ?></td>
                            <td class="text-end">
                                <a href="./backend/compras.php?opt=del&id=<?php echo $c["id"]; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Eliminar registro de compra?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-receipt display-1 text-muted"></i>
                    <p class="mt-3 lead text-muted">No se han registrado compras.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
