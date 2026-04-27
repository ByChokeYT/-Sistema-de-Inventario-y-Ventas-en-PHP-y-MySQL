<?php
$opt = isset($_GET["opt"]) ? $_GET["opt"] : "all";

if($opt == "all"):
    $query = Database::getCon()->query("SELECT * FROM person WHERE kind=2 ORDER BY id DESC");
    $proveedores = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row">
    <div class="col-md-12 d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Proveedores</h1>
            <p class="text-muted">Directorio de proveedores registrados.</p>
        </div>
        <a href="./?view=proveedores&opt=new" class="btn btn-primary">
            <i class="bi bi-truck me-2"></i>Nuevo Proveedor
        </a>
    </div>

    <div class="col-md-12">
        <div class="card p-4">
            <?php if(count($proveedores) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre / Empresa</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($proveedores as $p): ?>
                        <tr>
                            <td><?php echo $p["id"]; ?></td>
                            <td class="fw-bold"><?php echo $p["name"] . " " . $p["lastname"]; ?></td>
                            <td><?php echo $p["phone1"]; ?></td>
                            <td><?php echo $p["email1"]; ?></td>
                            <td class="text-end">
                                <a href="./?view=proveedores&opt=edit&id=<?php echo $p["id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="./backend/personas.php?opt=del&kind=2&id=<?php echo $p["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este proveedor?')">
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
                    <i class="bi bi-truck display-1 text-muted"></i>
                    <p class="mt-3 lead text-muted">No hay proveedores registrados.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif($opt == "new"): ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="fw-bold mb-4">Nuevo Proveedor</h2>
            <form action="./backend/personas.php?opt=add" method="post">
                <input type="hidden" name="kind" value="2">
                <div class="mb-3">
                    <label class="form-label">Nombre / Razón Social</label>
                    <input type="text" name="name" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contacto (Opcional)</label>
                    <input type="text" name="lastname" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="phone1" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email1" class="form-control">
                </div>
                <div class="d-flex justify-content-between">
                    <a href="./?view=proveedores&opt=all" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php elseif($opt == "edit"): 
    $id = $_GET["id"];
    $stmt = Database::getCon()->prepare("SELECT * FROM person WHERE id=? AND kind=2");
    $stmt->execute([$id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$p) { echo "<script>window.location='./?view=proveedores&opt=all';</script>"; exit; }
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="fw-bold mb-4">Editar Proveedor</h2>
            <form action="./backend/personas.php?opt=update" method="post">
                <input type="hidden" name="id" value="<?php echo $p["id"]; ?>">
                <input type="hidden" name="kind" value="2">
                <div class="mb-3">
                    <label class="form-label">Nombre / Razón Social</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $p["name"]; ?>" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contacto</label>
                    <input type="text" name="lastname" class="form-control" value="<?php echo $p["lastname"]; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="phone1" class="form-control" value="<?php echo $p["phone1"]; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email1" class="form-control" value="<?php echo $p["email1"]; ?>">
                </div>
                <div class="d-flex justify-content-between">
                    <a href="./?view=proveedores&opt=all" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Proveedor</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
