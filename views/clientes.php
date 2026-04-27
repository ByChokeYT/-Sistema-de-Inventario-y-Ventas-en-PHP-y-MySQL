<?php
$opt = isset($_GET["opt"]) ? $_GET["opt"] : "all";

if($opt == "all"):
    $query = Database::getCon()->query("SELECT * FROM person WHERE kind=1 ORDER BY id DESC");
    $clientes = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row">
    <div class="col-md-12 d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Clientes</h1>
            <p class="text-muted">Directorio de clientes registrados.</p>
        </div>
        <a href="./?view=clientes&opt=new" class="btn btn-primary">
            <i class="bi bi-person-plus me-2"></i>Nuevo Cliente
        </a>
    </div>

    <div class="col-md-12">
        <div class="card p-4">
            <?php if(count($clientes) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($clientes as $c): ?>
                        <tr>
                            <td><?php echo $c["id"]; ?></td>
                            <td class="fw-bold"><?php echo $c["name"] . " " . $c["lastname"]; ?></td>
                            <td><?php echo $c["phone1"]; ?></td>
                            <td><?php echo $c["email1"]; ?></td>
                            <td class="text-end">
                                <a href="./?view=clientes&opt=edit&id=<?php echo $c["id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="./backend/personas.php?opt=del&kind=1&id=<?php echo $c["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este cliente?')">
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
                    <i class="bi bi-people display-1 text-muted"></i>
                    <p class="mt-3 lead text-muted">No hay clientes registrados.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif($opt == "new"): ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="fw-bold mb-4">Nuevo Cliente</h2>
            <form action="./backend/personas.php?opt=add" method="post">
                <input type="hidden" name="kind" value="1">
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Apellido</label>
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
                    <a href="./?view=clientes&opt=all" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php elseif($opt == "edit"): 
    $id = $_GET["id"];
    $stmt = Database::getCon()->prepare("SELECT * FROM person WHERE id=? AND kind=1");
    $stmt->execute([$id]);
    $c = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$c) { echo "<script>window.location='./?view=clientes&opt=all';</script>"; exit; }
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="fw-bold mb-4">Editar Cliente</h2>
            <form action="./backend/personas.php?opt=update" method="post">
                <input type="hidden" name="id" value="<?php echo $c["id"]; ?>">
                <input type="hidden" name="kind" value="1">
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $c["name"]; ?>" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Apellido</label>
                    <input type="text" name="lastname" class="form-control" value="<?php echo $c["lastname"]; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="phone1" class="form-control" value="<?php echo $c["phone1"]; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email1" class="form-control" value="<?php echo $c["email1"]; ?>">
                </div>
                <div class="d-flex justify-content-between">
                    <a href="./?view=clientes&opt=all" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
