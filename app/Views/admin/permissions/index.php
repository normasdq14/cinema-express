<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Permissions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded shadow flex gap-8">
        <div class="w-2/3">
            <h1 class="text-2xl font-bold mb-6">Manage Permissions</h1>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="bg-green-100 text-green-700 p-3 mb-4 rounded"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-zinc-200">
                        <th class="border p-2 text-left">ID</th>
                        <th class="border p-2 text-left">Permission Name</th>
                        <th class="border p-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($permissions as $perm): ?>
                    <tr>
                        <td class="border p-2"><?= $perm->id ?></td>
                        <td class="border p-2"><?= esc($perm->name) ?></td>
                        <td class="border p-2">
                            <a href="<?= base_url('admin/permissions/delete/' . $perm->id) ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete this permission?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="w-1/3 bg-zinc-50 p-4 border rounded">
            <h2 class="text-xl font-bold mb-4">Add Permission</h2>
            <form action="<?= base_url('admin/permissions/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="mb-4">
                    <label class="block mb-2 font-semibold">Permission Name</label>
                    <input type="text" name="name" class="w-full border p-2 rounded" placeholder="e.g. movies.create" required>
                    <?php if (session('errors.name')) : ?>
                        <p class="text-red-500 text-xs mt-1"><?= session('errors.name') ?></p>
                    <?php endif; ?>
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded w-full">Save Permission</button>
            </form>
        </div>
    </div>
</body>
</html>
