<?php
$db = Database::getCon();
// Consultamos todos los productos
$query_products = $db->query("SELECT p.*, c.name as category_name FROM product p LEFT JOIN category c ON p.category_id = c.id WHERE p.is_active=1 ORDER BY p.name ASC");
$productos = $query_products->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row">
    <div class="col-md-12 mb-4">
        <h1 class="fw-bold">Inventario</h1>
        <p class="text-muted">Estado actual de existencias y alertas de stock.</p>
    </div>

    <div class="col-md-12">
        <div class="card p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th class="text-center">Existencias</th>
                            <th class="text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($productos as $p): 
                            // 1. Calculamos entradas (compras: type=1)
                            $stmt_in = $db->prepare("SELECT sum(q) as total_in FROM operation WHERE product_id=? AND operation_type_id=1");
                            $stmt_in->execute([$p["id"]]);
                            $total_in = $stmt_in->fetch(PDO::FETCH_ASSOC)["total_in"] ?? 0;

                            // 2. Calculamos salidas (ventas: type=2)
                            $stmt_out = $db->prepare("SELECT sum(q) as total_out FROM operation WHERE product_id=? AND operation_type_id=2");
                            $stmt_out->execute([$p["id"]]);
                            $total_out = $stmt_out->fetch(PDO::FETCH_ASSOC)["total_out"] ?? 0;

                            // Stock final
                            $existencias = $total_in - $total_out;
                            $min = $p["inventary_min"];
                        ?>
                        <tr>
                            <td><?php echo $p["id"]; ?></td>
                            <td>
                                <span class="fw-bold"><?php echo $p["name"]; ?></span>
                                <br><small class="text-muted">Min: <?php echo $min; ?></small>
                            </td>
                            <td><span class="badge bg-secondary"><?php echo $p["category_name"] ?? 'Sin categoría'; ?></span></td>
                            <td class="text-center">
                                <span class="fs-5 fw-bold <?php echo ($existencias <= $min) ? 'text-danger' : 'text-success'; ?>">
                                    <?php echo $existencias; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if($existencias <= 0): ?>
                                    <span class="badge bg-dark">Agotado</span>
                                <?php elseif($existencias <= $min): ?>
                                    <span class="badge bg-danger">Stock Bajo</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Disponible</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
