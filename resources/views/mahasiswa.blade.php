<!DOCTYPE html>
<html>
<head>
    <title>Tugas Laravel AJAX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

    <div class="container text-center">
        <h2>Daftar Mahasiswa</h2>
        <button id="btnTampil" class="btn btn-primary my-3">Tampilkan Data</button>

        <div id="hasilData" class="mt-4">
            <p class="text-muted">Data akan muncul di sini...</p>
        </div>
    </div>

    <script>
        document.getElementById('btnTampil').addEventListener('click', function() {
            // Proses AJAX menggunakan Fetch API
            fetch('/api/mahasiswa')
                .then(response => response.json())
                .then(data => {
                    let html = '<table class="table table-bordered mt-3"><thead><tr><th>Nama</th><th>NIM</th><th>Kelas</th><th>Prodi</th></tr></thead><tbody>';

                    data.forEach(mhs => {
                        html += `<tr>
                            <td>${mhs.nama}</td>
                            <td>${mhs.nim}</td>
                            <td>${mhs.kelas}</td>
                            <td>${mhs.prodi}</td>
                        </tr>`;
                    });

                    html += '</tbody></table>';
                    document.getElementById('hasilData').innerHTML = html;
                })
                .catch(error => console.error('Error:', error));
        });
    </script>
</body>
</html>
