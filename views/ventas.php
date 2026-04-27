<?php
$query = Database::getCon()->query("SELECT s.*, p.name as client_name, p.lastname as client_lastname FROM sell s LEFT JOIN person p ON s.person_id = p.id WHERE s.operation_type_id=2 ORDER BY s.created_at DESC");
$ventas = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row">
    <div class="col-md-12 d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Ventas</h1>
            <p class="text-muted">Historial de transacciones realizadas.</p>
        </div>
        <a href="./?view=nuevaventa" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>Nueva Venta
        </a>
    </div>

    <div class="col-md-12">
        <div class="card p-4">
            <?php if(count($ventas) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Fecha</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ventas as $v): ?>
                        <tr>
                            <td>#<?php echo $v["id"]; ?></td>
                            <td><span class="fw-bold"><?php echo $v["client_name"] ? ($v["client_name"]." ".$v["client_lastname"]) : 'Venta Mostrador'; ?></span></td>
                            <td class="text-primary fw-bold">$<?php echo number_format($v["total"], 2); ?></td>
                            <td><?php echo date("d/m/Y H:i", strtotime($v["created_at"])); ?></td>
                            <td class="text-end">
                                <a href="./backend/ventas.php?opt=del&id=<?php echo $v["id"]; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('¿Eliminar registro de venta?')">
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
                    <i class="bi bi-cart-x display-1 text-muted"></i>
                    <p class="mt-3 lead text-muted">No se han registrado ventas.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
