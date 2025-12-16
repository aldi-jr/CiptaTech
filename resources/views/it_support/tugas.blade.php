<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas IT Support</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-blue-200">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-900 text-white flex flex-col">
        
        <!-- LOGO -->
        <div class="p-6 flex flex-col items-center">
            <div class="w-28 h-28 bg-blue-600 rounded-full flex items-center justify-center shadow">
                <div class="text-center leading-tight">
                    <div class="text-3xl font-bold">CTi</div>
                    <div class="text-xs tracking-wide">LPK CTI</div>
                </div>
            </div>
        </div>

        <!-- MENU -->
        <nav class="flex-1 px-4 space-y-3">
            <button class="w-full bg-blue-700 hover:bg-blue-600 px-4 py-3 rounded-lg flex gap-3 items-center">
                <span class="text-lg">👤</span> STRUKTUR
            </button>

            <button class="w-full bg-blue-700 hover:bg-blue-600 px-4 py-3 rounded-lg flex gap-3 items-center">
                <span class="text-lg">📘</span> TUGAS
            </button>

            <button class="w-full bg-blue-600 hover:bg-blue-500 px-4 py-3 rounded-lg flex gap-3 items-center">
                <span class="text-lg">📋</span> AKTIVITAS
            </button>
        </nav>

        <!-- LOGOUT -->
        <div class="p-4">
            <button class="w-full bg-blue-400 hover:bg-blue-300 px-4 py-3 rounded-lg flex items-center justify-center gap-2">
                <span class="text-lg">🔒</span> LOGOUT
            </button>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 bg-blue-100">

        <!-- HEADER -->
        <div class="bg-blue-200 p-4 shadow mb-4">
            <h1 class="text-xl font-semibold text-gray-800">
                Selamat Datang Mita, di CiptaTech!
            </h1>
        </div>

        <!-- IT SUPPORT BOX -->
        <div class="bg-white mx-8 rounded-xl shadow">

            <!-- TITLE BAR -->
            <div class="bg-blue-200 px-6 py-3 rounded-t-xl flex items-center gap-3">
                <span class="text-lg">📘</span>
                <h2 class="text-lg font-semibold text-gray-800">IT SUPPORT</h2>
            </div>

            <!-- CONTENT -->
            <div class="p-8 space-y-6">

                <!-- UPLOAD BOX -->
                <div class="bg-gradient-to-br from-blue-700 to-blue-900 rounded-2xl p-8 text-white shadow">

                    <div class="flex items-center gap-3 mb-6">
                        <span class="text-2xl">⬆</span>
                        <h3 class="text-xl font-semibold">
                            Upload Tugas IT Support
                        </h3>
                    </div>

                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-lg">📝</span>
                        <p class="text-lg">Tugas harian IT Support</p>
                    </div>

                    <div class="inline-block bg-blue-500 px-6 py-2 rounded-lg">
                        <span class="font-medium">Network administration</span>
                    </div>
                </div>

                <!-- BUTTON TAMBAH TUGAS -->
                <div>
                    <button class="bg-blue-700 hover:bg-blue-800 text-white px-6 py-2 rounded-lg shadow">
                        + Tambah tugas
                    </button>
                </div>

                <!-- TASK TABLE -->
                <div class="border-4 border-blue-700 rounded-xl overflow-hidden">

                    <!-- TABLE HEADER -->
                    <div class="grid grid-cols-5 bg-blue-700 text-white font-bold text-center py-3">
                        <div>Network</div>
                        <div>Helpdesk</div>
                        <div>IT Asset</div>
                        <div>Hardware</div>
                        <div>Aksi</div>
                    </div>

                    <!-- TABLE BODY -->
                    <div class="grid grid-cols-5 bg-blue-300 text-center py-4 text-white font-medium">
                        <div>Mengatur</div>
                        <div>Mengatur</div>
                        <div>Mengatur</div>
                        <div>Mengatur</div>

                        <!-- ACTION BUTTONS -->
                        <div class="flex justify-center gap-2">
                            <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-1 rounded-md text-sm">
                                Edit
                            </button>
                            <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-1 rounded-md text-sm">
                                Hapus
                            </button>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </main>
</div>

</body>
</html>
