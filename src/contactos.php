<?php
session_start();
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: ../login.php');
    exit;
}
include __DIR__ . '/../conexion.php';

$result = mysqli_query($conexion, "SELECT * FROM contacto ORDER BY id DESC");
$total = mysqli_num_rows($result);
$statsQ = mysqli_query($conexion, "SELECT genero, COUNT(*) as total FROM contacto GROUP BY genero");
$gs = [];
while ($s = mysqli_fetch_assoc($statsQ)) $gs[$s['genero']] = $s['total'];
$males = $gs['Masculino'] ?? 0;
$females = $gs['Femenino'] ?? 0;
$usuario = $_SESSION['usuario'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Agenda Rivera — Sistema de gestión de contactos">
    <title>Agenda Rivera</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>

<body>

    <!-- Header -->
    <header class="app-header" id="app-header">
        <div class="app-header__brand">
            <div class="app-header__brand-icon"><i class="fas fa-address-book"></i></div>
            Agenda Rivera
        </div>
        <div class="app-header__right">
            <div class="app-header__stats">
                <div class="app-header__stat">
                    <div class="app-header__stat-icon"><i class="fas fa-users"></i></div>
                    <div><div class="app-header__stat-value"><?= $total ?></div><div>Total</div></div>
                </div>
                <div class="app-header__stat">
                    <div class="app-header__stat-icon"><i class="fas fa-mars"></i></div>
                    <div><div class="app-header__stat-value"><?= $males ?></div><div>Masculinos</div></div>
                </div>
                <div class="app-header__stat">
                    <div class="app-header__stat-icon"><i class="fas fa-venus"></i></div>
                    <div><div class="app-header__stat-value"><?= $females ?></div><div>Femeninos</div></div>
                </div>
            </div>
            <div class="app-header__user">
                <div class="app-header__user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <span class="app-header__user-name"><?= htmlspecialchars(ucfirst($usuario)) ?></span>
                <a href="../logout.php" class="app-header__logout" title="Cerrar sesión">
                    <i class="fas fa-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- Main -->
    <main class="app-main">

        <div class="page-title-bar" id="page-title-bar">
            <div class="page-title-bar__left">
                <div class="page-title-bar__icon"><i class="fas fa-address-card"></i></div>
                <div class="page-title-bar__text">
                    <h1>Directorio de Contactos</h1>
                    <p>Administra tu agenda de contactos</p>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <div class="search-bar">
                    <i class="fas fa-search search-bar__icon"></i>
                    <input type="text" class="search-bar__input" id="search-input" placeholder="Buscar contacto..." autocomplete="off">
                </div>
                <a href="nuevo.php" class="btn-primary-gradient" id="btn-new-contact">
                    <i class="fas fa-plus"></i> Nuevo Contacto
                </a>
            </div>
        </div>

        <div class="card-panel" id="contacts-panel">
            <div class="card-panel__body">
                <?php if ($total > 0): ?>
                <div style="overflow-x:auto;">
                    <table class="data-table" id="contacts-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Género</th>
                                <th>Nacimiento</th>
                                <th>Contacto</th>
                                <th>LinkedIn</th>
                                <th>Sangre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="contacts-tbody">
                            <?php
                            mysqli_data_seek($result, 0);
                            while ($row = mysqli_fetch_assoc($result)):
                                $parts = explode(' ', trim($row['nombres']));
                                $init = strtoupper(substr($parts[0], 0, 1));
                                if (count($parts) > 1) $init .= strtoupper(substr(end($parts), 0, 1));

                                $gc = 'o'; $gb = 'badge--gender-o'; $gi = 'fa-genderless';
                                if ($row['genero'] === 'Masculino') { $gc = 'm'; $gb = 'badge--gender-m'; $gi = 'fa-mars'; }
                                elseif ($row['genero'] === 'Femenino') { $gc = 'f'; $gb = 'badge--gender-f'; $gi = 'fa-venus'; }
                            ?>
                            <tr data-name="<?= strtolower(htmlspecialchars($row['nombres'])) ?>" data-email="<?= strtolower(htmlspecialchars($row['email'])) ?>">
                                <td><span class="cell-id"><?= $row['id'] ?></span></td>
                                <td>
                                    <div class="cell-name">
                                        <div class="cell-name__avatar cell-name__avatar--<?= $gc ?>"><?= $init ?></div>
                                        <span class="cell-name__text"><?= htmlspecialchars($row['nombres']) ?></span>
                                    </div>
                                </td>
                                <td><span class="badge <?= $gb ?>"><i class="fas <?= $gi ?>"></i> <?= $row['genero'] ?></span></td>
                                <td><span class="cell-date"><i class="far fa-calendar"></i> <?= date('d/m/Y', strtotime($row['fecha_nacimiento'])) ?></span></td>
                                <td>
                                    <div class="cell-contact">
                                        <span class="cell-contact__phone"><i class="fas fa-phone"></i> <?= htmlspecialchars($row['telefono']) ?></span>
                                        <span class="cell-contact__email"><i class="fas fa-envelope"></i> <?= htmlspecialchars($row['email']) ?></span>
                                    </div>
                                </td>
                                <td class="cell-linkedin">
                                    <?php if (!empty($row['linkedin'])): ?>
                                        <a href="https://<?= htmlspecialchars($row['linkedin']) ?>" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                    <?php else: ?>
                                        <span class="cell-linkedin__empty">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge badge--blood"><i class="fas fa-droplet"></i> <?= htmlspecialchars($row['tipo_sangre']) ?></span></td>
                                <td>
                                    <div class="cell-actions">
                                        <a href="editar.php?id=<?= $row['id'] ?>" class="btn-icon btn-icon--edit" title="Editar"><i class="fas fa-pen"></i></a>
                                        <button type="button" class="btn-icon btn-icon--delete" title="Eliminar" onclick="confirmDelete(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['nombres'])) ?>')"><i class="fas fa-trash-can"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state" id="empty-state">
                    <div class="empty-state__icon"><i class="fas fa-user-plus"></i></div>
                    <h3 class="empty-state__title">No hay contactos</h3>
                    <p class="empty-state__text">Agrega tu primer contacto para comenzar.</p>
                    <a href="nuevo.php" class="btn-primary-gradient"><i class="fas fa-plus"></i> Agregar Contacto</a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <footer class="app-footer">Agenda Rivera &copy; <?= date('Y') ?></footer>
    </main>

    <script>
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            document.querySelectorAll('#contacts-tbody tr').forEach(row => {
                const n = row.getAttribute('data-name') || '';
                const e = row.getAttribute('data-email') || '';
                row.style.display = (n.includes(q) || e.includes(q)) ? '' : 'none';
            });
        });
    }

    function confirmDelete(id, name) {
        const overlay = document.createElement('div');
        overlay.className = 'confirm-overlay';
        overlay.innerHTML = `
            <div class="confirm-box">
                <div class="confirm-box__icon"><i class="fas fa-triangle-exclamation"></i></div>
                <h3 class="confirm-box__title">Eliminar Contacto</h3>
                <p class="confirm-box__text">¿Estás seguro de eliminar a <strong>${name}</strong>?<br>Esta acción no se puede deshacer.</p>
                <div class="confirm-box__actions">
                    <button class="confirm-box__btn confirm-box__btn--cancel" id="confirm-cancel">Cancelar</button>
                    <button class="confirm-box__btn confirm-box__btn--danger" id="confirm-delete">Eliminar</button>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);
        overlay.querySelector('#confirm-cancel').addEventListener('click', () => overlay.remove());
        overlay.addEventListener('click', (e) => { if (e.target === overlay) overlay.remove(); });
        overlay.querySelector('#confirm-delete').addEventListener('click', () => {
            window.location.href = 'eliminar.php?id=' + id;
        });
    }
    </script>

</body>
</html>