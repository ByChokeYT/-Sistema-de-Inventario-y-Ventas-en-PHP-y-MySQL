<?php
$clients = Database::getCon()->query("SELECT * FROM person WHERE kind=1 ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$products = Database::getCon()->query("SELECT * FROM product WHERE is_active=1 ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

$cart = isset($_SESSION["cart_venta"]) ? $_SESSION["cart_venta"] : array();
?>
<div class="row">
    <div class="col-md-12 mb-4">
        <h1 class="fw-bold">Nueva Venta</h1>
        <p class="text-muted">Registra la salida de mercancía.</p>
    </div>

    <!-- Buscador y selector de productos -->
    <div class="col-md-12 mb-4">
        <div class="card p-4 border-success border-start border-4">
            <h5 class="fw-bold mb-3">Vender Productos</h5>
            <form action="./backend/cartventa.php?opt=add" method="post" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Seleccionar Producto</label>
                    <select name="product_id" class="form-select form-select-lg" required>
                        <option value="">-- BUSCAR PRODUCTO --</option>
                        <?php foreach($products as $prod): ?>
                            <option value="<?php echo $prod["id"]; ?>">
                                <?php echo $prod["name"]; ?> - $<?php echo number_format($prod["price_out"], 2); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="q" value="1" min="1" class="form-control form-control-lg" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-cart-check me-2"></i>Añadir a la Venta
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Detalle de la venta -->
    <div class="col-md-12">
        <div class="card p-4">
            <form action="./backend/ventas.php?opt=add" method="post">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Cliente (Opcional)</label>
                        <select name="person_id" class="form-select">
                            <option value="">-- VENTA AL MOSTRADOR --</option>
                            <?php foreach($clients as $c): ?>
                                <option value="<?php echo $c["id"]; ?>"><?php echo $c["name"] . " " . $c["lastname"]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="./backend/cartventa.php?opt=clear" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>Vaciar Carrito
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Precio Unit.</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Subtotal</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total = 0;
                            if(count($cart) > 0):
                                foreach($cart as $index => $item):
                                    $stmt = Database::getCon()->prepare("SELECT * FROM product WHERE id=?");
                                    $stmt->execute([$item["product_id"]]);
                                    $p = $stmt->fetch(PDO::FETCH_ASSOC);
                                    $subtotal = $p["price_out"] * $item["q"];
                                    $total += $subtotal;
                            ?>
                            <tr>
                                <td><?php echo $p["name"]; ?></td>
                                <td class="text-center">$<?php echo number_format($p["price_out"], 2); ?></td>
                                <td class="text-center"><?php echo $item["q"]; ?></td>
                                <td class="text-center fw-bold">$<?php echo number_format($subtotal, 2); ?></td>
                                <td class="text-end">
                                    <a href="./backend/cartventa.php?opt=del&id=<?php echo $index; ?>" class="btn btn-danger btn-sm">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No hay productos en el carrito</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="table-dark">
                                <td colspan="3" class="text-end fw-bold fs-4">TOTAL:</td>
                                <td class="text-center fw-bold fs-4">$<?php echo number_format($total, 2); ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-4 text-end">
                    <input type="hidden" name="total" value="<?php echo $total; ?>">
                    <button type="submit" class="btn btn-primary btn-lg px-5" <?php echo (count($cart) == 0) ? "disabled" : ""; ?>>
                        <i class="bi bi-cash-stack me-2"></i>Completar Venta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
