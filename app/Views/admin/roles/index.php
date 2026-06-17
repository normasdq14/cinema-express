<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Roles</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Manage Roles</h1>
            <a href="<?= base_url('admin/roles/create') ?>" class="bg-blue-600 text-white px-4 py-2 rounded">Create New Role</a>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="bg-green-100 text-green-700 p-3 mb-4 rounded"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-zinc-200">
                    <th class="border p-2 text-left">ID</th>
                    <th class="border p-2 text-left">Role Name</th>
                    <th class="border p-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($roles as $role): ?>
                <tr>
                    <td class="border p-2"><?= $role->id ?></td>
                    <td class="border p-2"><?= esc($role->name) ?></td>
                    <td class="border p-2">
                        <a href="<?= base_url('admin/roles/edit/' . $role->id) ?>" class="text-blue-600 hover:underline">Edit & Permissions</a>
                        |
                        <a href="<?= base_url('admin/roles/delete/' . $role->id) ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete this role?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
