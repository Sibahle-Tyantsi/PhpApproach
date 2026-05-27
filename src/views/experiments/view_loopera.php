<?php ob_start(); ?>
    <div class="app-shell">
        <?php require __DIR__ . '/../partials/admin_sidebar.php'; ?>
        <div class="main-panel">
            <main class="content">
                <h3>Either I was born in the kitchen or made in the kitchen, I JUST CAN'T STOP COOKING</h3>
                <?php require __DIR__ . '/../partials/loopera.php';?>
            </main>
        </div>
    </div>
<?php $content = ob_get_clean(); require __DIR__ . '/../layouts/app.php'; ?>