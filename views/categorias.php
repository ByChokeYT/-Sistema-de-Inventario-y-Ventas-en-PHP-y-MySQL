<?php
$opt = isset($_GET["opt"]) ? $_GET["opt"] : "all";

if($opt == "all"):
    $query = Database::getCon()->query("SELECT * FROM category ORDER BY id DESC");
    $categorias = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="row">
    <div class="col-md-12 d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold">Categorías</h1>
            <p class="text-muted">Administra las categorías de tus productos.</p>
        </div>
        <a href="./?view=categorias&opt=new" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Nueva Categoría
        </a>
    </div>

    <div class="col-md-12">
        <div class="card p-4">
            <?php if(count($categorias) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($categorias as $cat): ?>
                        <tr>
                            <td><?php echo $cat["id"]; ?></td>
                            <td class="fw-bold"><?php echo $cat["name"]; ?></td>
                            <td class="text-end">
                                <a href="./?view=categorias&opt=edit&id=<?php echo $cat["id"]; ?>" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="./backend/categorias.php?opt=del&id=<?php echo $cat["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta categoría?')">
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
                    <i class="bi bi-folder2-open display-1 text-muted"></i>
                    <p class="mt-3 lead text-muted">No hay categorías registradas.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php elseif($opt == "new"): ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="fw-bold mb-4">Nueva Categoría</h2>
            <form action="./backend/categorias.php?opt=add" method="post">
                <div class="mb-3">
                    <label class="form-label">Nombre de la Categoría</label>
                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Ej: Electrónica" required autofocus>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="./?view=categorias&opt=all" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Guardar Categoría</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php elseif($opt == "edit"): 
    $id = $_GET["id"];
    $stmt = Database::getCon()->prepare("SELECT * FROM category WHERE id=?");
    $stmt->execute([$id]);
    $cat = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$cat) { echo "<script>window.location='./?view=categorias&opt=all';</script>"; exit; }
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h2 class="fw-bold mb-4">Editar Categoría</h2>
            <form action="./backend/categorias.php?opt=update" method="post">
                <input type="hidden" name="id" value="<?php echo $cat["id"]; ?>">
                <div class="mb-3">
                    <label class="form-label">Nombre de la Categoría</label>
                    <input type="text" name="name" class="form-control form-control-lg" value="<?php echo $cat["name"]; ?>" required autofocus>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="./?view=categorias&opt=all" class="btn btn-light">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
