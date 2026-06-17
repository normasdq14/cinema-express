<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $role ? 'Edit Role' : 'Create Role' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-6"><?= $role ? 'Edit Role' : 'Create Role' ?></h1>

        <?php if (session('errors')) : ?>
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                <ul>
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= $role ? base_url('admin/roles/update/'.$role->id) : base_url('admin/roles/store') ?>" method="POST">
            <?= csrf_field() ?>
            
            <div class="mb-4">
                <label class="block mb-2 font-semibold">Role Name</label>
                <input type="text" name="name" value="<?= old('name', $role ? $role->name : '') ?>" class="w-full border p-2 rounded" required <?= $role && in_array($role->name, ['super_admin', 'owner', 'branch_manager', 'cashier', 'customer']) ? 'readonly' : '' ?>>
            </div>

            <?php if ($role && isset($permissions)): ?>
            <div class="mb-4">
                <label class="block mb-2 font-semibold">Assign Permissions</label>
                <div class="grid grid-cols-2 gap-2">
                    <?php foreach ($permissions as $perm): ?>
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="permissions[]" value="<?= $perm->id ?>" <?= in_array($perm->id, $rolePermIds) ? 'checked' : '' ?>>
                            <span><?= esc($perm->name) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            <a href="<?= base_url('admin/roles') ?>" class="ml-4 text-zinc-600 hover:underline">Cancel</a>
        </form>
    </div>
</body>
</html>
