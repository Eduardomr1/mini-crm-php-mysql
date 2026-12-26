<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini CRM - Panel de Clientes</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php?ruta=dashboard">Mini CRM</a>
        <div class="navbar-nav ml-auto align-items-center">
            <span class="navbar-text mr-3">Hola, <?= Security::e($_SESSION['usuario_nombre'] ?? '') ?></span>
            <form action="index.php?ruta=logout" method="POST" class="d-inline">
                <?= Security::csrfField() ?>
                <button type="submit" class="btn btn-outline-light btn-sm">Cerrar Sesion</button>
            </form>
        </div>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Listado de Prospectos &amp; Clientes</h2>
        <a href="index.php?ruta=clientes/crear" class="btn btn-success">+ Nuevo Prospecto</a>
    </div>

    <div class="mb-3 btn-group">
        <a href="index.php?ruta=dashboard" class="btn btn-outline-secondary btn-sm">Todos</a>
        <a href="index.php?ruta=dashboard&estado=nuevo" class="btn btn-outline-secondary btn-sm">Nuevos</a>
        <a href="index.php?ruta=dashboard&estado=en_negociacion" class="btn btn-outline-secondary btn-sm">En Negociacion</a>
        <a href="index.php?ruta=dashboard&estado=ganado" class="btn btn-outline-secondary btn-sm">Ganados</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Empresa</th>
                        <th>Email / Telefono</th>
                        <th>Estado</th>
                        <th>Valor Est.</th>
                        <th>Agente</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($clientes)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">No hay registros para mostrar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($clientes as $c): ?>
                            <?php
                                $estadoSeguro = ClienteValidator::esEstadoValido($c['estado'] ?? null)
                                    ? $c['estado']
                                    : 'nuevo';
                                $idSeguro = (int) ($c['id'] ?? 0);
                            ?>
                            <tr>
                                <td><strong><?= Security::e($c['nombre'] ?? '') ?></strong></td>
                                <td><?= Security::e(!empty($c['empresa']) ? $c['empresa'] : '-') ?></td>
                                <td>
                                    <small><?= Security::e($c['email'] ?? '') ?><br><?= Security::e(!empty($c['telefono']) ? $c['telefono'] : '-') ?></small>
                                </td>
                                <td><span class="badge badge-<?= Security::e($estadoSeguro) ?>"><?= Security::e(strtoupper(str_replace('_', ' ', $estadoSeguro))) ?></span></td>
                                <td>$<?= number_format((float) ($c['valor_estimado'] ?? 0), 2) ?></td>
                                <td><small class="text-muted"><?= Security::e($c['agente_nombre'] ?? '') ?></small></td>
                                <td>
                                    <a href="index.php?ruta=clientes/editar&id=<?= $idSeguro ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                    <form action="index.php?ruta=clientes/eliminar" method="POST" class="d-inline js-confirm-form" data-confirm="¿Eliminar prospecto?">
                                        <?= Security::csrfField() ?>
                                        <input type="hidden" name="id" value="<?= $idSeguro ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Borrar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="js/app.js"></script>
</body>
</html>
