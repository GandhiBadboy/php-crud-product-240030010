<h2>Tambah Makanan</h2>

<form action="create.php" method="POST">
    Nama Makanan:
    <input type="text" name="nama_makanan" required><br><br>

    Jenis:
    <select name="jenis">
        <option value="Makanan Berat">Makanan Berat</option>
        <option value="Cemilan">Cemilan</option>
        <option value="Minuman">Minuman</option>
    </select><br><br>

    Harga:
    <input type="number" name="harga" required><br><br>

    <button type="submit">Simpan</button>
</form>
