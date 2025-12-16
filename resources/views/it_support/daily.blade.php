<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daily Activity | IT Support</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gradient-to-b from-blue-800 to-blue-900 text-white flex flex-col">
        <div class="p-6 flex flex-col items-center">
            <div class="w-24 h-24 bg-blue-600 rounded-full flex items-center justify-center mb-4">
                <div class="text-center">
                    <div class="text-2xl font-bold">CTi</div>
                    <div class="text-xs">LPK CTI</div>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <a href="#" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-700 hover:bg-blue-600 transition-colors">
                STRUKTUR
            </a>

            <a href="#" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors">
                TUGAS
            </a>

            <a href="{{ route('daily') }}" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 transition-colors">
                AKTIVITAS
            </a>
        </nav>

        <div class="p-4">
            <button class="w-full flex items-center justify-center px-4 py-3 rounded-lg bg-blue-400 hover:bg-blue-300">
                LOGOUT
            </button>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 bg-gradient-to-r from-blue-100 to-blue-50 p-8">
        <div class="mb-6 bg-gradient-to-r from-blue-200 to-blue-100 rounded-lg p-4">
            <h1 class="text-xl font-medium text-gray-800">
                Selamat Datang Mita, di CiptaTech!
            </h1>
        </div>

        <div class="bg-white rounded-lg shadow-sm">
            
            <div class="bg-blue-200 px-6 py-3 rounded-t-lg">
                <h2 class="text-lg font-semibold text-gray-800">DAILY IT SUPPORT</h2>
            </div>

            <div class="p-6">

                <div class="flex justify-between mb-6">
                   <button 
    onclick="openModal()" 
    class="bg-blue-400 hover:bg-blue-500 text-white px-4 py-2 rounded">
    + Aktivitas
</button>


                    <input 
                        type="text" 
                        placeholder="cari..."
                        class="px-4 py-2 rounded bg-gray-100"
                    >
                </div>

                <!-- Tabel -->
                <div class="overflow-x-auto">
                    <table class="w-full border text-left">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border">NO</th>
                                <th class="p-2 border">Date</th>
                                <th class="p-2 border">Start</th>
                                <th class="p-2 border">End</th>
                                <th class="p-2 border">Name</th>
                                <th class="p-2 border">Description</th>
                                <th class="p-2 border">Dokumentasi</th>
                                <th class="p-2 border">Komentar</th>
                                <th class="p-2 border">Aksi</th>
                                <th class="p-2 border">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dailyReports as $report)
                            <tr>
                                <td class="p-2 border">{{ $report['no'] }}</td>
                                <td class="p-2 border">{{ $report['date'] }}</td>
                                <td class="p-2 border">{{ $report['start'] }}</td>
                                <td class="p-2 border">{{ $report['end'] }}</td>
                                <td class="p-2 border">{{ $report['name'] }}</td>
                                <td class="p-2 border">{{ $report['description'] }}</td>
                                <td class="p-2 border">{{ $report['dokumentasi'] }}</td>
                                <td class="p-2 border">{{ $report['komentar'] }}</td>

                                <td class="p-2 border">
                                    @if($report['aksi'] == "YES")
                                        <span class="px-3 py-1 bg-green-500 text-white rounded">YES</span>
                                    @else
                                        <span class="px-3 py-1 bg-orange-500 text-white rounded">NO</span>
                                    @endif
                                </td>

                                <td class="p-2 border">
   <button onclick="openEditModal(
        '{{ $report['no'] }}',
        '{{ $report['date'] }}',
        '{{ $report['start'] }}',
        '{{ $report['end'] }}',
        '{{ $report['name'] }}',
        '{{ $report['description'] }}'
    )" 
    class="px-2 py-1 bg-yellow-400 rounded text-black">
    Edit
</button>


                                    <button 
    onclick="openDeleteModal('{{ $report['no'] }}')" 
    class="px-2 py-1 bg-red-500 text-white rounded">
    Hapus
</button>

                                </td>
                            </tr>
                            @endforeach
                            <!-- MODAL DELETE -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white w-[350px] rounded-lg p-6 shadow-xl text-center">

        <h2 class="text-xl font-bold mb-3">Konfirmasi Hapus</h2>
        <p class="text-gray-700 mb-6">Apakah Anda ingin menghapus data ini?</p>

        <div class="flex justify-center gap-4">
            <button 
                onclick="closeDeleteModal()" 
                class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                Tidak
            </button>

            <button 
                id="confirmDeleteBtn" 
                class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                Ya
            </button>
        </div>

    </div>
</div>

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </main>


<!-- MODAL OVERLAY -->
<div id="dailyModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">

    <!-- MODAL BOX -->
    <div class="bg-white w-[550px] rounded-lg p-6 shadow-xl">
        
        <h2 class="text-2xl font-bold mb-4 text-center">Tambah Daily</h2>

        <form action="#" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf

            <div>
                <label class="font-semibold">Date</label>
                <input type="date" name="date" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="font-semibold">Start</label>
                <input type="time" name="start" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="font-semibold">End</label>
                <input type="time" name="end" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="font-semibold">Name</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="font-semibold">Description</label>
                <textarea name="description" rows="3" class="w-full border rounded px-3 py-2"></textarea>
            </div>

            <div>
                <label class="font-semibold">Dokumentasi</label>
                <input type="file" name="dokumentasi" class="w-full border rounded px-3 py-2">
            </div>

            <!-- BUTTONS -->
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    Batal
                </button>

                <button class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>

<!-- MODAL EDIT DAILY (SUDAH DIPINDAHKAN) -->
<div id="editDailyModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">

    <div class="bg-white w-[550px] rounded-lg p-6 shadow-xl">

        <h2 class="text-2xl font-bold mb-4 text-center">Edit Daily</h2>

        <form id="editForm" action="#" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf

            <div>
                <label class="font-semibold">Date</label>
                <input id="edit_date" type="date" name="date" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="font-semibold">Start</label>
                <input id="edit_start" type="time" name="start" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="font-semibold">End</label>
                <input id="edit_end" type="time" name="end" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="font-semibold">Name</label>
                <input id="edit_name" type="text" name="name" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="font-semibold">Description</label>
                <textarea id="edit_description" name="description" rows="3" class="w-full border rounded px-3 py-2"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                    Batal
                </button>

                <button class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>


<!-- SCRIPT -->
<script>
    function openModal() {
        document.getElementById('dailyModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('dailyModal').classList.add('hidden');
    }

    function openEditModal(no, date, start, end, name, description) {
    document.getElementById('editDailyModal').classList.remove('hidden');

    document.getElementById('edit_date').value = date;
    document.getElementById('edit_start').value = start;
    document.getElementById('edit_end').value = end;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;
}


    function closeEditModal() {
        document.getElementById('editDailyModal').classList.add('hidden');
    }

let deleteId = null;

function openDeleteModal(id) {
    deleteId = id;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
    
document.getElementById('confirmDeleteBtn').onclick = function () {
    // arahkan ke route hapus
    window.location.href = "/daily/delete/" + deleteId;
};


</script>

</body>
</html>