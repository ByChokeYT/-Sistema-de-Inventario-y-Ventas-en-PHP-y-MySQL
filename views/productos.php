<?php
$opt = isset($_GET["opt"]) ? $_GET["opt"] : "all";

if($opt == "all"):
    $query = Database::getCon()->query("SELECT p.*, c.name as category_name FROM product p LEFT JOIN category c ON p.category_id = c.id ORDER BY p.id DESC");
    $productos = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row">
    <div class="col-md-12 d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Productos</h1>
            <p class="text-muted">Gestiona el catálogo de productos y sus precios.</p>
        </div>
        <a href="./?view=productos&opt=new" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nuevo Producto
        </a>
    </div>

    <div class="col-md-12">
        <div class="card p-4">
            <?php if(count($productos) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio Compra</th>
                            <th>Precio Venta</th>
                            <th>Stock Mín.</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($productos as $p): ?>
                        <tr>
                            <td><?php echo $p["id"]; ?></td>
                            <td>
                                <span class="fw-bold"><?php echo $p["name"]; ?></span>
                                <?php if(!empty($p["barcode"])): ?>
                                    <br><small class="text-muted"><?php echo $p["barcode"]; ?></small>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-secondary"><?php echo $p["category_name"] ?? 'Sin categoría'; ?></span></td>
                            <td>$<?php echo number_format($p["price_in"], 2); ?></td>
                            <td class="text-primary fw-bold">$<?php echo number_format($p["price_out"], 2); ?></td>
                            <td><?php echo $p["inventary_min"]; ?></td>
                            <td>
                                <?php if($p["is_active"]): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <a href="./?view=productos&opt=edit&id=<?php echo $p["id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="./backend/productos.php?opt=del&id=<?php echo $p["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este producto?')">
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
                    <i class="bi bi-box display-1 text-muted"></i>
                    <p class="mt-3 lead text-muted">No hay productos en el catálogo.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif($opt == "new"): 
    $categories = Database::getCon()->query("SELECT * FROM category ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h2 class="fw-bold mb-4">Nuevo Producto</h2>
            <form action="./backend/productos.php?opt=add" method="post">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre del Producto</label>
                        <input type="text" name="name" class="form-control" placeholder="Ej: Smartphone Samsung" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Código de Barras (Opcional)</label>
                        <input type="text" name="barcode" class="form-control" placeholder="Ej: 750123456789">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="category_id" class="form-select">
                            <option value="">-- SELECCIONAR --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat["id"]; ?>"><?php echo $cat["name"]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock Mínimo</label>
                        <input type="number" name="inventary_min" class="form-control" value="10" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio de Compra</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="price_in" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio de Venta</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="price_out" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" checked>
                            <label class="form-check-label" for="isActive">Producto Activo</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="./?view=productos&opt=all" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php elseif($opt == "edit"): 
    $id = $_GET["id"];
    $stmt = Database::getCon()->prepare("SELECT * FROM product WHERE id=?");
    $stmt->execute([$id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$p) { echo "<script>window.location='./?view=productos&opt=all';</script>"; exit; }
    $categories = Database::getCon()->query("SELECT * FROM category ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h2 class="fw-bold mb-4">Editar Producto</h2>
            <form action="./backend/productos.php?opt=update" method="post">
                <input type="hidden" name="id" value="<?php echo $p["id"]; ?>">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre del Producto</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $p["name"]; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Código de Barras</label>
                        <input type="text" name="barcode" class="form-control" value="<?php echo $p["barcode"]; ?>">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="description" class="form-control" rows="2"><?php echo $p["description"]; ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Categoría</label>
                        <select name="category_id" class="form-select">
                            <option value="">-- SELECCIONAR --</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat["id"]; ?>" <?php echo ($cat["id"] == $p["category_id"]) ? 'selected' : ''; ?>><?php echo $cat["name"]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock Mínimo</label>
                        <input type="number" name="inventary_min" class="form-control" value="<?php echo $p["inventary_min"]; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio de Compra</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="price_in" class="form-control" value="<?php echo $p["price_in"]; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio de Venta</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="price_out" class="form-control" value="<?php echo $p["price_out"]; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-12 mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?php echo ($p["is_active"]) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="isActive">Producto Activo</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="./?view=productos&opt=all" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
